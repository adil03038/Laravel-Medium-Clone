<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            "name" => "Adil Ahmed",
            "email" => "adilahmed03038@gmail.com",
            "email_verified_at" => now(),
            "password" =>  Hash::make('password'),
        ]);
        
        // $categories = [
        //     "Technology",
        //     "Health",
        //     "Lifestyle",
        //     "Education",
        //     "Travel",
        //     "Food",
        //     "Finance",
        //     "Entertainment",
        // ];

        // foreach ($categories as $category) {
        //     Category::create(["name" => $category,]);
        // }

        // Post::factory(100)->create();
    }
}
