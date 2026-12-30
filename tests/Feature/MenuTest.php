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
        $this->get('/')->assertOk()->assertSee('French Bread')->assertSee('$0.50')->assertSee('Ordering unavailable');
        $this->get('/?lang=ar')->assertOk()->assertSee('dir="rtl"', false)->assertSee('روستو');
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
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
        $this->get('/about')->assertSee('Our story');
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
        $this->post('/api/contact', ['name' => 'Test', 'message' => 'Check me'])->assertSessionHasNoErrors();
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
        $this->get('/?lang=fr')->assertOk()->assertSee('French Bread')->assertSee('Rechercher');
    }
}
