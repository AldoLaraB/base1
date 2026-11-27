<?php

namespace App\Actions\Blog;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\Blog\VideoEmbedNormalizer;
use Illuminate\Http\UploadedFile;

class UpdatePost
{
    public function __construct(
        private readonly VideoEmbedNormalizer $videoEmbedNormalizer,
        private readonly SyncPostTags $syncPostTags,
        private readonly PublishPost $publishPost,
    ) {}

    public function execute(Post $post, array $data): Post
    {
        $status = $this->status($data['status'] ?? $post->status);
        $publishedAt = $data['published_at'] ?? $post->published_at;

        if ($status === PostStatus::Published && ! $publishedAt) {
            $publishedAt = now();
        }

        if ($status === PostStatus::Draft) {
            $publishedAt = null;
        }

        $post->fill([
            'title' => $data['title'],
            'content' => $this->videoEmbedNormalizer->normalize((string) $data['content']),
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        if (($data['cover_image'] ?? null) instanceof UploadedFile) {
            $oldCover = $post->primaryMedia('cover');

            if ($oldCover) {
                $post->deleteMedia($oldCover);
            }

            $post->addMedia($data['cover_image'], 'cover', true);
        }

        $post->save();

        $this->syncPostTags->execute($post, $data['tags'] ?? null);
        $this->publishPost->execute($post);

        return $post->load(['user', 'tags']);
    }

    private function status(PostStatus|string $status): PostStatus
    {
        return $status instanceof PostStatus ? $status : PostStatus::from($status);
    }
}
