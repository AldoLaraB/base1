<?php

use App\Http\Controllers\Admin\Blog\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\Blog\NewsletterSubscriberController;
use App\Http\Controllers\Admin\Blog\PostController as AdminPostController;
use App\Http\Controllers\Blog\CommentController;
use App\Http\Controllers\Blog\NewsletterController;
use App\Http\Controllers\Blog\PublicPostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public blog
|--------------------------------------------------------------------------
*/

Route::get('/blog', [PublicPostController::class, 'index'])->name('blog.index');
Route::get('/blog/tag/{tag}', [PublicPostController::class, 'byTag'])->name('blog.tag');
Route::get('/blog/{post}', [PublicPostController::class, 'show'])->name('blog.show');

Route::middleware('auth')->group(function (): void {
    Route::post('/blog/{post}/comments', [CommentController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('blog.comments.store');

    Route::delete('/blog/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('blog.comments.destroy');
});

/*
|--------------------------------------------------------------------------
| Newsletter
|--------------------------------------------------------------------------
*/

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');

Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');

/*
|--------------------------------------------------------------------------
| Admin blog
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin/blog')
    ->name('admin.blog.')
    ->group(function (): void {
        Route::get('/', [AdminPostController::class, 'index'])->name('index');
        Route::get('/create', [AdminPostController::class, 'create'])->name('create');
        Route::post('/', [AdminPostController::class, 'store'])->name('store');
        Route::get('/{post}/edit', [AdminPostController::class, 'edit'])->name('edit');
        Route::put('/{post}', [AdminPostController::class, 'update'])->name('update');
        Route::delete('/{post}', [AdminPostController::class, 'destroy'])->name('destroy');

        Route::get('/{post}/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::patch('/comments/{comment}/toggle', [AdminCommentController::class, 'toggle'])->name('comments.toggle');
        Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

        Route::get('/newsletter/subscribers', [NewsletterSubscriberController::class, 'index'])->name('newsletter.index');
        Route::delete('/newsletter/subscribers/{subscriber}', [NewsletterSubscriberController::class, 'destroy'])->name('newsletter.destroy');
    });
