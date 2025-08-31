<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('is_admin', true)->first();
        $categories = Category::all();

        if ($adminUser && $categories->count() > 0) {
            for ($i = 1; $i <= 10; $i++) {
                $title = "Sample Article Title " . $i;
                Article::create([
                    'user_id' => $adminUser->id,
                    'category_id' => $categories->random()->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'image' => 'https://placehold.co/800x400/cccccc/333333?text=Article+' . $i,
                    'excerpt' => 'This is a short excerpt for sample article ' . $i . '. It gives a brief overview of the content.',
                    'body' => '<h3>Introduction</h3><p>This is the full body content for sample article ' . $i . '. It covers various details about the topic. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p><h3>Section 1</h3><p>More detailed information here. Proin eget tortor risus. Curabitur non nulla sit amet nisl tempus convallis quis ac lectus. Praesent sapien massa, convallis a cursus eu, sagittis at lacus. Vivamus suscipit tortor eget felis porttitor volutpat.</p>',
                    'is_published' => true,
                    'published_at' => Carbon::now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}