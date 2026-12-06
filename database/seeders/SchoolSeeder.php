<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;

class SchoolSeeder extends Seeder
{
    public function run()
    {
        $schools = [
            [
                'name' => 'SDN Jatiasih VIII Kota Bekasi',
                'address' => 'kec.Jatiasih, kota Bekasi',
                'coach_name' => 'kak Chelsea Fitra Ramadan Dwi Saputra',
                'member_count' => 9,
                'achievements' => 'Juara 1 O2SN kecamatan jatiasih 2025, Juara 1 tunggal ipsi pangdam jaya tingkat nasional 2025',
                'image_url' => 'image/jatiasih8.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SMP Negeri 29 Kota Bekasi',
                'address' => 'Kec.Bekasi Selatan, Kota Bekasi',
                'coach_name' => 'kak Chelsea Fitra Ramadan Dwi Saputra',
                'member_count' => 10,
                'achievements' => 'Juara 3 jakarta pencak silat nasional 2025, Juara 1 wasit juri championship 2024, Juara 3 Wasit Juri Championship 2024',
                'image_url' => 'image/smp29.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SMK Negeri 6 Kota Bekasi',
                'address' => 'kec.Bekasi Timur, Kota Bekasi',
                'coach_name' => 'kak Zakiyah Sadiyatul Fahirah',
                'member_count' => 12,
                'achievements' => '-Juara umum 3 Jakarta pencak silat Championship 2022,-Juara umum 1 kejuaraan SMA 8 cup Kota bekasi 2023',
                'image_url' => 'image/smk6.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SMK Negeri 7 Kota Bekasi',
                'address' => 'kec.Jatiasih, Kota Bekasi',
                'coach_name' => 'kak Irfan',
                'member_count' => 10,
                'achievements' => 'Juara 3 tanding kelas B putri kejuaraan pencak silat jakarta nasional 2025, Juara 3 tanding kelas C putri kejuaraan pencak silat jakarta nasional 2025, Juara 3 tanding kelas F putri kejuaraan pencak silat jakarta nasional 2025',
                'image_url' => 'image/smk7.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SDN Aren Jaya 7 Kota Bekasi',
                'address' => 'kec.Bekasi Timur, Kota Bekasi',
                'coach_name' => 'kak Adi Triantoro & kak Zakiyah Sadiyatul Fahirah',
                'member_count' => 15,
                'achievements' => 'Juara 1 Jakarta Silat nasional Kota bekasi, Juara 1 Jakarta Pencak Silat National Championship 2025',
                'image_url' => 'image/arenjaya7.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SDN Pulo Gebang 20 Kota Jakarta Timur',
                'address' => 'kec.Cakung, Kota jakarta Timur',
                'coach_name' => 'Kak baasitsyah ramdani',
                'member_count' => 60,
                'achievements' => '-juara 3 tunggal putra piala menpora tingkat nasional 2025, -Juara 2 tanding kelas A putra menpora tingkat nasional 2025',
                'image_url' => 'image/pg20.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SMP Avicenna',
                'address' => 'kec.Bekasi Utara, Kota Bekasi',
                'coach_name' => 'Kak Irfan',
                'member_count' => 5,
                'achievements' => 'Juara 2 Wasit juri championship tingkat provinsi jawa barat, Juara 2 Kejuaraan chandrabhaga kota bekasi',
                'image_url' => 'image/avicenna.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SDN Aren Jaya 15 Kota Bekasi',
                'address' => 'kec.Bekasi Timur, Kota Bekasi',
                'coach_name' => 'Kak Zakiyah',
                'member_count' => 20,
                'achievements' => 'Juara 3 tunggal Jakarta Pencak Silat Championship 2026, Juara 2 tanding putra pangdam jaya 2025',
                'image_url' => 'image/arenjaya15.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SDN Aren Jaya 11 Kota Bekasi',
                'address' => 'kec.Bekasi Timur, Kota Bekasi',
                'coach_name' => 'kak zakiyah',
                'member_count' => 15,
                'achievements' => 'Juara 3 tunggal putra Jakarta Pencak Silat Championship 2026, Juara 2 tanding putri pangdam jaya 2025.',
                'image_url' => 'image/arenjaya11.jpeg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'SMK Tridaya sakti ',
                'address' => 'kec.Tambun Selatan, Kabupaten Bekasi',
                'coach_name' => 'Kak Kevin Dimas Prayoga',
                'member_count' => 10,
                'achievements' => 'Juara 3 tunggal putra Jakarta Pencak Silat Championship 2026, Juara 2 tanding putri pangdam jaya 2025.',
                'image_url' => 'image/tridaya.jpeg',
                'status' => 'Aktif',
            ],
        ];

        foreach ($schools as $school) {
            School::create($school);
        }
    }
}