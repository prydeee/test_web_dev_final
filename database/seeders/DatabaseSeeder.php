<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Titipan;
use App\Models\Sewa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@titipsewa.com',
            'password' => bcrypt('12345678'),
        ]);

        $mobilio = Kendaraan::create([
            'merk' => 'Honda',
            'jenis' => 'MPV',
            'nama' => 'Mobilio',
            'nopol' => 'B 1234 ABC'
        ]);
        
        $expander = Kendaraan::create([
            'merk' => 'Mitsubishi',
            'jenis' => 'SUV',
            'nama' => 'Expander',
            'nopol' => 'B 4321 ABC'
        ]);
        
        $pajero = Kendaraan::create([
            'merk' => 'Mitsubishi',
            'jenis' => 'SUV',
            'nama' => 'Pajero Sport',
            'nopol' => 'B 1111 ABC'
        ]);
    
        Titipan::create([
            'id_kendaraan' => $mobilio->id_kendaraan,
            'tgl_titip' => '2022-04-01',
            'harga_sewa' => 500000,
            'tgl_berakhir' => null
        ]);
        
        $titipanExpander = Titipan::create([
            'id_kendaraan' => $expander->id_kendaraan,
            'tgl_titip' => '2023-05-03',
            'harga_sewa' => 560000,
            'tgl_berakhir' => null
        ]);
        
        Titipan::create([
            'id_kendaraan' => $pajero->id_kendaraan,
            'tgl_titip' => '2023-04-01',
            'harga_sewa' => 1500000,
            'tgl_berakhir' => '2023-04-30'
        ]);
    
        Sewa::create([
            'id_titip' => $titipanExpander->id_titip,
            'tgl_awal' => '2023-06-01',
            'tgl_akhir' => '2023-06-10'
        ]);
    }
}