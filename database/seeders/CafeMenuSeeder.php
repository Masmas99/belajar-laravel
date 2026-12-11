<?php

namespace Database\Seeders;

use App\Models\CafeSetting;
use App\Models\CafeTable;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CafeMenuSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kafe.test'],
            [
                'name' => 'Owner Kafe',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@kafe.test'],
            [
                'name' => 'Kasir Staf',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAFF,
                'email_verified_at' => now(),
            ]
        );

        CafeSetting::firstOrCreate([], [
            'cafe_name' => 'Kopi Senja',
            'opening_hours' => '08:00 - 22:00 WIB',
            'wifi_info' => 'KopiSenja_WiFi / kopisenja2026',
            'whatsapp_number' => '6281234567890',
            'address' => 'Jl. Kemang Raya No. 24, Jakarta Selatan',
        ]);

        $categories = [
            ['name' => 'Signature Coffee', 'slug' => 'signature-coffee', 'sort_order' => 1],
            ['name' => 'Manual Brew', 'slug' => 'manual-brew', 'sort_order' => 2],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee', 'sort_order' => 3],
            ['name' => 'Pastry & Bakery', 'slug' => 'pastry-bakery', 'sort_order' => 4],
            ['name' => 'Main Course', 'slug' => 'main-course', 'sort_order' => 5],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $menus = [
            // Signature Coffee
            [
                'category_id' => $categoryMap['signature-coffee']->id,
                'name' => 'Es Kopi Susu Gula Aren',
                'description' => 'Espresso house blend dengan susu segar dan gula aren organik.',
                'price' => 28000,
                'discount_price' => 24000,
                'image_url' => 'menus/es-kopi-susu-gula-aren.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['signature-coffee']->id,
                'name' => 'Caramel Macchiato',
                'description' => 'Perpaduan espresso lembut, susu vanilla, dan saus karamel buatan sendiri.',
                'price' => 34000,
                'discount_price' => null,
                'image_url' => 'menus/caramel-macchiato.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['signature-coffee']->id,
                'name' => 'Sea Salt Cream Latte',
                'description' => 'Latte dingin dengan lapisan krim sea salt gurih yang lembut.',
                'price' => 36000,
                'discount_price' => 31000,
                'image_url' => 'menus/sea-salt-cream-latte.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['signature-coffee']->id,
                'name' => 'Cold Brew Citrus',
                'description' => 'Seduhan kopi dingin 14 jam dengan sentuhan irisan jeruk segar.',
                'price' => 32000,
                'discount_price' => null,
                'image_url' => 'menus/cold-brew-citrus.jpg',
                'is_available' => false,
                'is_best_seller' => false,
                'is_promo' => false,
            ],

            // Manual Brew
            [
                'category_id' => $categoryMap['manual-brew']->id,
                'name' => 'V60 Aceh Gayo',
                'description' => 'Single origin Aceh Gayo dengan karakter clean, floral, dan hint cokelat.',
                'price' => 32000,
                'discount_price' => null,
                'image_url' => 'menus/v60-aceh-gayo.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['manual-brew']->id,
                'name' => 'Japanese Iced Coffee Kintamani',
                'description' => 'Seduhan manual dingin biji Bali Kintamani yang segar dengan notes citrus.',
                'price' => 34000,
                'discount_price' => 29000,
                'image_url' => 'menus/japanese-iced-coffee.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['manual-brew']->id,
                'name' => 'Aeropress Flores Bajawa',
                'description' => 'Body medium dengan rasa nutty dan aftertaste manis alami.',
                'price' => 33000,
                'discount_price' => null,
                'image_url' => 'menus/aeropress-flores.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],

            // Non-Coffee
            [
                'category_id' => $categoryMap['non-coffee']->id,
                'name' => 'Uji Matcha Latte',
                'description' => 'Matcha ceremonial grade dari Uji, Jepang disajikan dengan susu creamy.',
                'price' => 35000,
                'discount_price' => 29000,
                'image_url' => 'menus/uji-matcha-latte.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['non-coffee']->id,
                'name' => 'Belgian Dark Chocolate',
                'description' => 'Cokelat hitam Belgia 70% yang pekat, tersedia hangat atau dingin.',
                'price' => 32000,
                'discount_price' => null,
                'image_url' => 'menus/belgian-dark-chocolate.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['non-coffee']->id,
                'name' => 'Lychee Yakult Sparkling',
                'description' => 'Minuman soda segar dengan buah leci utuh dan Yakult.',
                'price' => 28000,
                'discount_price' => null,
                'image_url' => 'menus/lychee-yakult-sparkling.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['non-coffee']->id,
                'name' => 'Hojicha Oat Latte',
                'description' => 'Teh hijau panggang Jepang dengan susu oat yang harum dan ringan.',
                'price' => 37000,
                'discount_price' => null,
                'image_url' => 'menus/hojicha-oat-latte.jpg',
                'is_available' => false,
                'is_best_seller' => false,
                'is_promo' => false,
            ],

            // Pastry & Bakery
            [
                'category_id' => $categoryMap['pastry-bakery']->id,
                'name' => 'Butter Croissant',
                'description' => 'Croissant renyah berlapis dengan mentega Prancis, dipanggang setiap pagi.',
                'price' => 25000,
                'discount_price' => 20000,
                'image_url' => 'menus/butter-croissant.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['pastry-bakery']->id,
                'name' => 'Pain au Chocolat',
                'description' => 'Pastry flaky dengan isian batang dark chocolate lumer di tengahnya.',
                'price' => 28000,
                'discount_price' => null,
                'image_url' => 'menus/pain-au-chocolat.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['pastry-bakery']->id,
                'name' => 'Almond Danish',
                'description' => 'Pastry lembut berisi krim almond dengan taburan irisan kacang almond panggang.',
                'price' => 29000,
                'discount_price' => null,
                'image_url' => 'menus/almond-danish.jpg',
                'is_available' => false,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['pastry-bakery']->id,
                'name' => 'Basque Burnt Cheesecake',
                'description' => 'Cheesecake panggang lembut dengan permukaan karamelisasi khas Spanyol.',
                'price' => 38000,
                'discount_price' => null,
                'image_url' => 'menus/basque-burnt-cheesecake.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => false,
            ],

            // Main Course
            [
                'category_id' => $categoryMap['main-course']->id,
                'name' => 'Chicken Katsu Curry Rice',
                'description' => 'Nasi hangat dengan ayam katsu renyah dan saus kari Jepang gurih.',
                'price' => 48000,
                'discount_price' => null,
                'image_url' => 'menus/chicken-katsu-curry.jpg',
                'is_available' => true,
                'is_best_seller' => true,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['main-course']->id,
                'name' => 'Truffle Mushroom Pasta',
                'description' => 'Spaghetti creamy dengan jamur champignon dan aroma minyak truffle.',
                'price' => 54000,
                'discount_price' => 45000,
                'image_url' => 'menus/truffle-mushroom-pasta.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => true,
            ],
            [
                'category_id' => $categoryMap['main-course']->id,
                'name' => 'Beef Teriyaki Rice Bowl',
                'description' => 'Irisan daging sapi saus teriyaki manis gurih dengan telur onsen.',
                'price' => 52000,
                'discount_price' => null,
                'image_url' => 'menus/beef-teriyaki-bowl.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['main-course']->id,
                'name' => 'Smoked Beef Aglio Olio',
                'description' => 'Spaghetti tumis bawang putih, cabai kering, minyak zaitun, dan smoked beef.',
                'price' => 46000,
                'discount_price' => null,
                'image_url' => 'menus/smoked-beef-aglio-olio.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
            [
                'category_id' => $categoryMap['main-course']->id,
                'name' => 'Fish & Chips Tartar',
                'description' => 'Fillet ikan dori goreng tepung renyah disajikan dengan kentang goreng dan saus tartar.',
                'price' => 49000,
                'discount_price' => null,
                'image_url' => 'menus/fish-and-chips.jpg',
                'is_available' => true,
                'is_best_seller' => false,
                'is_promo' => false,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['name' => $menu['name'], 'category_id' => $menu['category_id']],
                $menu
            );
        }

        $tables = [
            ['table_number' => '01', 'name' => 'Meja 01', 'capacity' => 2, 'location' => 'Indoor', 'is_active' => true],
            ['table_number' => '02', 'name' => 'Meja 02', 'capacity' => 4, 'location' => 'Indoor', 'is_active' => true],
            ['table_number' => '03', 'name' => 'Meja 03', 'capacity' => 4, 'location' => 'Indoor', 'is_active' => true],
            ['table_number' => '04', 'name' => 'Meja 04', 'capacity' => 4, 'location' => 'Outdoor', 'is_active' => true],
            ['table_number' => '05', 'name' => 'Meja 05', 'capacity' => 6, 'location' => 'Outdoor', 'is_active' => true],
            ['table_number' => 'VIP-1', 'name' => 'Ruang VIP 1', 'capacity' => 8, 'location' => 'VIP', 'is_active' => true],
        ];

        foreach ($tables as $table) {
            CafeTable::updateOrCreate(
                ['table_number' => $table['table_number']],
                $table
            );
        }
    }
}
