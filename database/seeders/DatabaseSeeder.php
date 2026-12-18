<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Settings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
            'name' => 'سوپر ادمین',
            'email' => 'jamsavage56@gmail.com',
            'password' => Hash::make('123456'),
            'role'     => 'super_admin',


            ]);



        $defaultSettings = [
            ['key' => 'question_count',     'value' => '30'],
            ['key' => 'passing_percentage', 'value' => '50'],
            ['key' => 'max_link_uses',      'value' => '2'],

        ];
        foreach ($defaultSettings as $item) {
            Settings::updateOrCreate(['key' => $item['key']], $item);
    }   }
}
