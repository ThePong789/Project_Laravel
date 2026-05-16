<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Role::create(['name'=>'admin']);
        Role::create(['name'=>'user']);
        Menu::create(['title'=>'Technology','sub_title'=>'technology']);
        Setting::create(['title'=>'CMS']);

        User::factory()->create([
            'name' => 'Pong',
            'role_id'=>1,
            'password'=>bcrypt('12345678'),
            'email' => 'admin@gmail.com',
            'is_supperadmin' =>1,
        ]);
    }
}
