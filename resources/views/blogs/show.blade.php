<x-guest-layout>
    <div class="space-y-12">
        <section class="editorial-hero">
            <div class="absolute inset-0 opacity-15">
                <div class="absolute left-[-3rem] top-24 h-60 w-60 rounded-full bg-[#724B39]/20 blur-3xl"></div>
                <div class="absolute right-[-4rem] bottom-24 h-64 w-64 rounded-full bg-[#CF9D7B]/10 blur-3xl"></div>
            </div>
            <div class="relative grid gap-10 lg:grid-cols-[1.5fr_0.95fr] lg:items-start">
                <div class="space-y-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Feature spread</p>
                    <h1 class="text-5xl font-semibold tracking-tight text-[#F8EFE6]">{{ $blog->title }}</h1>
                    <p class="max-w-3xl text-lg leading-8 text-[#D8B48D]">Published {{ $blog->created_at?->format('F j, Y') }} — this story is presented like a magazine spread with strong imagery and a focused editorial frame.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="issue-badge">Issue detail</span>
                        <a href="{{ route('blogs.index') }}" class="secondary-button">Back to library</a>
                    </div>
                </div>
                <aside class="story-shell text-[#D8B48D]">
                    <div class="space-y-4">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Controls</p>
                        <h2 class="text-2xl font-semibold text-[#F8EFE6]">Edit, delete, or return</h2>
                    </div>
                    <div class="grid gap-3">
                        <a href="{{ route('blogs.edit', $blog->id) }}" class="primary-button w-full">Edit</a>
                        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-button w-full">Delete</button>
                        </form>
                        <a href="{{ route('blogs.index') }}" class="secondary-button w-full">Back to dashboard</a>
                    </div>
                    <div class="editorial-note mt-6">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Story details</p>
                        <div class="mt-4 space-y-3 text-sm leading-7">
                            <p><span class="font-semibold text-[#F8EFE6]">ID:</span> {{ $blog->id }}</p>
                            <p><span class="font-semibold text-[#F8EFE6]">Image:</span> {{ $blog->image }}</p>
                            <p><span class="font-semibold text-[#F8EFE6]">Character count:</span> {{ Str::length($blog->content) }}</p>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="grid gap-10 lg:grid-cols-[1.6fr_0.95fr]">
            <article class="feature-card">
                <img src="{{ asset('images/'.$blog->image) }}" alt="{{ $blog->title }}" class="h-[36rem] w-full object-cover" />
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0C1519]/95 to-transparent p-8">
                    <span class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Cover</span>
                    <h2 class="mt-3 text-3xl font-semibold text-white">{{ $blog->title }}</h2>
                </div>
            </article>
            <div class="story-shell">
                <h2 class="text-3xl font-semibold text-[#F8EFE6]">Story</h2>
                <p class="mt-6 text-[#D8B48D] leading-8 whitespace-pre-line">{{ $blog->content }}</p>
            </div>
        </section>
    </div>
</x-guest-layout>
