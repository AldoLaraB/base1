<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('an avatar can be uploaded and stored as primary media', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('profile.avatar.update'), [
        'avatar' => UploadedFile::fake()->image('avatar.jpg', 600, 600),
    ]);

    $response->assertRedirect();

    $media = $user->fresh()->primaryMedia('avatar');

    expect($media)->not->toBeNull();
    expect($media->collection)->toBe('avatar');
    expect($media->is_primary)->toBeTrue();
    expect($media->mime_type)->toBe('image/jpeg');

    Storage::disk('public')->assertExists($media->path);
    $this->assertDatabaseHas('media', [
        'id' => $media->id,
        'model_id' => $user->id,
        'model_type' => User::class,
        'collection' => 'avatar',
    ]);
});

test('replacing an avatar removes the previous file and database record', function () {
    $user = User::factory()->create();

    $user->addMedia(UploadedFile::fake()->image('old.jpg', 600, 600), 'avatar', true);
    $oldMedia = $user->primaryMedia('avatar');
    $oldPath = $oldMedia->path;

    $response = $this->actingAs($user)->put(route('profile.avatar.update'), [
        'avatar' => UploadedFile::fake()->image('new.jpg', 600, 600),
    ]);

    $response->assertRedirect();

    $newMedia = $user->fresh()->primaryMedia('avatar');

    expect($newMedia->id)->not->toBe($oldMedia->id);
    expect($user->fresh()->media()->where('collection', 'avatar')->count())->toBe(1);

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($newMedia->path);
    $this->assertDatabaseMissing('media', ['id' => $oldMedia->id]);
});

test('an avatar can be deleted', function () {
    $user = User::factory()->create();

    $user->addMedia(UploadedFile::fake()->image('avatar.jpg', 600, 600), 'avatar', true);
    $media = $user->primaryMedia('avatar');
    $path = $media->path;

    $response = $this->actingAs($user)->delete(route('profile.avatar.destroy'));

    $response->assertRedirect();

    Storage::disk('public')->assertMissing($path);
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
    expect($user->fresh()->primaryMedia('avatar'))->toBeNull();
});

test('media can be attached to a content collection', function () {
    $user = User::factory()->create();

    $media = $user->addMedia(
        UploadedFile::fake()->image('article.jpg', 1600, 900),
        'content',
        true
    );

    expect($media->collection)->toBe('content');
    expect($media->is_primary)->toBeTrue();

    Storage::disk('public')->assertExists($media->path);
});
