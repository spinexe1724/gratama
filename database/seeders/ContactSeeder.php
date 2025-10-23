<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        db::table('contact')->insert([
           'name' => 'PT.GRATAMA FINANCE INDONESIA',
           'description' => 'CONTACTS',
           'logo' => 'logo.png',
           'alamat' => 'Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan',
           'email' => 'csadmin@gratama-finance.co.id',
           'telepon' => '021-51402228',
           'whatsapp' => '087736879970',
           'maps_embed' => 'maps.com',
        ]);
    }
}
