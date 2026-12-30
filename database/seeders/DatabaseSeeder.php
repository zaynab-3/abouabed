<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (Category::exists() || Branch::exists()) {
                return;
            }
            Branch::create(['name' => ['en' => 'Main', 'ar' => 'الرئيسي']]);
            $sandwiches = Category::create(['name' => ['en' => 'Sandwiches', 'ar' => 'سندويشات'], 'slug' => 'sandwiches', 'sort' => 1]);
            $drinks = Category::create(['name' => ['en' => 'Drinks', 'ar' => 'مشروبات'], 'slug' => 'drinks', 'sort' => 2]);
            $add = function ($cat, $en, $ar, $price) {
                Item::create(['category_id' => $cat->id, 'name' => compact('en', 'ar'), 'price_cents' => $price, 'sort' => $cat->items()->count() + 1]);
            };
            foreach ([
                ['Rosto', 'روستو', 800, 700],
                ['Awarma', 'قاورما', null, 650],
                ['Lsenet', 'لسانات', 900, 800],
                ['Nkhaat', 'نخاعات', 900, 800],
                ['Sanesil', 'سناسل', 900, 800],
                ['Sejouk', 'سجق', 700, 600],
                ['Makanek', 'مقانق', 700, 600],
                ['Kafta', 'كفتة', null, 500],
                ['Hendbeh', 'هندبة', null, 400],
                ['Beef Shawarma', 'شاورما لحمة', null, 600],
                ['Basterma', 'بسطرمة', 700, 600],
                ['Fateyel', 'فتايل', null, 600],
            ] as [$en,$ar,$f,$a]) {
                if ($f) {
                    $add($sandwiches, "$en — French Bread", "$ar — فرنجي", $f);
                }
                $add($sandwiches, "$en — Arabic Bread", "$ar — عربي", $a);
            }
            foreach ([['Pepsi', 'بيبسي'], ['Mirinda', 'ميرندا'], ['7UP', 'سفن أب'], ['7UP Diet', 'سفن أب دايت'], ['Pepsi Diet', 'بيبسي دايت'], ['Laban', 'لبن', 150], ['Water', 'مياه', 50]] as $d) {
                $add($drinks, $d[0], $d[1], $d[2] ?? 200);
            }
        });
    }
}
