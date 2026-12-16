<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wisata.test'],
            [
                'name' => 'Admin Pariwisata',
                'password' => 'password',
                'phone' => '081234567890',
                'city' => 'Makassar',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@wisata.test'],
            [
                'name' => 'Peserta Trip',
                'password' => 'password',
                'phone' => '085298765432',
                'city' => 'Makassar',
                'role' => 'user',
            ]
        );

        $packages = [
            // SULAWESI
            [
                'title' => 'Open Trip Puncak Gunung Lompobattang',
                'location' => 'Gowa, Sulawesi Selatan',
                'trip_type' => 'Open Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 375000,
                'quota' => 15,
                'description' => 'Pendakian melewati jalur hutan pegunungan di Gowa, Sulawesi Selatan menuju puncak dengan panorama savana dan lautan awan.',
                'itinerary' => "Hari 1: Titik kumpul & pendakian menuju Pos Camp\nHari 2: Summit ke Puncak Lompobattang & kembali ke area camp\nHari 3: Turun menuju basecamp & perjalanan pulang",
                'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Lembah Ramma & Malino',
                'location' => 'Malino, Sulawesi Selatan',
                'trip_type' => 'Open Trip',
                'duration' => '2 Hari 1 Malam',
                'price' => 280000,
                'quota' => 20,
                'description' => 'Wisata alam dan camping santai di kawasan Lembah Ramma, Malino, Sulawesi Selatan dengan udara sejuk dan aliran sungai jernih.',
                'itinerary' => "Hari 1: Perjalanan ke Malino, trekking ke Lembah Ramma & pasang tenda\nHari 2: Aktivitas pagi di lembah & perjalanan pulang",
                'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Dataran Tinggi Tana Toraja',
                'location' => 'Tana Toraja, Sulawesi Selatan',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 1250000,
                'quota' => 8,
                'description' => 'Perjalanan privat menjelajahi situs budaya tradisional, perbukitan hijau, dan desa adat di Tana Toraja, Sulawesi Selatan.',
                'itinerary' => "Hari 1: Penjemputan & wisata budaya desa adat\nHari 2: Kunjungan titik pandang perbukitan & situs sejarah\nHari 3: Wisata kuliner, oleh-oleh & pengantaran kembali",
                'image_url' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Bahari Taman Nasional Wakatobi',
                'location' => 'Wakatobi, Sulawesi Tenggara',
                'trip_type' => 'Private Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 2450000,
                'quota' => 8,
                'description' => 'Paket privat eksklusif menikmati taman bawah laut, pulau pasir putih, dan snorkeling di perairan jernih Wakatobi, Sulawesi Tenggara.',
                'itinerary' => "Hari 1: Penjemputan bandara & check-in penginapan pesisir\nHari 2: Private boat snorkeling terumbu karang Wakatobi\nHari 3: Kunjungan Pulau Hoga & desa pesisir\nHari 4: Pengantaran kembali ke bandara",
                'image_url' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Taman Laut Bunaken',
                'location' => 'Manado, Sulawesi Utara',
                'trip_type' => 'Open Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 950000,
                'quota' => 14,
                'description' => 'Eksplorasi bahari di Taman Laut Bunaken, Manado, Sulawesi Utara dengan spot snorkeling terumbu karang dan perairan jernih.',
                'itinerary' => "Hari 1: Tiba di Manado & penyebrangan ke Pulau Bunaken\nHari 2: Snorkeling di spot terumbu karang terbaik Bunaken\nHari 3: Santai tepi pantai & kembali ke Manado",
                'image_url' => 'https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Kepulauan Togean',
                'location' => 'Tojo Una-Una, Sulawesi Tengah',
                'trip_type' => 'Open Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 1450000,
                'quota' => 12,
                'description' => 'Menjelajah gugusan pulau tropis, laguna biru, dan pantai pasir putih di Kepulauan Togean, Sulawesi Tengah.',
                'itinerary' => "Hari 1: Penyebrangan menuju kawasan Kepulauan Togean\nHari 2: Island hopping, snorkeling & kunjungan laguna\nHari 3: Eksplorasi pantai pasir putih & matahari terbenam\nHari 4: Perjalanan kembali ke daratan",
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
            ],

            // JAWA
            [
                'title' => 'Open Trip Sunrise Bromo & Bukit Teletubbies',
                'location' => 'Probolinggo, Jawa Timur',
                'trip_type' => 'Open Trip',
                'duration' => '2 Hari 1 Malam',
                'price' => 520000,
                'quota' => 18,
                'description' => 'Menyaksikan matahari terbit di kawasan Gunung Bromo, lautan pasir, kawah, dan padang rumput di Probolinggo, Jawa Timur.',
                'itinerary' => "Hari 1: Penjemputan & persiapan menuju kawasan Bromo\nHari 2: Sunrise point, jeep lautan pasir, Kawah Bromo & Bukit Teletubbies",
                'image_url' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Jeep Bromo & Air Terjun Tumpak Sewu',
                'location' => 'Lumajang & Probolinggo, Jawa Timur',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 1650000,
                'quota' => 6,
                'description' => 'Perjalanan privat dengan armada khusus menjelajahi panorama tirai air terjun Tumpak Sewu dan sunrise Gunung Bromo.',
                'itinerary' => "Hari 1: Penjemputan & perjalanan menuju kawasan Lumajang\nHari 2: Eksplorasi Air Terjun Tumpak Sewu & menuju Bromo\nHari 3: Private Jeep sunrise Bromo & pengantaran pulang",
                'image_url' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Kawah Ijen Blue Fire',
                'location' => 'Banyuwangi, Jawa Timur',
                'trip_type' => 'Open Trip',
                'duration' => '2 Hari 1 Malam',
                'price' => 490000,
                'quota' => 16,
                'description' => 'Pendakian malam menuju Kawah Ijen di Banyuwangi, Jawa Timur dengan danau kawah berwarna hijau toska yang ikonik.',
                'itinerary' => "Hari 1: Berkumpul di basecamp & persiapan pendakian dini hari\nHari 2: Trekking ke puncak Kawah Ijen, sunrise & turun ke pos",
                'image_url' => 'https://images.unsplash.com/photo-1570789210967-2cac24794a0a?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Eksplorasi Budaya & Alam Yogyakarta',
                'location' => 'Sleman & Bantul, DI Yogyakarta',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 980000,
                'quota' => 10,
                'description' => 'Perjalanan privat mengunjungi situs candi bersejarah, kawasan perbukitan, dan wisata kuliner di DI Yogyakarta.',
                'itinerary' => "Hari 1: Penjemputan & wisata situs bersejarah\nHari 2: Eksplorasi perbukitan & pantai selatan\nHari 3: Wisata belanja & pengantaran pulang",
                'image_url' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Kawah Putih & Perkebunan Ciwidey',
                'location' => 'Bandung, Jawa Barat',
                'trip_type' => 'Open Trip',
                'duration' => '1 Hari',
                'price' => 260000,
                'quota' => 20,
                'description' => 'Wisata sehari penuh menikmati danau kawah berair putih kehijauan dan hamparan kebun teh sejuk di Bandung, Jawa Barat.',
                'itinerary' => "Pagi: Keberangkatan menuju kawasan Ciwidey, Bandung\nSiang: Kunjungan Kawah Putih & area perkebunan teh\nSore: Kembali ke titik penjemputan",
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80',
            ],

            // BALI & NUSA TENGGARA
            [
                'title' => 'Private Trip Ubud, Kintamani & Tegallalang Bali',
                'location' => 'Gianyar & Bangli, Bali',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 1550000,
                'quota' => 8,
                'description' => 'Perjalanan privat menikmati terasering sawah Ubud, panorama Gunung dan Danau Batur di Kintamani, serta wisata seni Bali.',
                'itinerary' => "Hari 1: Penjemputan bandara & wisata budaya Ubud\nHari 2: Terasering Tegallalang & panorama Kintamani\nHari 3: Wisata oleh-oleh & pengantaran bandara",
                'image_url' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Nusa Penida Barat & Timur',
                'location' => 'Klungkung, Bali',
                'trip_type' => 'Open Trip',
                'duration' => '2 Hari 1 Malam',
                'price' => 680000,
                'quota' => 15,
                'description' => 'Menjelajah tebing kapur dramatis, pantai berpasir putih, dan panorama samudra di Pulau Nusa Penida, Bali.',
                'itinerary' => "Hari 1: Penyebrangan cepat & eksplorasi destinasi barat Nusa Penida\nHari 2: Eksplorasi destinasi timur & kembali ke Bali daratan",
                'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Sailing Komodo & Pulau Padar',
                'location' => 'Labuan Bajo, Nusa Tenggara Timur',
                'trip_type' => 'Open Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 1850000,
                'quota' => 14,
                'description' => 'Pelayaran di perairan Labuan Bajo, NTT mengunjungi Pulau Padar, pantai merah muda, dan habitat satwa Komodo.',
                'itinerary' => "Hari 1: Berlayar dari Labuan Bajo & kunjungan pulau sekitar\nHari 2: Trekking Pulau Padar, Pink Beach & snorkeling\nHari 3: Kunjungan pulau & kembali ke Labuan Bajo",
                'image_url' => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Savana & Bukit Wairinding Sumba',
                'location' => 'Sumba Timur, Nusa Tenggara Timur',
                'trip_type' => 'Private Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 2600000,
                'quota' => 6,
                'description' => 'Menjelajahi perbukitan savana luas, air terjun tersembunyi, dan pantai eksotis di Pulau Sumba bersama pemandu privat.',
                'itinerary' => "Hari 1: Penjemputan & sunset di Bukit Wairinding\nHari 2: Eksplorasi air terjun & desa adat Sumba\nHari 3: Wisata pantai savana & laguna\nHari 4: Pengantaran ke bandara",
                'image_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Open Trip Bukit Merese & Pantai Tanjung Aan',
                'location' => 'Lombok Tengah, Nusa Tenggara Barat',
                'trip_type' => 'Open Trip',
                'duration' => '2 Hari 1 Malam',
                'price' => 590000,
                'quota' => 16,
                'description' => 'Menikmati hamparan bukit savana menghadap laut selatan di Bukit Merese dan garis pantai pasir merica di Lombok Tengah, NTB.',
                'itinerary' => "Hari 1: Eksplorasi Pantai Tanjung Aan & sunset di Bukit Merese\nHari 2: Wisata pesisir selatan Lombok & kepulangan",
                'image_url' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=900&q=80',
            ],

            // KALIMANTAN
            [
                'title' => 'Open Trip Kepulauan Derawan & Labuan Cermin',
                'location' => 'Berau, Kalimantan Timur',
                'trip_type' => 'Open Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 1650000,
                'quota' => 12,
                'description' => 'Wisata bahari ke Pulau Derawan, Maratua, dan Danau Labuan Cermin berair dua rasa di Berau, Kalimantan Timur.',
                'itinerary' => "Hari 1: Perjalanan menuju Berau & penyebrangan ke Derawan\nHari 2: Kunjungan Danau Labuan Cermin & wisata bahari\nHari 3: Snorkeling & eksplorasi pulau sekitar\nHari 4: Kembali ke Berau",
                'image_url' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Susur Sungai Tanjung Puting',
                'location' => 'Kotawaringin Barat, Kalimantan Tengah',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 2300000,
                'quota' => 6,
                'description' => 'Perjalanan menyusuri hutan hujan tropis menggunakan kapal klotok privat di Taman Nasional Tanjung Puting, Kalimantan Tengah.',
                'itinerary' => "Hari 1: Penjemputan Pangkalan Bun & naik kapal klotok privat\nHari 2: Susur sungai & kunjungan pusat konservasi hutan\nHari 3: Sarapan di atas kapal & kembali ke pelabuhan",
                'image_url' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80',
            ],

            // SUMATRA
            [
                'title' => 'Open Trip Danau Toba & Pulau Samosir',
                'location' => 'Samosir, Sumatra Utara',
                'trip_type' => 'Open Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 790000,
                'quota' => 16,
                'description' => 'Menjelajah kawasan Danau Toba, perbukitan panoramik, dan budaya lokal di Pulau Samosir, Sumatra Utara.',
                'itinerary' => "Hari 1: Perjalanan menuju kawasan Danau Toba & penyebrangan\nHari 2: Keliling Pulau Samosir, bukit panoramik & desa wisata\nHari 3: Wisata budaya & perjalanan kembali",
                'image_url' => 'https://images.unsplash.com/photo-1505881502353-a1986add3762?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Lembah Harau & Kelok 9 Minangkabau',
                'location' => 'Lima Puluh Kota & Bukittinggi, Sumatra Barat',
                'trip_type' => 'Private Trip',
                'duration' => '3 Hari 2 Malam',
                'price' => 1350000,
                'quota' => 8,
                'description' => 'Perjalanan privat mengelilingi tebing granit Lembah Harau, jembatan Kelok 9, dan kota wisata Bukittinggi di Sumatra Barat.',
                'itinerary' => "Hari 1: Penjemputan Padang & perjalanan ke Bukittinggi\nHari 2: Wisata Lembah Harau, Kelok 9 & kuliner Minang\nHari 3: Jam Gadang, Ngarai Sianok & kembali ke Padang",
                'image_url' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=900&q=80',
            ],

            // MALUKU & PAPUA
            [
                'title' => 'Open Trip Kepulauan Banda Neira',
                'location' => 'Maluku Tengah, Maluku',
                'trip_type' => 'Open Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 2100000,
                'quota' => 12,
                'description' => 'Menjelajah gugusan pulau bersejarah, benteng peninggalan, dan perairan jernih di Banda Neira, Maluku Tengah.',
                'itinerary' => "Hari 1: Tiba di Banda Neira & orientasi kawasan kota tua\nHari 2: Snorkeling di spot terumbu karang & pulau sekitar\nHari 3: Kunjungan situs sejarah & bukit panoramik\nHari 4: Persiapan kepulangan",
                'image_url' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Private Trip Piaynemo & Telaga Bintang Raja Ampat',
                'location' => 'Raja Ampat, Papua Barat Daya',
                'trip_type' => 'Private Trip',
                'duration' => '4 Hari 3 Malam',
                'price' => 3850000,
                'quota' => 8,
                'description' => 'Eksplorasi gugusan pulau karst ikonik Piaynemo, laguna biru, dan keindahan bawah laut di Raja Ampat, Papua Barat Daya.',
                'itinerary' => "Hari 1: Penyebrangan menuju kawasan wisata Raja Ampat\nHari 2: Kunjungan Piaynemo, Telaga Bintang & snorkeling\nHari 3: Island hopping & wisata bahari\nHari 4: Kembali menuju pelabuhan utama",
                'image_url' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(['title' => $package['title']], $package);
        }
    }
}