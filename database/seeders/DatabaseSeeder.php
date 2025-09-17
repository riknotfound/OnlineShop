<?php

namespace Database\Seeders;

use App\Models\category;
use App\Models\User;
use App\Models\Member;
use App\Models\produtc;
use GuzzleHttp\Promise\Create;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::create([
            'id' => 1,
            'name' => 'Fawwaz Zaidan',
            'email' => 'fawwaz@gmail.com',
            'level' => 'member',
            'password' => bcrypt('2211')
        ]);
        User::create([
            'id' => 2,
            'name' => 'Fawwaz',
            'email' => 'awaz@gmail.com',
            'level' => 'admin',
            'password' => bcrypt('1234')
        ]);
        Member::create([
            'id' => 1,
            'name' => 'Fawwaz Zaidan',
            'nohp' => '08963725337',
            'address' => 'Singaparna',
            'users_id' => 1,
        ]);
        Member::create([
            'id' => 2,
            'name' => 'Fawwaz',
            'nohp' => '08963725356',
            'address' => 'Salawu',
            'users_id' => 2,
        ]);
        Category::create([
            'id' => 1,
            'name' => 'Disney',
        ]);
        Category::create([
            'id' => 2,
            'name' => 'Exclusive Item',
        ]);
        produtc::create([
            'id' => 1,
            'name' => 'JanSport Disney Superbreak',
            'price' => 1200000,
            'description' => 'Backpack JanSport High Quality',
            'image' => 'js1.jpg',
            'categories_id' => 1,
        ]);
        produtc::create([
            'id' => 2,
            'name' => 'JanSport Disney Superbreak Brown',
            'price' => 1100000,
            'description' => 'Backpack JanSport High Quality',
            'image' => 'js2.jpg',
            'categories_id' => 1,
        ]);
    }
}
