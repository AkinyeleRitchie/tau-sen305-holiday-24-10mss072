<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test login: test@example.com / password
        $users = User::factory(4)->create()->push(
            User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com'])
        );

        $categories = Category::factory(5)->create();

        $posts = Post::factory(20)
            ->recycle($users)
            ->recycle($categories)
            ->create();

        Comment::factory(50)
            ->recycle($users)
            ->recycle($posts->where('status', 'published'))
            ->create();
    }
}
