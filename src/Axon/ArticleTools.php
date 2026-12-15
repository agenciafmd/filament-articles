<?php

declare(strict_types=1);

namespace Agenciafmd\Articles\Axon;

use Agenciafmd\Articles\Resources\Articles\ArticleResource;
use Agenciafmd\Axon\Attachments\Attachment;
use Agenciafmd\Axon\Tools\ResourceTools;
use Agenciafmd\Support\Helper;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Override;

/**
 * O CRUD de artigos no agente (filament-axon). Os campos que o config esconde do formulário ficam fora; a galeria
 * (`images`) fica para o painel.
 */
final class ArticleTools extends ResourceTools
{
    public function resource(): string
    {
        return ArticleResource::class;
    }

    public function columns(): array
    {
        return ['id', 'is_active', 'star', 'title', 'subtitle', 'author', 'summary', 'published_at', 'tags', 'slug'];
    }

    public function writable(): array
    {
        return array_filter([
            'title' => ['type' => 'string', 'title' => __('Title'), 'minLength' => 3, 'maxLength' => 255],
            'subtitle' => $this->visible('subtitle') ? ['type' => 'string', 'title' => __('Subtitle'), 'maxLength' => 255] : null,
            'summary' => ['type' => 'string', 'title' => __('Summary')],
            'content' => ['type' => 'string', 'title' => __('Content'), 'description' => 'HTML (p, h2, h3, ul, ol, a, strong, em).'],
            'video' => $this->visible('video') ? ['type' => 'string', 'title' => __('Video'), 'description' => 'URL do YouTube.'] : null,
            'is_active' => ['type' => 'boolean', 'title' => __('Is active')],
            'star' => ['type' => 'boolean', 'title' => __('Star')],
            'published_at' => ['type' => 'string', 'title' => __('Published at'), 'description' => 'Data e hora (AAAA-MM-DD HH:MM).'],
            'tags' => ['type' => 'array', 'title' => __('Tags'), 'items' => ['type' => 'string']],
        ]);
    }

    public function required(): array
    {
        return $this->visible('subtitle') ? ['title', 'summary', 'content', 'subtitle'] : ['title', 'summary', 'content'];
    }

    public function lookup(): array
    {
        return ['title', 'slug'];
    }

    public function filters(): array
    {
        return ['is_active', 'star'];
    }

    public function files(): array
    {
        if (! $this->visible('image')) {
            return [];
        }

        return ['image' => 'Imagem de capa, cortada em ' . $this->width() . 'x' . $this->height() . '.'];
    }

    #[Override]
    protected function slugFrom(): string
    {
        return 'title';
    }

    #[Override]
    protected function filling(Model $record, array $values): void
    {
        if (! array_key_exists('video', $values)) {
            return;
        }

        $video = Helper::sanitizeYoutube($values['video']);

        if ($video === null) {
            throw new InvalidArgumentException('O vídeo não é uma URL do YouTube.');
        }

        $record->setAttribute('video', $video);
    }

    #[Override]
    protected function storing(Model $record, string $column, Attachment $file): string
    {
        return $this->storeImage($record, $file, 'article/image', $this->width(), $this->height(), 'title');
    }

    private function visible(string $field): bool
    {
        return config()->boolean("filament-articles.{$field}.visible", false);
    }

    private function width(): int
    {
        return config()->integer('filament-articles.image.width', 1920);
    }

    private function height(): int
    {
        return config()->integer('filament-articles.image.height', 1080);
    }
}
