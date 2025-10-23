<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        User::create([
           'name' => 'Romy',
           'email' => 'romy@gratama-finance.co.id',
           'password' => Hash::make('admin123')
       ]);

       
    }
    
}
