@extends('layouts.public')

@section('title', 'Unsubscribed')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <div class="rounded-xl border border-gray-200 bg-white p-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900">You have been unsubscribed</h1>
        <p class="mt-2 text-gray-600">
            {{ $subscriber->email }} will no longer receive blog newsletter emails.
        </p>

        <a href="{{ route('blog.index') }}" class="mt-6 inline-block rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
            Back to the blog
        </a>
    </div>
@endsection
