# Base1 — Laravel 13 Starter Kit

A reusable Laravel starter kit for future projects: authentication, roles and permissions, API tokens, polymorphic media, avatars, profile management and a Pest test suite.

This repository is a **base**, not a finished product. Product-specific domain code should live in the projects that extend it.

---

## Stack

| Component | Version |
|---|---|
| Laravel | 13.x |
| PHP | 8.3–8.5 (recommended 8.4) |
| Authentication | Laravel Breeze 2.4 |
| API | Laravel Sanctum 4.5 |
| Roles & permissions | `spatie/laravel-permission` 8.x |
| Images | `intervention/image` 3.x |
| Blog editor | Quill 2 |
| HTML sanitization | `mews/purifier` 3.4 |
| Frontend | Blade + Alpine.js + Tailwind CSS 3 + Vite 7 |
| Tests | Pest 4 |
| Code style | Laravel Pint |

> **Laravel 13 requires PHP 8.3 or higher.** The `composer.json` constraint is `^8.3`.

---

## What is included

- Session authentication (Breeze): login, registration, password reset, email verification, password confirmation.
- Profile management: update name/email, change password, delete account.
- Roles and permissions with Spatie:
  - `admin`, `editor`, `user` roles;
  - base permissions for users, profiles and media.
- API authentication with Sanctum:
  - `POST /api/login`
  - `POST /api/register`
  - `GET /api/user`
  - `GET /api/me`
  - `POST /api/logout`
- Polymorphic media library:
  - `Media` model + `HasMedia` trait;
  - collections: `avatar`, `content`, `post`, `gallery`, `default`;
  - primary media per collection;
  - automatic image optimisation with Intervention Image;
  - automatic cleanup of files and empty directories.
- Avatar management:
  - upload/replace/delete;
  - one primary avatar per user.
- Blog module:
  - admin-only post management;
  - drafts and scheduled publication;
  - tags and tag pages;
  - cover images stored through the media library;
  - Quill WYSIWYG editor;
  - HTML sanitization with HTMLPurifier;
  - comments for authenticated users with admin moderation;
  - newsletter subscribers with opt-in, unsubscribe and queued emails;
  - SEO metadata, JSON-LD and blog sitemap.
- Pest tests for auth, profile, API, roles, seeder, media, avatar and blog.
- Laravel 13 security defaults:
  - session serialization set to `json`;
  - cache `serializable_classes` set to `false`.

## What is not included yet

These are extension points for the projects built on this base:

- a general-purpose admin panel (the blog admin is included; other domain admin UIs are not);
- blog translations (the blog is intentionally English-only);
- blog categories (tags are included);
- settings management;
- payment/billing modules.

The blog module is intentionally generic and product-agnostic. Domain-specific publishing workflows should be added by the consuming project.

---

## Requirements

- PHP 8.3+
- Composer 2
- Node.js 20.19+ (or 22.12+) and npm
- MySQL 8+ (or SQLite for local development)
- PHP extensions required by Laravel (ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, pdo, session, tokenizer, xml)
- GD or Imagick for image processing

---

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve
```

### Seed the base data

```bash
php artisan db:seed
```

This creates:

- roles and permissions (`admin`, `editor`, `user`);
- a development admin user:
  - email: `admin@example.com`
  - password: `password123` (override with `ADMIN_PASSWORD` in `.env`)

**Change the admin password before using this in any shared environment.**

---

## Media and avatars

The `HasMedia` trait is available on `User` and can be added to any Eloquent model:

```php
use App\Traits\HasMedia;

class Post extends Model
{
    use HasMedia;
}
```

### Upload media

```php
$user->addMedia($request->file('avatar'), 'avatar', true);
$user->addMedia($request->file('cover'), 'content', true);
$user->addMedia($request->file('photo'), 'gallery');
```

The trait:

- validates MIME type and extension;
- stores files on the `public` disk;
- optimises images according to the collection;
- saves metadata in the `media` table;
- can mark a media item as primary for its collection.

### Read media

```php
$avatar = $user->primaryMedia('avatar');
$gallery = $user->getMediaByCollection('gallery');

