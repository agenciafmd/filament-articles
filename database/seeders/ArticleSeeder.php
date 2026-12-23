<?php

declare(strict_types=1);

namespace Agenciafmd\Articles\Database\Seeders;

use Agenciafmd\Articles\Database\Factories\ArticleFactory;
use Agenciafmd\Articles\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::query()
            ->truncate();

        DB::transaction(static fn () => ArticleFactory::new()
            ->count(50)
            ->create());
    }
}
