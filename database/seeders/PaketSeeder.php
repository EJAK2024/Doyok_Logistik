<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */ 
    public function run(): void
    {
        DB::table('pakets')->insert([
            ['resi_id' => '#GP-98210-US', 'asal' => 'New York, USA', 'tujuan' => 'Jakarta, ID', 'status' => 'transit'],
            ['resi_id' => '#GP-44120-JP', 'asal' => 'Tokyo, Japan', 'tujuan' => 'Kuala Lumpur, MY', 'status' => 'delivered'],
            ['resi_id' => '#GP-11029-UK', 'asal' => 'London, UK', 'tujuan' => 'Surabaya, ID', 'status' => 'issue'],
        ]);
    }
}

