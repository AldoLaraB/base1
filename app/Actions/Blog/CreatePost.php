<?php

namespace App\Actions\Blog;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use App\Services\Blog\VideoEmbedNormalizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CreatePost
{
    public function __construct(
        private readonly VideoEmbedNormalizer $videoEmbedNormalizer,
        private readonly SyncPostTags $syncPostTags,
        private readonly PublishPost $publishPost,
    ) {}

    public function execute(array $data, User $author): Post
    {
        $status = $this->status($data['status'] ?? PostStatus::Draft);
        $publishedAt = $data['published_at'] ?? null;

        if ($status === PostStatus::Published && ! $publishedAt) {
            $publishedAt = now();
        }

        $post = Post::create([
            'user_id' => $author->id,
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'content' => $this->videoEmbedNormalizer->normalize((string) $data['content']),
            'status' => $status,
            'published_at' => $status === PostStatus::Published ? $publishedAt : null,
        ]);

        if (($data['cover_image'] ?? null) instanceof UploadedFile) {
            $post->addMedia($data['cover_image'], 'cover', true);
        }

        $this->syncPostTags->execute($post, $data['tags'] ?? null);
        $this->publishPost->execute($post);

        return $post->load(['user', 'tags']);
    }

    private function status(PostStatus|string $status): PostStatus
    {
        return $status instanceof PostStatus ? $status : PostStatus::from($status);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 240, '');
        $slug = $base;
        $counter = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
