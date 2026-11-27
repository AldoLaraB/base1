@php
    $siteName = config('seo.site_name', config('app.name', 'Laravel'));
    $siteDescription = config('seo.description', '');
    $logo = config('seo.logo', 'favicon.ico');
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset($logo);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $siteName)</title>

    <meta name="description" content="@yield('meta_description', $siteDescription)">
    <meta name="robots" content="@yield('meta_robots', 'index,follow')">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('og_title', $siteName)">
    <meta property="og:description" content="@yield('og_description', $siteDescription)">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('og_url', $canonical)">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="@yield('og_image_alt', $siteName)">
    <meta property="og:locale" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $siteName)">
    <meta name="twitter:description" content="@yield('og_description', $siteDescription)">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @stack('meta')

    @php
        $organization = [
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => $siteName,
            'url' => url('/'),
            'logo' => asset($logo),
        ];

        if (! empty(config('seo.same_as'))) {
            $organization['sameAs'] = config('seo.same_as');
        }

        $website = [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => $siteName,
            'url' => url('/'),
            'description' => $siteDescription,
            'inLanguage' => 'en',
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    @endphp

    <x-json-ld :data="[
        '@context' => 'https://schema.org',
        '@graph' => [$website, $organization],
    ]" />

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-gray-900">
                {{ $siteName }}
            </a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('blog.index') }}" class="text-gray-600 hover:text-gray-900">Blog</a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.blog.index') }}" class="text-gray-600 hover:text-gray-900">Admin</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-gray-900 px-3 py-2 text-white hover:bg-gray-700">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="mx-auto mt-4 max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-col gap-2 px-4 py-8 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <a href="{{ route('blog.index') }}" class="hover:text-gray-900">Blog</a>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
