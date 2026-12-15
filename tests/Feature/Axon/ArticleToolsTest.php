<?php

declare(strict_types=1);

namespace Agenciafmd\Articles\Tests\Feature\Axon;

use Agenciafmd\Admix\Database\Factories\UserFactory;
use Agenciafmd\Admix\Models\User;
use Agenciafmd\Articles\Database\Factories\ArticleFactory;
use Agenciafmd\Articles\Models\Article;
use Agenciafmd\Axon\Testing\AxonToolCaller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

beforeEach(function (): void {
    if (! class_exists(AxonToolCaller::class)) {
        $this->markTestSkipped('agenciafmd/filament-axon não está instalado no projeto.');
    }

    Storage::fake('local');
    Storage::fake('public');

    $user = UserFactory::new()->create()->fresh();
    assert($user instanceof User);
    $this->user = $user;
});

it('creates an article with a unique slug from the title', function (): void {
    ArticleFactory::new()->create(['title' => 'Verão 2027', 'slug' => 'verao-2027']);

    $result = AxonToolCaller::call('articles_create', ['title' => 'Verão 2027', 'summary' => 'Resumo', 'content' => '<p>Texto</p>'], $this->user);

    expect($result->isError())->toBeFalse()
        ->and(Article::query()->latest('id')->value('slug'))->toBe('verao-2027-2');
});

it('keeps the YouTube id of a video', function (): void {
    config()->set('filament-articles.video.visible', true);
    $article = ArticleFactory::new()->create(['title' => 'Verão']);

    $result = AxonToolCaller::call('articles_update', ['record' => 'Verão', 'video' => 'https://www.youtube.com/watch?v=aZ6cPPL3QEU'], $this->user);

    expect($result->isError())->toBeFalse()
        ->and($article->refresh()->video)->toBe('https://youtu.be/aZ6cPPL3QEU');
});

it('refuses a video that is not on YouTube', function (): void {
    config()->set('filament-articles.video.visible', true);
    ArticleFactory::new()->create(['title' => 'Verão']);

    $result = AxonToolCaller::call('articles_update', ['record' => 'Verão', 'video' => 'https://vimeo.com/1'], $this->user);

    expect($result->error)->toBe('O vídeo não é uma URL do YouTube.');
});

it('does not write a field the panel hides', function (): void {
    config()->set('filament-articles.subtitle.visible', false);
    $article = ArticleFactory::new()->create(['title' => 'Verão', 'subtitle' => 'Antes']);

    AxonToolCaller::call('articles_update', ['record' => 'Verão', 'subtitle' => 'Depois'], $this->user);

    expect($article->refresh()->subtitle)->toBe('Antes');
});
