<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use App\Models\Testimonial;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PHPUnit\Event\Code\Test;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // $this->call(RolePermissionSeeder::class);

        Menu::create([
            'name' => 'Espresso',
            'description' => 'Strong and bold espresso shot.',
            'category' => 'Coffee',
            'price' => 30000,
            'isSignature' => true,
            'image' => 'espresso.jpg',
        ]);
        Testimonial::create([
            'name' = 'John Doe',
            'message' = 'Great coffee and ambiance! Highly recommend to everyone.',
        ]);
    }


}