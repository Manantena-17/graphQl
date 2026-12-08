<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The default UserFactory password is "password"
        $users = collect([
            User::factory()->create(['name' => 'Alice', 'email' => 'alice@test.mg']),
            User::factory()->create(['name' => 'Bob', 'email' => 'bob@test.mg']),
        ])->merge(User::factory()->count(3)->create());

        $posts = Post::factory()
            ->count(15)
            ->state(fn () => ['user_id' => $users->random()->id])
            ->create();

        Comment::factory()
            ->count(40)
            ->state(fn () => [
                'post_id' => $posts->random()->id,
                'user_id' => $users->random()->id,
            ])
            ->create();
    }
}
