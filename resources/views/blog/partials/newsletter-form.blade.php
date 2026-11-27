@if(config('blog.newsletter.enabled', true))
    <section class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="max-w-xl">
            <h2 class="text-lg font-bold text-gray-900">Get new posts by email</h2>
            <p class="mt-1 text-sm text-gray-600">
                Subscribe to the blog newsletter. No spam, unsubscribe at any time.
            </p>

            @if(session('newsletter_status'))
                <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('newsletter_status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="flex-1">
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input
                        type="email"
                        id="newsletter-email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                    Subscribe
                </button>
            </form>
        </div>
    </section>
@endif
