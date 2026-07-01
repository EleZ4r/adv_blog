<x-guest-layout>
    <div class="mx-auto max-w-7xl space-y-12">
        <section class="editorial-hero">
            <div class="absolute inset-0 opacity-15">
                <div class="absolute left-[-5rem] top-20 h-64 w-64 rounded-full bg-[#724B39]/20 blur-3xl"></div>
                <div class="absolute right-[-3rem] bottom-16 h-56 w-56 rounded-full bg-[#CF9D7B]/10 blur-3xl"></div>
            </div>
            <div class="relative grid gap-10 lg:grid-cols-[1.4fr_0.9fr] lg:items-start">
                <div class="space-y-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">New issue</p>
                    <h1 class="text-5xl font-semibold tracking-tight text-[#F8EFE6]">Draft your next feature with editorial precision.</h1>
                    <p class="max-w-3xl text-lg leading-8 text-[#D8B48D]">This writing page is styled like a publication desk, with mood notes, image focus, and a refined content shell.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="issue-badge">Write mode</span>
                        <a href="{{ route('blogs.index') }}" class="secondary-button">Back to library</a>
                    </div>
                </div>
                <div class="story-shell">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Editorial brief</p>
                    <h2 class="mt-4 text-2xl font-semibold text-[#F8EFE6]">What this page does</h2>
                    <p class="mt-4 text-[#D8B48D] leading-7">The layout is intentionally spacious and cinematic, steering the form away from a typical admin panel and toward a creative writing environment.</p>
                    <ul class="mt-6 space-y-3 text-sm leading-7 text-[#D8B48D]">
                        <li>• Large image hero feels editorial.</li>
                        <li>• Broad spacing creates breathing room.</li>
                        <li>• Sidebar notes act like writer cues.</li>
                    </ul>
                </div>
            </div>
        </section>

        @if ($errors->any())
            <div class="story-shell text-[#CF9D7B]">
                <ul class="list-disc space-y-2 pl-5 text-sm text-[#D8B48D]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-10 lg:grid-cols-[1.5fr_0.95fr]">
            <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="form-shell" x-data="{ saving: false, previewUrl: '' }" x-on:submit="saving = true">
                @csrf
                <div class="space-y-8">
                    <div class="space-y-3">
                        <label class="blog-label">Featured image</label>
                        <div class="flex flex-wrap items-center gap-4">
                            <label for="image" class="inline-flex items-center rounded-full bg-[#724B39] px-5 py-3 text-sm font-semibold text-[#F8EFE6] hover:bg-[#CF9D7B] cursor-pointer">Choose image</label>
                            <span class="text-sm text-[#D8B48D]">This is your cover shot — choose an evocative visual.</span>
                        </div>
                        <input type="file" name="image" id="image" class="sr-only" x-on:change="const file = $event.target.files[0]; previewUrl = file ? URL.createObjectURL(file) : '';" />
                        <div x-show="previewUrl" x-transition class="mt-4 overflow-hidden rounded-[2rem] border border-[#3A3534] bg-[#131d22] p-4">
                            <img x-bind:src="previewUrl" alt="Selected preview" class="h-64 w-full rounded-[1.5rem] object-cover" />
                        </div>
                        @error('image')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-3">
                        <label for="title" class="blog-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" class="blog-input" />
                        @error('title')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-3">
                        <label for="content" class="blog-label">Content</label>
                        <textarea name="content" id="content" rows="12" class="blog-input">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <x-primary-button x-bind:disabled="saving" x-bind:class="{ 'opacity-50 cursor-not-allowed': saving }" x-text="saving ? 'Publishing...' : 'Publish post'">Publish post</x-primary-button>
                        <a href="{{ route('blogs.index') }}" class="secondary-button">Cancel</a>
                    </div>
                </div>
            </form>

            <aside class="story-shell">
                <div class="space-y-4">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Writer cues</p>
                    <h2 class="text-2xl font-semibold text-[#F8EFE6]">Build a strong opener.</h2>
                    <p class="text-[#D8B48D] leading-7">Treat the title and image like a magazine cover — choose both to set a mood before you write the body text.</p>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Top tips</p>
                    <ul class="mt-4 space-y-3 text-sm leading-7">
                        <li>• Start with a vivid scene.</li>
                        <li>• Keep your paragraphs short.</li>
                        <li>• Use sensory details sparingly.</li>
                    </ul>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Note</p>
                    <p class="mt-3 text-sm leading-7">This form is designed to feel less like a CRUD entry and more like an editorial composition space.</p>
                </div>
            </aside>
        </section>
    </div>
</x-guest-layout>
