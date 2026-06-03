<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    private $products = [
        [
            // https://ecipo.hu/p/sportcipok-calvin-klein-jeans-classic-cupsole-mg-canvas-ym0ym01218-fekete-0000304827433?utm_source=google&utm_medium=cpc&utm_campaign=%5BEOB%5D_%5BHU%5D_%5BP%5D_%5BPMAX%5D_Sneakersy_CSS&utm_id=20472027012&is_retargeting=true&pid=google&af_sub1=cpc&c=%5BEOB%5D_%5BHU%5D_%5BP%5D_%5BPMAX%5D_Sneakersy_CSS&af_click_lookback=3h&af_reengagement_window=1d&af_c_id=20472027012&gad_source=1&gad_campaignid=20477237882&gbraid=0AAAAADh65UQ1Ro6A5B3GU4Sihp4aDeQ3s&gclid=Cj0KCQjwotDBBhCQARIsAG5pinPrwGR4MXtoK2xida-KNWdGdZj-FcMjVIM0sLkiOWktqigi2tcrU2EaAhc0EALw_wcB&cookie_consent=true
            'category_id' => 1,
            'name' => 'Calvin Klein Jeans',
            'description' => 'Sportcipők Classic Cupsole Mg Canvas YM0YM01218 Fekete',
            'price' => 25400,
            'stock' => 10,
            'image' => 'sportcipok-calvin-klein-jeans-classic-cupsole-mg-canvas-ym0ym01218-fekete-0000304827433.jpg',
        ],
        [
            'category_id' => 3,
            'name' => 'Aldo',
            'description' => 'Magassarkú Brandie 13652182 Réz',
            'price' => 38040,
            'stock' => 45,
            'image' => 'magassarku-aldo-brandie-13652182-rez-0000305122674.webp',
        ],
        [
            'category_id' => 5,
            'name' => 'Converse',
            'description' => 'Tornacipő Chuck Taylor All Star Lift Platform A11876C Kék',
            'price' => 39230,
            'stock' => 13,
            'image' => 'tornacipo-converse-chuck-taylor-all-star-lift-platform-a11876c-kek-0000305511768.webp',
        ],
        [
            'category_id' => 2,
            'name' => 'Skechers',
            'description' => 'Bakancs Frosty Fun 401504N/NVBK Sötétkék',
            'price' => 20180,
            'stock' => 5,
            'image' => 'bakancs-skechers-frosty-fun-401504n-nvbk-navy-black-0000209078381.webp',
        ],
        [
            'category_id' => 1,
            'name' => 'CMP',
            'description' => 'Sportcipők Kids Hadil Leather Wp Urban 3Q84524 Szürke',
            'price' => 17670,
            'stock' => 7,
            'image' => 'sportcipok-cmp-kids-hadil-leather-wp-urban-3q84524-szurke-0000301394433.webp',
        ],
        [
            'category_id' => 10,
            'name' => 'adidas',
            'description' => 'Sportcipők Crazychaos 2000 IH0907 Szürke',
            'price' => 24990,
            'stock' => 91,
            'image' => 'sportcipok-adidas-crazychaos-2000-ih0907-szurke-0000304723353.webp',
        ],
        [
            'category_id' => 15,
            'name' => 'Roxy',
            'description' => 'Szandál CS8126-01 Fekete',
            'price' => 12995,
            'stock' => 3,
            'image' => 'szandal-roxy-cs8126-01-fekete-5906751034286.webp',
        ],
        [
            'category_id' => 12,
            'name' => 'Puma',
            'description' => 'Futócipő Flyer Lite 3 310797 05 Piros',
            'price' => 13740,
            'stock' => 5,
            'image' => 'futocipo-puma-flyer-lite-3-310797-05-piros-0000304561542.webp',
        ],
        [
            'category_id' => 2,
            'name' => 'Puma',
            'description' => 'Futball cipők Ultra Ultimate Mxsgc 107747-03 Sárga',
            'price' => 94990,
            'stock' => 2,
            'image' => 'cipo-puma-ultra-ultimate-mxsgc-107747-03-sarga-0000303320423.webp',
        ],
        [
            'category_id' => 3,
            'name' => 'Helly Hansen',
            'description' => 'Papucs Silde 11714-599 Sötétkék',
            'price' => 9810,
            'stock' => 66,
            'image' => 'papucs-helly-hansen-silde-11714-599-dark-sapphire-off-white-0000208793582.webp',
        ],
    ];

    public function run(): void
    {
        foreach ($this->products as $product) {
            Product::create($product);
        }
    }
}
