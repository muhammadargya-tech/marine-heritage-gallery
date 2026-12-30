<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $oldStockUrls = [
            'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1452421822248-d4c2b47f0c81?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1621155346337-1d19476ba7d6?auto=format&fit=crop&w=900&q=80',
        ];

        $items = [
            [
                'title_id' => 'Artefak Dinasti Maritim',
                'title_en' => 'Maritime Dynasty Artifacts',
                'category' => 'artifact',
                'description_id' => 'Koleksi artefak yang menggambarkan kejayaan armada dan perdagangan laut pada era kerajaan maritim Nusantara.',
                'description_en' => 'Artifacts illustrating the glory of fleets and maritime trade during the Nusantara maritime kingdoms.',
                'image_path' => 'images/watermarked_img_3477835410553399527.webp',
                'sort_order' => 1,
            ],
            [
                'title_id' => 'Peralatan Navigasi Kuno',
                'title_en' => 'Ancient Navigation Instruments',
                'category' => 'navigation',
                'description_id' => 'Instrumen navigasi tradisional yang digunakan para pelaut Nusantara untuk menaklukkan samudera.',
                'description_en' => 'Traditional navigation instruments used by Nusantara seafarers to cross the oceans.',
                'image_path' => 'images/foto-reservasi-kunjunga.png',
                'sort_order' => 2,
            ],
            [
                'title_id' => 'Koleksi Mata Uang Kuno',
                'title_en' => 'Ancient Coin Collection',
                'category' => 'numismatics',
                'description_id' => 'Koin dan mata uang kuno yang menjadi bukti jalur perdagangan maritim Indonesia dengan dunia.',
                'description_en' => 'Coins and ancient currencies evidencing Indonesia’s maritime trade routes with the world.',
                'image_path' => 'images/tentang-kami.png',
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            $collection = Collection::firstOrCreate(
                ['title_id' => $item['title_id']],
                array_merge($item, ['is_featured' => true, 'is_active' => true])
            );

            if (in_array($collection->image_path, $oldStockUrls, true)) {
                $collection->update(['image_path' => $item['image_path']]);
            }
        }
    }
}
