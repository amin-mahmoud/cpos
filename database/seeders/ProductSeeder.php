<?php

namespace Database\Seeders;

use App\Models\AttributeOption;
use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'مياه النيل',
                'brand' => 'نايل بيور',
                'description' => 'مياه نقية من منابع النيل.',
                'base_price' => 5.00,
            ],
            [
                'name' => 'مياه الجبل',
                'brand' => 'مونتن سبرينج',
                'description' => 'مياه طبيعية من ينابيع الجبال.',
                'base_price' => 7.00,
            ],
            [
                'name' => 'مياه الصحراء',
                'brand' => 'ديزرت فريش',
                'description' => 'مياه معالجة بأحدث التقنيات.',
                'base_price' => 6.00,
            ],
        ];

        $attributes = [
            [
                'name' => 'نوع المياه',
                'options' => [
                    ['label' => 'عادية',          'price_modifier' => 0],
                    ['label' => 'معدنية',          'price_modifier' => 5],
                    ['label' => 'فوارة',           'price_modifier' => 8],
                    ['label' => 'قلوية',           'price_modifier' => 10],
                    ['label' => 'منكّهة بالليمون', 'price_modifier' => 12],
                    ['label' => 'منكّهة بالنعناع', 'price_modifier' => 12],
                ],
            ],
            [
                'name' => 'الحجم',
                'options' => [
                    ['label' => '150ml', 'price_modifier' => 0],
                    ['label' => '250ml', 'price_modifier' => 2],
                    ['label' => '330ml', 'price_modifier' => 3],
                    ['label' => '500ml', 'price_modifier' => 5],
                    ['label' => '750ml', 'price_modifier' => 7],
                    ['label' => '1L',    'price_modifier' => 9],
                    ['label' => '1.5L',  'price_modifier' => 12],
                    ['label' => '2L',    'price_modifier' => 15],
                    ['label' => '5L',    'price_modifier' => 25],
                    ['label' => '10L',   'price_modifier' => 40],
                ],
            ],
            [
                'name' => 'نوع الغطاء',
                'options' => [
                    ['label' => 'عادي',       'price_modifier' => 0],
                    ['label' => 'سبورت',      'price_modifier' => 3],
                    ['label' => 'فليب توب',   'price_modifier' => 4],
                    ['label' => 'ضغط',        'price_modifier' => 5],
                ],
            ],
            [
                'name' => 'نوع العبوة',
                'options' => [
                    ['label' => 'بلاستيك PET',  'price_modifier' => 0],
                    ['label' => 'بلاستيك BPA Free', 'price_modifier' => 5],
                    ['label' => 'زجاج',         'price_modifier' => 15],
                    ['label' => 'ألومنيوم',     'price_modifier' => 20],
                    ['label' => 'كرتون',        'price_modifier' => 8],
                ],
            ],
            [
                'name' => 'درجة الحرارة',
                'options' => [
                    ['label' => 'عادية',  'price_modifier' => 0],
                    ['label' => 'باردة',  'price_modifier' => 3],
                    ['label' => 'مثلجة',  'price_modifier' => 5],
                    ['label' => 'دافئة',  'price_modifier' => 3],
                ],
            ],
            [
                'name' => 'التعبئة',
                'is_required' => false,
                'options' => [
                    ['label' => 'قطعة واحدة', 'price_modifier' => 0],
                    ['label' => 'كرتونة 6',   'price_modifier' => 10],
                    ['label' => 'كرتونة 12',  'price_modifier' => 18],
                    ['label' => 'كرتونة 24',  'price_modifier' => 30],
                ],
            ],
        ];

        foreach ($catalog as $row) {
            $product = Product::query()->create([...$row, 'is_active' => true]);

            foreach ($attributes as $attrData) {
                $options = $attrData['options'];
                $isRequired = $attrData['is_required'] ?? true;

                $attribute = ProductAttribute::query()->create([
                    'product_id' => $product->id,
                    'name' => $attrData['name'],
                    'is_required' => $isRequired,
                ]);

                foreach ($options as $opt) {
                    AttributeOption::query()->create([
                        'attribute_id' => $attribute->id,
                        'label' => $opt['label'],
                        'price_modifier' => $opt['price_modifier'],
                    ]);
                }
            }
        }
    }
}
