<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Design', 'slug' => 'design'],
            ['name' => 'Business', 'slug' => 'business'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create tags
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'Tutorial', 'slug' => 'tutorial'],
            ['name' => 'Tips', 'slug' => 'tips'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }

        // Get first user (or create one)
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'tall-erdem@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 12',
                'excerpt' => 'Learn the basics of Laravel 12 and start building amazing web applications.',
                'content' => '<h2>Introduction</h2><p>Laravel 12 brings exciting new features and improvements. In this tutorial, we\'ll explore the fundamentals and get you started on your Laravel journey.</p><h3>Key Features</h3><ul><li>Improved performance</li><li>Better developer experience</li><li>Enhanced security</li></ul>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'categories' => [1, 3],
                'tags' => [1, 2, 4],
            ],
            [
                'title' => 'Modern Web Design Principles',
                'excerpt' => 'Discover the essential principles of modern web design that will make your sites stand out.',
                'content' => '<h2>Design Matters</h2><p>Great design is not just about aesthetics—it\'s about creating intuitive, user-friendly experiences.</p><h3>Core Principles</h3><ol><li>Simplicity</li><li>Consistency</li><li>Visual Hierarchy</li><li>Responsive Design</li></ol>',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'categories' => [2],
                'tags' => [5],
            ],
            [
                'title' => 'Building a Successful Startup',
                'excerpt' => 'Key strategies and insights for launching and growing a successful startup in 2026.',
                'content' => '<h2>The Startup Journey</h2><p>Starting a business is challenging but rewarding. Here are the essential steps to success.</p><h3>Steps to Success</h3><p>1. Validate your idea<br>2. Build an MVP<br>3. Get customer feedback<br>4. Iterate and improve</p>',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'categories' => [3],
                'tags' => [5],
            ],
        ];

        foreach ($posts as $postData) {
            $categories = $postData['categories'];
            $tags = $postData['tags'];
            unset($postData['categories'], $postData['tags']);

            $post = Post::create(array_merge($postData, ['user_id' => $user->id]));
            $post->categories()->attach($categories);
            $post->tags()->attach($tags);
        }
    }
}
