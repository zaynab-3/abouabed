<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function beforeRefreshingDatabase()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        if (config('database.default') !== 'mariadb' || config('database.connections.mariadb.database') !== 'abouabed_test' || config('database.connections.mariadb.url')) {
            throw new \RuntimeException('Use the isolated test database.');
        }
    }

    private function staff($role = 'owner')
    {
        $user = User::factory()->create(['role' => $role]);

        return $this->actingAs($user);
    }

    public function test_public_menu()
    {
        $this->seed();
        $this->assertEquals([800, 700, 650, 900, 800, 900, 800, 900, 800, 700, 600, 700, 600, 500, 400, 600, 700, 600, 600, 200, 200, 200, 200, 200, 150, 50], Item::orderBy('id')->pluck('price_cents')->all());
        $this->get('/')->assertOk()->assertSee('French Bread')->assertSee('$0.50')->assertDontSee('Order via WhatsApp')->assertDontSee('Contact')->assertDontSee('type="search"', false);
        $this->get('/?lang=ar')->assertOk()->assertSee('dir="rtl"', false)->assertSee('روستو');
        $this->get('/about')->assertNotFound();
        $this->get('/contact')->assertNotFound();
        $this->get('/login')->assertOk();
        $this->get('/admin')->assertRedirect('/login');
        $this->post('/register')->assertNotFound();
    }

    public function test_admin()
    {
        $this->staff();
        foreach (['', '/categories', '/items', '/branches', '/settings', '/social-links', '/messages', '/orders'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
        $this->get('/profile')->assertOk();
        $this->post('/admin/settings', ['about' => ['en' => 'Our story'], 'address' => ['ar' => 'بيروت']])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Our story')->assertDontSee('aria-controls="heritage"', false);
        $this->post('/admin/branches', ['name' => ['en' => 'Second', 'ar' => 'الثاني'], 'active' => 1, 'sort' => 5, 'whatsapp' => '96170111111'])->assertSessionHasNoErrors();
        $branch = Branch::latest('id')->first();
        $it = Item::first();
        $this->post('/admin/items/'.$it->id, ['name' => $it->name, 'category_id' => $it->category_id, 'sort' => 9, 'price' => '7.55', 'active' => 1, 'hidden' => [$branch->id]])->assertSessionHasNoErrors();
        $this->get('/?branch='.$branch->id)->assertDontSee($it->name['en']);
        $this->get('/?branch='.Branch::first()->id)->assertSee('$7.55');
        $this->delete('/admin/categories/'.$it->category_id)->assertSessionHasErrors('entry');
    }

    public function test_roles_and_inbox()
    {
        $this->post('/api/contact', ['name' => 'Test', 'message' => 'Check me'])->assertNotFound();
        ContactMessage::create(['name' => 'Test', 'message' => 'Check me']);
        $this->staff('content_admin')->get('/admin/orders')->assertForbidden();
        $this->get('/admin/messages')->assertForbidden();
        $this->staff('ops_admin')->get('/admin/items')->assertForbidden();
        $this->get('/admin/messages')->assertOk();
        $this->get('/admin/messages/'.ContactMessage::first()->id)->assertSee('Check me');
    }

    public function test_checkout()
    {
        $branch = Branch::first();
        $item = Item::first();
        $payload = ['branch' => $branch->id, 'reference' => Str::uuid()->toString(), 'items' => [['id' => $item->id, 'price' => 800, 'qty' => 2]]];
        $this->postJson('/api/order', $payload)->assertUnprocessable();
        $branch->update(['whatsapp' => '96170111111']);
        $this->postJson('/api/order', $payload)->assertUnprocessable();
        \App\Models\Setting::upsertKey('whatsapp_enabled', true);
        $item->hiddenAt()->attach($branch);
        $this->postJson('/api/order', $payload)->assertUnprocessable();
        $item->hiddenAt()->detach();
        $item->update(['price_cents' => 850]);
        $this->postJson('/api/order', $payload)->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
        $payload['items'][0]['price'] = 850;
        for ($i = 0; $i < 2; $i++) {
            $this->postJson('/api/order', $payload)->assertOk()->assertJson(['ok' => true])->assertSee('17.00');
        }
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', ['sum_cents' => 1700]);
        $order = Order::first();
        $this->staff()->get('/admin/orders/'.$order->id)->assertSee('$17.00');
        $this->post('/admin/orders/'.$order->id, ['status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $order->refresh()->status);
    }

    public function test_login_and_catalog_changes()
    {
        $user = User::factory()->create(['role' => 'owner']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
        $this->post('/admin/categories', ['name' => ['en' => 'Specials', 'ar' => 'عروض'], 'slug' => 'specials', 'active' => 1, 'sort' => 3])->assertSessionHasNoErrors();
        $this->post('/admin/social-links', ['platform' => 'Web', 'url' => 'https://example.com'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('https://example.com');
        $this->post('/admin/social-links', ['platform' => 'Web', 'url' => 'javascript:void(0)'])->assertSessionHasErrors('url');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_revision_and_locales()
    {
        $response = $this->get('/');
        preg_match('/data-revision="([a-f0-9]+)"/', $response->getContent(), $m);
        $this->withHeader('X-Menu-Revision', $m[1])->get('/')->assertNoContent();
        Item::first()->update(['price_cents' => 899]);
        $this->get('/')->assertOk()->assertSee('$8.99');
        $this->get('/?lang=fr')->assertNotFound();
        config(['menu.languages.fr' => 'Français']);
        $this->get('/?lang=fr')->assertOk()->assertSee('French Bread')->assertSee('lang="fr"', false)->assertDontSee('type="search"', false);
    }

    public function test_device_language_and_override()
    {
        $this->withHeader('Accept-Language','ar-LB,en;q=0.7')->get('/')
            ->assertSee('dir="rtl"', false)->assertDontSee('name="branch"', false);
        $this->get('/?lang=en')->assertCookie('menu_language', 'en');
        $this->get('/')->assertSee('dir="ltr"', false);
    }

    public function test_number_and_switch_are_independent()
    {
        $branch = Branch::first();
        $fields = ['name'=>$branch->name, 'active'=>1, 'sort'=>0];
        $url = '/admin/branches/'.$branch->id;
        $this->staff()->get($url)->assertSee('+961');
        $this->post($url,$fields+['whatsapp'=>'71 234 567'])->assertSessionHasNoErrors();
        $this->assertSame('96171234567',$branch->refresh()->whatsapp);
        $this->get('/')->assertDontSee('Order via WhatsApp');
        $this->post('/admin/settings',['whatsapp_enabled'=>1])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Order via WhatsApp');
        $this->post($url,$fields+['whatsapp'=>'123'])->assertSessionHasErrors('whatsapp');
        $this->post($url,$fields+['whatsapp'=>''])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Order via WhatsApp');
    }

    public function test_without_locations()
    {
        Branch::first()->delete();
        $this->get('/')->assertSee('Rosto')->assertDontSee('<select',false);
    }

    public function test_category_icon_and_item_fallback()
    {
        $disk = \Illuminate\Support\Facades\Storage::fake('public');
        $category = \App\Models\Category::first();
        $fields = ['slug'=>$category->slug, 'name'=>$category->name, 'sort'=>1,'active'=>1];
        $url = '/admin/categories/'.$category->id;
        $this->staff()->get($url)->assertSee('Category icon');
        $this->get('/')->assertDontSee('class="placeholder"', false)->assertDontSee('class="item-photo"', false);
        $file = fn () => \Illuminate\Http\UploadedFile::fake()->createWithContent('image.webp', file_get_contents(public_path('brand/mark.webp')));
        $this->post($url,$fields+['image'=>$file()])->assertSessionHasNoErrors();
        $icon = $category->refresh()->image_path;
        $disk->assertExists($icon);
        $this->get('/')->assertSee('storage/'.$icon);
        $this->post($url,$fields+['image'=>$file()])->assertSessionHasNoErrors();
        $disk->assertMissing($icon);
        $next = $category->refresh()->image_path;
        $disk->assertExists($next);
        $this->post($url,$fields+['remove_image'=>1])->assertSessionHasNoErrors();
        $disk->assertMissing($next);
        $this->get('/')->assertDontSee('storage/'.$next);
        $this->post($url,$fields+['image'=>\Illuminate\Http\UploadedFile::fake()->createWithContent('bad.png','plain text')])->assertSessionHasErrors('image');
        Item::first()->update(['image_path'=>'menu/test.webp']);
        $this->get('/')->assertSee('storage/menu/test.webp')->assertSee('class="photo"',false)->assertSee('aria-controls="photo-viewer"', false);
    }

    public function test_separate_catalog_views_and_role_boundaries()
    {
        $this->staff();
        $this->post('/admin/social-links', ['platform'=>'Website','url'=>'https://example.org'])->assertSessionHasNoErrors();
        foreach (\App\Http\Controllers\AdminController::MODELS as $section => $model) {
            $base = '/admin/'.$section;
            $id = $model::firstOrFail()->id;
            $this->get($base)->assertOk()->assertViewIs("admin.$section.index");
            $this->get($base.'/new')->assertOk()->assertViewIs("admin.$section.add")
                ->assertSee('action="'.url($base).'"',false);
            $this->get($base.'/'.$id)->assertOk()->assertViewIs("admin.$section.edit")
                ->assertSee('action="'.url($base.'/'.$id).'"',false);
        }
        $this->staff('ops_admin')->get('/admin/items/new')->assertForbidden();
        $this->get('/admin')->assertDontSee('Add item')->assertSee('Review orders');
        $this->staff('content_admin')->get('/admin')->assertSee('Add item')->assertDontSee('Review orders');
        $this->get('/admin/orders')->assertForbidden();
    }

    public function test_authentication_views_and_link_crud()
    {
        $this->get('/login')->assertViewIs('auth.login');
        $this->get('/forgot-password')->assertViewIs('auth.forgot-password');
        $this->get('/reset-password/sample')->assertViewIs('auth.reset-password');
        $this->staff()->get('/profile')->assertViewIs('profile');
        $this->post('/admin/social-links', ['platform'=>'Site','url'=>'https://example.org'])->assertSessionHasNoErrors();
        $id = \App\Models\SocialLink::firstOrFail()->id;
        $path = '/admin/social-links/'.$id;
        $this->post($path,['platform'=>'News','url'=>'https://example.org/news'])->assertSessionHasNoErrors();
        $this->get($path)->assertSee('News');
        $this->post($path,['url'=>'https://www.instagram.com/example/'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('fa6-brands/instagram.svg')->assertDontSee('>Instagram<', false);
        $this->delete($path)->assertSessionHasNoErrors();
        $this->get($path)->assertNotFound();
    }

    public function test_french_fields_follow_configuration_and_hidden_translations_survive_edits()
    {
        $this->staff();
        $item = Item::first();
        $item->update(['name' => $item->name + ['fr' => 'Exemple']]);
        $paths = ['items' => 'description', 'categories' => 'name', 'branches' => 'address', 'settings' => 'address'];
        foreach ($paths as $path => $field) {
            $this->get('/admin/'.$path)->assertOk()->assertDontSee($field.'[fr]', false);
        }
        $this->post('/admin/items/'.$item->id, [
            'name' => ['en' => 'Updated', 'ar' => 'جديد'], 'category_id' => $item->category_id,
            'active' => 1, 'sort' => 1, 'price' => '8.50',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Exemple', $item->fresh()->name['fr']);
        config(['menu.languages.fr' => 'Français']);
        foreach ($paths as $path => $field) {
            $this->get('/admin/'.$path)->assertOk()->assertSeeInOrder([$field.'[en]', $field.'[ar]', $field.'[fr]'], false);
        }
    }

    public function test_catalog_pagination_and_return_page()
    {
        $this->staff();
        $rows = $this->get('/admin/items?page=3')->assertOk()->viewData('rows');
        $this->assertSame(5, $rows->lastPage());
        $this->assertCount(6, $rows->items());
        $item = $rows->first();
        $this->post('/admin/items/'.$item->id, [
            'return_page' => 3, 'name' => $item->name, 'category_id' => $item->category_id,
            'active' => 1, 'sort' => $item->sort, 'price' => '8.50',
        ])->assertRedirect('/admin/items?page=3');
        $this->delete('/admin/items/'.$item->id, ['return_page' => 3])->assertRedirect('/admin/items?page=3');
    }

    public function test_banner_upload_and_removal_publish_new_menu_versions()
    {
        $this->staff();
        $disk = \Illuminate\Support\Facades\Storage::fake('public');
        $this->assertSame('initial', \App\MenuVersion::current());
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('promo.webp', file_get_contents(public_path('brand/mark.webp')));
        $this->post('/admin/settings/banners', ['action'=>'add','revision'=>'empty','files'=>[$file]])->assertSessionHasNoErrors();
        $path = \App\Models\Setting::getValue('banners')[0];
        $disk->assertExists($path);
        $version = \App\MenuVersion::current();
        $this->assertNotSame('initial', $version);
        $this->get('/storage/menu-version.txt')->assertContent($version);
        $this->get('/?lang=ar')->assertSee($path);
        $this->post('/admin/settings/banners', ['action'=>'remove','position'=>0,'revision'=>hash('sha256',json_encode([$path]))])->assertSessionHasNoErrors();
        $this->assertNotSame($version, \App\MenuVersion::current());
        $this->get('/')->assertDontSee($path);
    }

    public function test_vector_category_upload_is_scoped_and_survives_without_a_storage_link()
    {
        $this->staff();
        $cat = \App\Models\Category::first();
        $url = '/admin/categories/'.$cat->id;
        $input = ['slug'=>$cat->slug,'name'=>$cat->name,'sort'=>1,'active'=>1];
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2048 2048"><style>.a{fill:#ac5522}</style><path class="a" d="M0 0h50v50z"/></svg>';
        $file = fn ($xml) => \Illuminate\Http\UploadedFile::fake()->createWithContent('art.SVG', $xml);
        $this->get($url)->assertSee('image/svg+xml,.svg', false);
        $this->get('/admin/items')->assertDontSee('image/svg+xml,.svg', false);
        $this->post($url, $input + ['image'=>$file($svg)])->assertSessionHasNoErrors();
        $path = $cat->refresh()->image_path;
        $this->assertMatchesRegularExpression('~^icons/[a-f0-9]{40}\.svg$~', $path);
        $this->get('/storage/'.$path)->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
        $this->get('/')->assertSee('storage/'.$path);
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $this->assertStringContainsString('fill:#ac5522', $disk->get($path));
        foreach (['<svg><script/></svg>', '<svg onload="x"/>','<svg><foreignObject/></svg>',
            '<svg><use href="https://example.com"/></svg>', '<svg><path fill="url(https://example.com)"/></svg>',
            '<!DOCTYPE svg [<!ENTITY x "ok">]><svg/>', '<html/>', 'invalid', str_repeat('x', 524289)] as $bad) {
            $this->post($url, $input + ['image'=>$file($bad)])->assertSessionHasErrors('image');
            $this->assertSame($path, $cat->refresh()->image_path);
        }
        $this->post('/admin/settings/banners', ['action'=>'add','revision'=>'empty','files'=>[$file($svg)]])->assertSessionHasErrors('files.0');
        $this->post($url, $input + ['remove_image'=>1])->assertSessionHasNoErrors();
        $this->get('/storage/'.$path)->assertNotFound();
        foreach (['menu','icons','banners','logos'] as $folder) {
            $disk->put($folder.'/demo.webp', file_get_contents(public_path('brand/mark.webp')));
            $this->get('/storage/'.$folder.'/demo.webp')->assertOk()->assertHeader('Content-Type','image/webp');
        }
        $this->get('/storage/logs/demo.webp')->assertForbidden();
        $this->get('/storage/menu/demo.svg')->assertNotFound();
        $this->get('/storage/menu/demo.php')->assertForbidden();
    }

    public function test_catalog_drilldown_and_generated_slugs()
    {
        $this->staff();
        $this->get('/admin/categories')->assertDontSee('name="slug"', false)->assertDontSee('data-pill', false);
        $data = ['name'=>['en'=>'Specials!', 'ar'=>'عروض'], 'sort'=>3, 'active'=>1];
        foreach ([1,2] as $n) {
            $this->post('/admin/categories', $data)->assertSessionHasNoErrors();
            $this->assertDatabaseHas('categories', ['slug'=>$n===1?'specials':'specials-2']);
        }
        $branch = Branch::first();
        $item = Item::first();
        $item->hiddenAt()->attach($branch);
        $url = '/admin/items?branch='.$branch->id.'&category='.$item->category_id;
        $this->get('/admin/categories?branch='.$branch->id)->assertOk()->assertSee('18 items');
        foreach (['ROSTO','روستو'] as $term) {
            $rows = $this->get($url.'&q='.urlencode($term))->assertOk()->viewData('rows');
            $this->assertSame(1, $rows->total());
            $this->assertNotSame($item->id, $rows->first()->id);
        }
        $this->get($url.'&page=2')->assertSee('branch='.$branch->id)->assertSee('category='.$item->category_id);
    }

    public function test_banner_order_and_localized_logos()
    {
        $this->staff();
        $file = fn () => \Illuminate\Http\UploadedFile::fake()->createWithContent('photo.webp', file_get_contents(public_path('brand/mark.webp')));
        $this->post('/admin/settings', ['logo_ar'=>$file(),'logo_en'=>$file()])->assertSessionHasNoErrors();
        foreach (['ar','en'] as $language) {
            $this->get('/?lang='.$language)->assertSee(\App\Models\Setting::getValue('logo_'.$language));
        }
        \App\Models\Setting::upsertKey('banner_2','banners/legacy.webp');
        $url = '/admin/settings/banners';
        $this->post($url, ['action'=>'add','revision'=>'initial','files'=>[$file(),$file(),$file(),$file()]])->assertSessionHasNoErrors();
        $paths = \App\Models\Setting::getValue('banners');
        $this->assertCount(5, $paths);
        $this->assertSame('banners/legacy.webp',$paths[0]);
        $change = ['position'=>1,'revision'=>hash('sha256',json_encode($paths))];
        $this->post($url, $change+['action'=>'up'])->assertSessionHasNoErrors();
        $this->get('/')->assertSeeInOrder([$paths[1],$paths[0],$paths[2],$paths[3],$paths[4]]);
        $this->post($url, $change+['action'=>'remove'])->assertSessionHasErrors('position');
    }
}