$avatar?->getUrl();
$avatar?->getUrl('thumb'); // uses thumb_<filename> if it exists
```

### Delete media

```php
$user->deleteMedia($avatar);
```

Deleting a media item removes the physical file, the database record and any empty directories.

### Storage notes

- Files are stored in `storage/app/public`.
- Run `php artisan storage:link` to expose them under `/storage`.
- The `public` disk is configured in `config/filesystems.php`.

### Image library note

This base uses **Intervention Image 3 directly** through `Intervention\Image\ImageManager`.

Laravel 13 ships its own image API (`Illuminate\Image`) which requires Intervention Image 4.2+. The two integrations can conflict on the shared `image` container binding, so this base intentionally does not use `intervention/image-laravel` or Laravel's `image` binding for the media pipeline. If you migrate to Laravel's image API:

1. upgrade `intervention/image` to `^4.2`;
2. adapt `HasMedia` to the new API;
3. remove the direct `ImageManager` usage.

---

## Blog

The blog is English-only and admin-managed.

### Permissions

- Only users with the Spatie `admin` role can access `/admin/blog`.
- Any authenticated user can comment on published posts.
- Guests can read published posts and comments.
- Comment authors and admins can delete comments.
- Admins can hide or approve comments.

### Routes

Public:

```text
GET  /blog
GET  /blog/{slug}
GET  /blog/tag/{tag}
POST /blog/{slug}/comments
DELETE /blog/comments/{comment}
POST /newsletter/subscribe
GET  /newsletter/unsubscribe/{token}
```

Admin:

```text
GET    /admin/blog
GET    /admin/blog/create
POST   /admin/blog
GET    /admin/blog/{post}/edit
PUT    /admin/blog/{post}
DELETE /admin/blog/{post}
GET    /admin/blog/{post}/comments
PATCH  /admin/blog/comments/{comment}/toggle
DELETE /admin/blog/comments/{comment}
GET    /admin/blog/newsletter/subscribers
DELETE /admin/blog/newsletter/subscribers/{subscriber}
```

### Editor and content

- Posts use the Quill editor (`resources/js/post-editor.js`).
- The content is sanitized server-side by the `post` HTMLPurifier profile.
- YouTube iframes are normalized to embed URLs; foreign iframes are removed.
- Cover images use the media library (`cover` collection) and are stored as WebP.
- Slugs are generated on creation and remain stable when the title changes.

### Newsletter

- Subscription is opt-in from the public blog pages.
- Subscribers receive queued emails when a post becomes public.
- Every email contains an unsubscribe link.
- `notified_at` prevents duplicate sends.
- Scheduled posts are notified by the `blog:notify-scheduled` command.

### Commands and scheduler

```bash
php artisan blog:sitemap
php artisan blog:notify-scheduled
```

`routes/console.php` schedules:

- `blog:sitemap` daily;
- `blog:notify-scheduled` every five minutes.

Run a queue worker in production so newsletter emails and the notification job are processed.

## Roles and permissions

```php
$user->assignRole('admin');
$user->hasRole('admin');
$user->isAdmin();
$user->givePermissionTo('media.upload');
$user->can('media.delete');
```

The base ships with:

| Role | Permissions |
|---|---|
| `admin` | all base permissions |
| `editor` | profile + media view/upload |
| `user` | profile view/edit |

---

## API

Obtain a token:

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password123"
}
```

Use the token:

```http
GET /api/me
Authorization: Bearer <token>
```

The API returns the user through `App\Http\Resources\UserResource`, including roles, permissions and avatar metadata when loaded.

---

## Testing

The view tests need the Vite manifest, so build the assets first:

```bash
npm run build
php artisan test
```

Current suite covers:

- authentication (login, logout, password reset/update, email verification);
- profile management;
- API login, profile and registration;
- roles and admin seeder;
- avatar upload, replacement and deletion;
- media collections;
- blog public pages, tags, drafts and scheduling;
- blog admin authorization and CRUD;
- comments and moderation;
- newsletter subscription, unsubscribe, notifications and scheduled posts;
- blog SEO, JSON-LD and sitemap;
- video embed normalization;
- application smoke test.

Code style:

```bash
vendor/bin/pint --test
```

> The existing base contains some pre-existing style issues outside the recently touched files. Run Pint on the files you change, or format the whole base in a dedicated commit.

---

## Upgrade notes (Laravel 12 → 13)

This base was upgraded to Laravel 13 with the following changes:

- `laravel/framework` `^13.0`;
- `laravel/tinker` `^3.0`;
- `laravel/sanctum` `^4.5`;
- `spatie/laravel-permission` `^8.5`;
- `laravel/breeze` `^2.4`;
- `laravel/pail` `^1.3`;
- `laravel/pint` `^1.32`;
- `laravel/sail` `^1.71`;
- `pestphp/pest` `^4.7` and `pestphp/pest-plugin-laravel` `^4.1`;
- PHP minimum `^8.3`;
- removed `intervention/image-laravel`; added `intervention/image` directly;
- added `HasFactory` and `Notifiable` to the `User` model (missing in the previous base);
- media storage now uses the configured `public` disk instead of a hardcoded `storage_path`;
- admin seeder now assigns the `admin` role and runs after the role/permission seeder;
- session serialization set to `json`;
- cache `serializable_classes` set to `false`;
- added `mews/purifier`, Quill, Tailwind Typography and the blog module;
- added blog migrations, routes, commands and scheduler entries.

After pulling the upgrade:

```bash
composer install
npm install
npm run build
php artisan migrate
php artisan db:seed
```

---

## Project conventions

- Keep generic capabilities in this base.
- Keep product/domain code in the consuming project.
- Do not modify vendor code.
- Add a test for every new base capability.
- Run `php artisan test` and `vendor/bin/pint` before committing.
- Do not commit `.env`, secrets or generated storage files.

---

## License

MIT.
