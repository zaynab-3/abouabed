<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use App\Models\Item;
use App\Models\Order;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    public function page(Request $r)
    {
        $languages = array_keys(config('menu.languages'));
        $saved = session('lang', $r->cookie('menu_language'));
        $lang = $r->query('lang', in_array($saved, $languages, true)
            ? $saved : $r->getPreferredLanguage($languages));
        abort_unless(is_string($lang) && in_array($lang, $languages, true), 404);
        session(['lang' => $lang]);
        if ($r->has('lang') && !$r->hasHeader('X-Menu-Revision')) {
            cookie()->queue('menu_language', $lang, 525600);
        }
        app()->setLocale($lang);
        // Share data only. Session, CSRF token and order reference stay per request.
        $version = \App\MenuVersion::current();
        [$branches, $settings, $social, $standalone] = Cache::remember("menu.$version.base", 60, function () {
            $branches = Branch::whereActive(true)->orderBy('sort')->orderBy('id')->get();
            return [$branches, Setting::keyed(), SocialLink::all(), $branches->isEmpty() && !Branch::exists()];
        });
        $branch = $branches->firstWhere('id', $r->integer('branch', session('branch', 0))) ?? $branches->first();
        if ($branch) {
            session(['branch' => $branch->id]);
        }
        $ordering = ($settings['whatsapp_enabled'] ?? false) && $branch?->whatsapp;
        $page = $r->route()->getName();
        $categories = collect();
        if ($page === 'menu' && ($branch || $standalone)) {
            $id = $branch?->id ?? 0;
            $categories = Cache::remember("menu.$version.items.$id", 60, fn () =>
                Category::whereActive(true)->with(['items' => fn ($q) => $q->available($id)
                    ->orderBy('sort')->orderBy('id')])->orderBy('sort')->orderBy('id')->get());
        }
        $view = compact('lang', 'branches', 'branch', 'settings', 'social', 'categories', 'page', 'ordering');
        $view['revision'] = hash('sha256', json_encode($view, JSON_THROW_ON_ERROR));
        if ($r->header('X-Menu-Revision') === $view['revision']) {
            return response()->noContent()->header('X-Menu-Version', $version)->header('Cache-Control', 'private, no-store');
        }

        return response()->view('public', $view + ['version' => $version])->header('Cache-Control', 'private, no-store');
    }

    public function order(Request $r)
    {
        $data = $r->validate(['branch' => 'required|integer', 'reference' => 'required|uuid', 'items' => 'required|array|min:1|max:80', 'items.*.id' => 'required|integer|distinct', 'items.*.qty' => 'required|integer|min:1|max:99', 'items.*.price' => 'required|integer|min:0']);
        $lang = session('lang', 'en');
        $reject = function () use ($lang) {
            throw ValidationException::withMessages(['items' => $lang === 'ar' ? 'تغيّرت القائمة. راجع طلبك.' : 'Menu changed. Review your order.']);
        };
        [$order,$phone] = DB::transaction(function () use ($data, $reject) {
            $branch = Branch::whereActive(true)->lockForUpdate()->find($data['branch']);
            if (! $branch?->whatsapp || !Setting::getValue('whatsapp_enabled', false)) {
                $reject();
            }
            if ($existing = Order::whereReference($data['reference'])->first()) {
                if ($existing->branch_id != $branch->id) {
                    $reject();
                }

                return [$existing, $branch->whatsapp];
            }
            $items = Item::available($branch->id)->whereIn('id', array_column($data['items'], 'id'))->lockForUpdate()->get()->keyBy('id');
            $lines = [];
            $sum = 0;
            foreach ($data['items'] as $row) {
                $it = $items->get($row['id']);
                if (! $it || $it->price_cents != $row['price']) {
                    $reject();
                }
                $subtotal = $it->price_cents * $row['qty'];
                $sum += $subtotal;
                $lines[] = ['item_id' => $it->id, 'name_snapshot' => $it->name, 'price_snapshot' => $it->price_cents, 'qty' => $row['qty'], 'subtotal_cents' => $subtotal];
            }
            $order = Order::create(['branch_id' => $branch->id, 'reference' => $data['reference'], 'sum_cents' => $sum]);
            $order->items()->createMany($lines);

            return [$order, $branch->whatsapp];
        }, 3);
        $label = fn ($names) => $names[$lang] ?? $names['en'];
        $text = 'Abou Abed #'.$order->id.' — '.$label($order->branch->name)."\n";
        foreach ($order->items as $line) {
            $text .= $line->qty.' × '.$label($line->name_snapshot).' $'.number_format($line->subtotal_cents / 100, 2)."\n";
        }
        $text .= __('Total', [], $lang).' $'.number_format($order->sum_cents / 100, 2);
        $url = 'https://wa.me/'.$phone.'?text='.rawurlencode($text);

        return $r->expectsJson() ? response()->json(['ok' => true, 'order_id' => $order->id, 'whatsapp' => $url]) : redirect()->away($url);
    }
}
