<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
    $categories = [
      ['name'=>'Cooling & Air Treatment','slug'=>'cooling-air-treatment'],
      ['name'=>'Entertainment Appliance','slug'=>'entertainment-appliance'],
      ['name'=>'Laundry Appliance','slug'=>'laundry-appliance'],
      ['name'=>'Kitchen Appliance','slug'=>'kitchen-appliance'],
      ['name'=>'Computing & Home Office','slug'=>'computing-home-office'],
      ['name'=>'Water Pumps & Heater','slug'=>'water-pumps-heater'],
    ];
    foreach($categories as $category) Category::create($category);
    
    $category = Category::where('slug','cooling-air-treatment')->first();
    $user = User::create(['name'=>'Tukang AC','email'=>'tukangac@example.com','password'=>Hash::make('password'),'role'=>'technician', 'category_id'=>$category->id]);
    }
}
