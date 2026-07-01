<x-guest-layout>
    <div class="mx-auto max-w-7xl space-y-12">
        <section class="editorial-hero">
            <div class="absolute inset-0 opacity-15">
                <div class="absolute left-[-4rem] top-20 h-64 w-64 rounded-full bg-[#724B39]/20 blur-3xl"></div>
                <div class="absolute right-[-3rem] bottom-16 h-56 w-56 rounded-full bg-[#CF9D7B]/10 blur-3xl"></div>
            </div>
            <div class="relative grid gap-10 lg:grid-cols-[1.4fr_0.9fr] lg:items-start">
                <div class="space-y-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Edit issue</p>
                    <h1 class="text-5xl font-semibold tracking-tight text-[#F8EFE6]">Sharpen this post into a magazine-ready feature.</h1>
                    <p class="max-w-3xl text-lg leading-8 text-[#D8B48D]">This edit page now feels more like a mid-production desk with editorial notes, image focus, and content polish.</p>
                </div>
                <div class="story-shell">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Editing brief</p>
                    <h2 class="mt-4 text-2xl font-semibold text-[#F8EFE6]">What to refine</h2>
                    <p class="mt-4 text-[#D8B48D] leading-7">Swap the image if it no longer fits, shorten the headline, and keep the content crisp and atmospheric.</p>
                    <ul class="mt-6 space-y-3 text-sm leading-7 text-[#D8B48D]">
                        <li>• Make the title sound like a cover line.</li>
                        <li>• Keep the opening lines punchy.</li>
                        <li>• Let the image act as the mood anchor.</li>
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
            <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data" class="form-shell" x-data="{ previewUrl: '' }">
                @csrf
                @method('PUT')
                <div class="space-y-8">
                    <div class="space-y-3 rounded-[2rem] border border-[#3A3534] bg-[#0C1519]/90 p-6">
                        <label class="blog-label">Current image</label>
                        <div class="overflow-hidden rounded-[1.75rem] border border-[#3A3534] bg-[#0C1519]">
                            <img src="{{ asset('images/'.$blog->image) }}" alt="{{ $blog->title }}" class="h-64 w-full object-cover" />
                        </div>
                    </div>
                    <div class="space-y-3 rounded-[2rem] border border-[#3A3534] bg-[#0C1519]/90 p-6">
                        <label for="image" class="blog-label">Replace image</label>
                        <div class="flex flex-wrap items-center gap-4">
                            <label for="image" class="inline-flex items-center rounded-full bg-[#724B39] px-5 py-3 text-sm font-semibold text-[#F8EFE6] hover:bg-[#CF9D7B] cursor-pointer">Choose new image</label>
                            <span class="text-sm text-[#D8B48D]">Leave blank to keep the current hero.</span>
                        </div>
                        <input type="file" name="image" id="image" class="sr-only" x-on:change="const file = $event.target.files[0]; previewUrl = file ? URL.createObjectURL(file) : '';" />
                        <div x-show="previewUrl" x-transition class="mt-4 overflow-hidden rounded-[2rem] border border-[#3A3534] bg-[#131d22] p-4">
                            <img x-bind:src="previewUrl" alt="Selected preview" class="h-40 w-full rounded-[1.5rem] object-cover" />
                        </div>
                        @error('image')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-3">
                        <label for="title" class="blog-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" class="blog-input" />
                        @error('title')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-3">
                        <label for="content" class="blog-label">Content</label>
                        <textarea name="content" id="content" rows="12" class="blog-input">{{ old('content', $blog->content) }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-[#CF9D7B]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap gap-3">
                            <x-primary-button>Save updates</x-primary-button>
                            <a href="{{ route('blogs.index') }}" class="secondary-button">Cancel</a>
                        </div>
                        <a href="{{ route('blogs.index') }}" class="text-sm font-semibold text-[#D8B48D] hover:text-[#F8EFE6]">Back to posts</a>
                    </div>
                </div>
            </form>

            <aside class="story-shell">
                <div class="space-y-4">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Writer notes</p>
                    <h2 class="text-2xl font-semibold text-[#F8EFE6]">Keep the story sharp.</h2>
                    <p class="text-[#D8B48D] leading-7">This page is intended to feel like a creative desk rather than a standard form, with a focus on imagery and tone.</p>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Refinement guide</p>
                    <ul class="mt-4 space-y-3 text-sm leading-7">
                        <li>• Check the headline for rhythm.</li>
                        <li>• Confirm the image fits the mood.</li>
                        <li>• Keep paragraphs lean.</li>
                    </ul>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Delete note</p>
                    <p class="mt-3 text-sm leading-7">If you want to remove the post, use the detail page delete action for a safer workflow.</p>
                </div>
            </aside>
        </section>
    </div>
</x-guest-layout>
