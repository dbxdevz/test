<?php

namespace Database\Seeders;

use App\Models\LdspPrice;
use App\Models\PvcPrice;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LdspPrice::create([
            'price' => 400
        ]);
        PvcPrice::create([
            'price' => 30
        ]);
        User::create([
            'name' => 'Balgynbek',
            'email' => 'balgynbek@uduisena.kz',
            'password' => \Hash::make('dbxdev0901'),
            'role_id' => 1
        ]);
        User::create([
            'name' => 'Duisen',
            'email' => 'duisen@uduisena.kz',
            'password' => \Hash::make('19771003'),
            'role_id' => 1
        ]);
        User::create([
            'name' => 'Baglan',
            'email' => 'baglan@admin.com',
            'password' => \Hash::make('password'),
            'role_id' => User::MODERATOR
        ]);

        $namesLDSP = ['Almas', 'Bakha', 'Marat', 'Tileukhan', 'Nurbolat', 'Daulet'];
        $namesPVC = ['Rakhman', 'Erkosh', 'Erka', 'Aidos'];
        $namesOfficeBoys = ['Nauryz', 'Asyl'];
        $namesOfficeGirls = ['Zhanka'];

        foreach ($namesLDSP as $name){
            User::create([
                'name' => $name,
                'email' => $name.'@uduisena.kz',
                'password' => \Hash::make('password'),
                'role_id' => User::LDSP
            ]);
        }
        foreach ($namesPVC as $name){
            User::create([
                'name' => $name,
                'email' => $name.'@uduisena.kz',
                'password' => \Hash::make('password'),
                'role_id' => User::PVC
            ]);
        }
        foreach ($namesOfficeBoys as $name){
            User::create([
                'name' => $name,
                'email' => $name.'@uduisena.kz',
                'password' => \Hash::make('password'),
                'role_id' => User::OFFICE,
            ]);
        }
        foreach ($namesOfficeGirls as $name){
            User::create([
                'name' => $name,
                'email' => $name.'@uduisena.kz',
                'password' => \Hash::make('password'),
                'role_id' => User::MODERATOR
            ]);
        }
    }
}
