<?php

namespace App\Http\Controllers;

use App\CategorySvg;
use App\Models\Branch;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Order;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    const MODELS = ['items' => Item::class, 'categories' => Category::class, 'branches' => Branch::class, 'social-links' => SocialLink::class];

    const BOXES = ['orders' => Order::class, 'messages' => ContactMessage::class];

    const STATES = ['orders' => ['new', 'confirmed', 'preparing', 'completed', 'cancelled'], 'messages' => ['new', 'read', 'resolved']];

    private const PAGE_SIZE = 6;

    const IMAGE = 'nullable|image|mimes:png,jpg,jpeg,webp|max:3072|dimensions:max_width=5000,max_height=5000';

    public function dashboard()
    {
        $activeBranches = Branch::whereActive(true)->count();
        $available = $activeBranches || !Branch::exists();
        $enabled = Setting::getValue('whatsapp_enabled', false);
        $ready = Branch::whereActive(true)->whereNotNull('whatsapp')->where('whatsapp','!=','')->exists();
        $stats = [
            'items' => ['Total Items', Item::count(), Item::whereActive(true)->count().' active · includes inactive'],
            'branches' => ['Branch Records', Branch::count(), $activeBranches.' active'],
        ];
        if (in_array(auth()->user()->role, ['owner', 'ops_admin'])) {
            $stats['orders'] = ['Orders', Order::count(), Order::whereStatus('new')->count().' new WhatsApp drafts'];
            $stats['messages'] = ['Messages', ContactMessage::count(), ContactMessage::whereStatus('new')->count().' unread inquiries'];
        }
        return view('dashboard', compact('stats','activeBranches','available','enabled','ready'));
    }

    public function catalog(string $section, ?string $id = null)
    {
        $model = self::MODELS[$section];
        $mode = $id === null ? 'index' : ($id === 'new' ? 'add' : 'edit');
        $entry = $mode === 'edit' ? $model::findOrFail($id) : new $model;
        $query = $model::query();
        if ($section !== 'social-links') {
            $query->orderBy('sort');
        }
        $filters = request()->validate([
            'branch' => 'nullable|integer|exists:branches,id',
            'category' => 'nullable|integer|exists:categories,id',
            'q' => 'nullable|string|max:140',
            'state' => 'nullable|in:active,inactive',
        ]);
        $filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');
        $location = isset($filters['branch']) ? Branch::findOrFail($filters['branch']) : null;
        $atBranch = fn ($items) => $items->available($location->id);
        if ($section === 'items') {
            $query->with('category');
            if ($location) {
                $atBranch($query);
            }
            if (isset($filters['category'])) {
                $query->where('category_id', $filters['category']);
            }
            if (isset($filters['state'])) {
                $query->where('active', $filters['state'] === 'active');
            }
            if (isset($filters['q'])) {
                $term = '%'.addcslashes($filters['q'], '\\%_').'%';
                $query->where(function ($q) use ($term) {
                    foreach (array_keys(config('menu.languages')) as $language) {
                        $q->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, '$.$language'))) LIKE ?", [mb_strtolower($term)]);
                    }
                });
            }
        }
        if ($section === 'categories') {
            if ($location) {
                $query->whereHas('items', $atBranch)->withCount(['items' => $atBranch]);
            } else {
                $query->withCount('items');
            }
        }
        $rows = $query->orderBy('id')->paginate(self::PAGE_SIZE)->appends($filters);
        if ($rows->currentPage() > $rows->lastPage()) {
            session()->keep(['status','errors']);
            return redirect()->to(request()->fullUrlWithQuery(['page'=>$rows->lastPage()]));
        }
        $categories = $section === 'items' ? Category::orderBy('sort')->get() : collect();
        $branches = $section === 'items' ? Branch::all() : collect();
        $enabled = $section === 'branches' && Setting::getValue('whatsapp_enabled',false);
        return view("admin.$section.$mode", compact('filters','location','entry','section','rows','categories','branches','enabled','mode'));
    }

    private function translations(array $fields): array
    {
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field] = ['array:'.implode(',', array_keys(config('menu.languages')))];
            foreach (config('menu.languages') as $lang => $label) {
                $required = $field === 'name' && $lang !== 'fr';
                $rules["$field.$lang"] = ($required ? 'required' : 'nullable').'|string|max:'.($field === 'name' ? 140 : 4000);
            }
        }

        return $rules;
    }

    public function save(Request $r, string $section, ?int $id = null)
    {
        $model = self::MODELS[$section];
        $entry = $id ? $model::findOrFail($id) : new $model;
        if ($section === 'branches' && is_string($r->whatsapp)) {
            $number = preg_replace('/[\s()-]/', '', $r->whatsapp);
            $number = preg_replace('/^(?:\+961|00961|961(?=\d{7,8}$))/', '', $number);
            $number = preg_replace('/^0(?=\d{7}$)/', '', $number);
            $r->merge(['whatsapp' => $number === '' ? null : '961'.$number]);
        }
        $svg = $section === 'categories' && $r->hasFile('image')
            && $r->file('image') instanceof \Illuminate\Http\UploadedFile
            && strtolower($r->file('image')->getClientOriginalExtension()) === 'svg';
        $rules = match ($section) {
            'social-links' => ['platform' => 'nullable|string|max:30', 'url' => 'required|url:http,https|max:255'],
            'categories' => ['image' => $svg ? 'bail|required|file|max:512' : 'bail|nullable|image|mimes:png,jpg,jpeg,webp|max:512|dimensions:max_width=1024,max_height=1024', 'emoji' => 'nullable|string|max:8'],
            'branches' => ['phone' => 'nullable|string|max:40', 'whatsapp' => 'nullable|regex:/^961[1-9][0-9]{6,7}$/', 'map' => 'nullable|url:http,https|max:255'] + $this->translations(['address']),
            'items' => ['category_id' => 'required|integer|exists:categories,id', 'price' => 'required|decimal:0,2|min:0|max:99999', 'calories' => 'nullable|integer|min:0|max:99999', 'image' => self::IMAGE, 'hidden' => 'sometimes|array', 'hidden.*' => 'integer|distinct|exists:branches,id'] + $this->translations(['description'])
        };
        if ($section !== 'social-links') {
            $rules += ['sort' => 'required|integer|min:0|max:999999', 'active' => 'required|boolean'] + $this->translations(['name']);
        }
        $data = $r->validate($rules);
        if ($section === 'social-links') {
            $data['platform'] = SocialLink::network($data['url']) ?? $data['platform'] ?? 'Website';
        }
        // An editor must not erase translations hidden by the language configuration.
        foreach (['name', 'description', 'address'] as $field) {
            if (isset($data[$field])) {
                $data[$field] += array_diff_key($entry->$field ?? [], config('menu.languages'));
            }
        }
        $oldImage = $entry->image_path;
        if ($section === 'items') {
            $data['price_cents'] = (int) round($data['price'] * 100);
        }
        if ($section === 'items' || $section === 'categories') {
            if ($r->boolean('remove_image')) {
                $data['image_path'] = null;
            }
            if ($r->hasFile('image')) {
                if ($svg) {
                    $drawing = CategorySvg::clean($r->file('image')->get());
                    $path = 'icons/'.bin2hex(random_bytes(20)).'.svg';
                    abort_unless(Storage::disk('public')->put($path, $drawing), 500);
                } else {
                    $path = $r->file('image')->store($section === 'categories' ? 'icons' : 'menu', 'public');
                    abort_unless($path, 500);
                }
                $data['image_path'] = $path;
            }
        }
        $hidden = $data['hidden'] ?? [];
        unset($data['hidden'],$data['price'],$data['image']);
        DB::transaction(function () use ($entry, $data, $hidden) {
            if ($entry instanceof Category && (!$entry->exists || $entry->name['en'] !== $data['name']['en'])) {
                $base = substr(\Illuminate\Support\Str::slug($data['name']['en']), 0, 50) ?: 'category';
                $slug = $base;
                $number = 2;
                while (Category::whereSlug($slug)->when($entry->exists, fn ($q) => $q->whereKeyNot($entry->id))->lockForUpdate()->exists()) {
                    $slug = $base.'-'.$number++;
                }
                $data['slug'] = $slug;
            }
            $entry->fill($data)->save();
            if ($entry instanceof Item) {
                $entry->hiddenAt()->sync($hidden);
            }
        });
        if ($oldImage && $entry->image_path !== $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        if ($id && $r->header('X-Admin-Inline') === '1') {
            $params = $r->only(['category','branch','state','q']);
            $params['page'] = max(1, $r->integer('return_page', 1));
            return redirect()->to(url()->query("admin/$section/$id", $params))->with('status', 'Saved');
        }

        return $this->returnToCatalog($section)->with('status', 'Saved');
    }

    private function returnToCatalog(string $section)
    {
        $page = max(1, request()->integer('return_page', 1));
        if ($page > 1) {
            $page = min($page, max(1, (int) ceil(self::MODELS[$section]::count() / self::PAGE_SIZE)));
        }

        $params = request()->only(['category','branch','state','q']);
        if ($page > 1) $params['page'] = $page;
        return redirect()->to(url()->query("admin/$section", $params));
    }

    public function delete(string $section, int $id)
    {
        $entry = self::MODELS[$section]::findOrFail($id);
        if (($entry instanceof Category && $entry->items()->exists()) || ($entry instanceof Branch && (Order::whereBranchId($id)->exists() || Branch::count() === 1))) {
            return back()->withErrors(['entry' => 'This record is in use. Disable it or move its items first.']);
        }
        $entry->delete();
        if ($entry->image_path) {
            Storage::disk('public')->delete($entry->image_path);
        }

        return $this->returnToCatalog($section)->with('status', 'Deleted');
    }

    public function settings()
    {
        return view('settings', ['settings' => Setting::keyed(), 'ready' => Branch::whereActive(true)->whereNotNull('whatsapp')->where('whatsapp','!=','')->exists()]);
    }

    public function saveSettings(Request $r)
    {
        $fields = $r->validate($this->translations(['address']) + [
            'email' => 'nullable|email|max:200', 'phone' => 'nullable|string|max:40',
            'logo_en' => self::IMAGE, 'logo_ar' => self::IMAGE,
        ]);
        foreach (['logo_en', 'logo_ar'] as $key) {
            if ($r->hasFile($key)) {
                $fields[$key] = $r->file($key)->store('logos', 'public');
                abort_unless($fields[$key], 500);
            } elseif ($r->boolean('remove_'.$key)) {
                $fields[$key] = null;
            } else {
                unset($fields[$key]);
            }
        }
        $fields['whatsapp_enabled'] = $r->boolean('whatsapp_enabled');
        DB::transaction(function () use ($fields) {
            foreach ($fields as $key => $value) {
                if ($key === 'address') {
                    $value += array_diff_key(Setting::getValue($key) ?? [], config('menu.languages'));
                }
                Setting::upsertKey($key, $value);
            }
        });

        return back()->with('status', 'Saved');
    }

    public function banners(Request $r)
    {
        $data = $r->validate([
            'action' => 'required|in:add,up,down,remove',
            'files' => 'required_if:action,add|array',
            'files.*' => 'required|'.self::IMAGE,
            'position' => 'required_unless:action,add|integer|min:0',
            'revision' => 'required|string',
        ]);
        $removed = DB::transaction(function () use ($data) {
            $row = Setting::firstOrCreate(['key'=>'banners'], ['value'=>Setting::banners(Setting::keyed())]);
            $row = Setting::lockForUpdate()->findOrFail($row->id);
            $paths = $row->value;
            $action = $data['action'];
            $removed = null;
            if ($action === 'add') {
                foreach ($data['files'] as $file) {
                    $path = $file->store('banners', 'public');
                    abort_unless($path, 500);
                    $paths[] = $path;
                }
            } else {
                $i = (int) $data['position'];
                if (!isset($paths[$i]) || $data['revision'] !== hash('sha256', json_encode($paths))) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['position'=>'Banners changed. Review the current order and retry.']);
                }
                if ($action === 'remove') {
                    $removed = array_splice($paths, $i, 1)[0];
                } else {
                    $j = $i + ($action === 'up' ? -1 : 1);
                    abort_unless(isset($paths[$j]), 422);
                    [$paths[$i], $paths[$j]] = [$paths[$j], $paths[$i]];
                }
            }
            $row->update(['value'=>$paths]);
            return in_array($removed, $paths, true) ? null : $removed;
        });
        if ($removed) Storage::disk('public')->delete($removed);
        return redirect('admin/settings#banners')->with('status', 'Banners updated');
    }

    public function inbox(string $box, ?int $record = null)
    {
        $model = self::BOXES[$box];
        $entry = $record ? $model::findOrFail($record) : null;
        $rows = $model::orderByDesc('id')->paginate(self::PAGE_SIZE);

        $screen = $entry ? 'show' : 'index';
        return view("admin.$box.$screen", compact('entry', 'rows', 'box') + ['states' => self::STATES[$box]]);
    }

    public function status(Request $r, string $box, int $record)
    {
        self::BOXES[$box]::findOrFail($record)->update($r->validate(['status' => ['required', Rule::in(self::STATES[$box])]]));

        return back()->with('status', 'Updated');
    }
}
