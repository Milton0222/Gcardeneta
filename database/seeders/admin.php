<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class admin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        User::create([
            'name'=>'User Teste',
            'email'=>'kizalusoft@gmail.com',
            'password'=>bcrypt(123456789),
            'isPedagogico'=>1,
            'isSecretaria'=>1,
            'isCordenador'=>1,
            'isMembro'=>1
        ]);
    }
}
