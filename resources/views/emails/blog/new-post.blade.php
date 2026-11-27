<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New post: {{ $post->title }}</title>
</head>
<body style="margin:0;padding:24px;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <div style="padding:24px;">
            <p style="margin:0 0 8px;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#6b7280;">
                {{ config('seo.site_name') }}
            </p>

            <h1 style="margin:0 0 16px;font-size:24px;line-height:1.3;">
                {{ $post->title }}
            </h1>

            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#374151;">
                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 300) }}
            </p>

            <p style="margin:0 0 24px;">
                <a href="{{ $url }}"
                   style="display:inline-block;background:#111827;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:bold;">
                    Read the post
                </a>
            </p>

            <p style="margin:0;font-size:12px;line-height:1.6;color:#6b7280;">
                You are receiving this email because you subscribed to the blog newsletter.
                <a href="{{ $unsubscribeUrl }}" style="color:#374151;">Unsubscribe</a>.
            </p>
        </div>
    </div>
</body>
</html>
