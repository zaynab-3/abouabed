<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Category;
use App\Models\ContactMessage;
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
        $lang = $r->query('lang', session('lang', 'en'));
        abort_unless(is_string($lang) && isset(config('menu.languages')[$lang]), 404);
        session(['lang' => $lang]);
        app()->setLocale($lang);
        $branches = Branch::whereActive(true)->orderBy('sort')->orderBy('id')->get();
        $branch = $branches->firstWhere('id', $r->integer('branch', session('branch', 0))) ?? $branches->first();
        if ($branch) {
            session(['branch' => $branch->id]);
        }
        $settings = Setting::keyed();
        $social = SocialLink::all();
        $page = $r->route()->getName();
        $categories = $branch && $page === 'menu' ? Category::whereActive(true)->with(['items' => fn ($q) => $q->available($branch->id)->orderBy('sort')->orderBy('id')])->orderBy('sort')->orderBy('id')->get() : collect();

        $view = compact('lang', 'branches', 'branch', 'settings', 'social', 'categories', 'page');
        $view['revision'] = hash('sha256', json_encode($view, JSON_THROW_ON_ERROR));
        if ($r->header('X-Menu-Revision') === $view['revision']) {
            return response()->noContent()->header('Cache-Control', 'private, no-store');
        }

        return response()->view('public', $view)->header('Cache-Control', 'private, no-store');
    }

    public function contact(Request $r)
    {
        ContactMessage::create($r->validate(['name' => 'required|string|max:120', 'phone' => 'nullable|string|max:35', 'email' => 'nullable|email|max:200', 'message' => 'required|string|max:3000']));

        return $r->expectsJson() ? response()->json(['ok' => true]) : back()->with('sent', true);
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
            if (! $branch?->whatsapp) {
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
