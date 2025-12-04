<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
   
    public function run(): void
    {
    
        Product::truncate();

        $products = [
           
            [
                'name'        => 'Espresso',
                'category'    => 'Coffee',
                'description' => 'Rich single shot of espresso.',
                'price'       => 2.20,
            ],
            [
                'name'        => 'Americano',
                'category'    => 'Coffee',
                'description' => 'Espresso with hot water for a clean, long coffee.',
                'price'       => 2.60,
            ],
            [
                'name'        => 'Caffè Latte',
                'category'    => 'Coffee',
                'description' => 'Smooth espresso with steamed milk.',
                'price'       => 3.50,
            ],
            [
                'name'        => 'Cappuccino',
                'category'    => 'Coffee',
                'description' => 'Espresso with steamed milk and thick milk foam.',
                'price'       => 3.60,
            ],
            [
                'name'        => 'Flat White',
                'category'    => 'Coffee',
                'description' => 'Velvety micro-foam with a strong espresso base.',
                'price'       => 3.70,
            ],
            [
                'name'        => 'Caramel Macchiato',
                'category'    => 'Coffee',
                'description' => 'Espresso with vanilla, milk and caramel drizzle.',
                'price'       => 3.95,
            ],
            [
                'name'        => 'Mocha',
                'category'    => 'Coffee',
                'description' => 'Chocolate, espresso and steamed milk.',
                'price'       => 4.10,
            ],

            [
                'name'        => 'Earl Grey',
                'category'    => 'Tea',
                'description' => 'Black tea with classic bergamot aroma.',
                'price'       => 2.70,
            ],
            [
                'name'        => 'Jasmine Green Tea',
                'category'    => 'Tea',
                'description' => 'Fragrant green tea scented with jasmine flowers.',
                'price'       => 2.70,
            ],
            [
                'name'        => 'Japanese Matcha',
                'category'    => 'Tea',
                'description' => 'Traditional whisked matcha with intense flavour.',
                'price'       => 3.90,
            ],

            [
                'name'        => 'Tiramisu',
                'category'    => 'Dessert',
                'description' => 'Classic coffee-flavoured Italian dessert.',
                'price'       => 4.50,
            ],
            [
                'name'        => 'Cheesecake',
                'category'    => 'Dessert',
                'description' => 'Baked cheesecake with berry sauce.',
                'price'       => 4.20,
            ],
            [
                'name'        => 'Donut',
                'category'    => 'Dessert',
                'description' => 'Soft ring donut with sugar glaze.',
                'price'       => 2.10,
            ],
            [
                'name'        => 'Brownie',
                'category'    => 'Dessert',
                'description' => 'Rich chocolate brownie with a fudgy centre.',
                'price'       => 2.80,
            ],
            [
                'name'        => 'Cookie',
                'category'    => 'Dessert',
                'description' => 'Crispy on the edge, chewy in the middle.',
                'price'       => 1.90,
            ],
            [
                'name'        => 'Egg Tart',
                'category'    => 'Dessert',
                'description' => 'Buttery pastry with smooth egg custard.',
                'price'       => 2.20,
            ],
            [
                'name'        => 'Scone',
                'category'    => 'Dessert',
                'description' => 'Served best with jam and clotted cream.',
                'price'       => 2.50,
            ],
            [
                'name'        => 'Croissant',
                'category'    => 'Dessert',
                'description' => 'Flaky, buttery French pastry.',
                'price'       => 2.40,
            ],
            [
                'name'        => 'Waffle',
                'category'    => 'Dessert',
                'description' => 'Crispy outside, soft inside, perfect with syrup.',
                'price'       => 3.60,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}