<x-guest-layout>
    <div class="space-y-12">
        <section class="editorial-hero">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute left-[-5rem] top-28 h-72 w-72 rounded-full bg-[#724B39]/20 blur-3xl"></div>
                <div class="absolute right-[-4rem] bottom-20 h-72 w-72 rounded-full bg-[#CF9D7B]/15 blur-3xl"></div>
            </div>
            <div class="relative grid gap-10 lg:grid-cols-[1.6fr_0.9fr] lg:items-start">
                <div class="space-y-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Issue 01</p>
                    <h1 class="text-6xl font-semibold tracking-tight text-[#F8EFE6]">A magazine-grade publishing experience for your blog.</h1>
                    <p class="max-w-3xl text-xl leading-9 text-[#D8B48D]">This dashboard is no longer a basic admin page. It’s a curated editorial center with feature stories, mood notes, and headline-first presentation.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('blogs.create') }}" class="primary-button">Publish new issue</a>
                        <span class="issue-badge">Editorial mode</span>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="story-shell">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Editor's note</p>
                        <h2 class="mt-4 text-3xl font-semibold text-[#F8EFE6]">Design with imagery first.</h2>
                        <p class="mt-4 text-[#D8B48D] leading-7">Every story should feel like a cover line. The layout here is intentionally broad, layered, and atmospheric.</p>
                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="editorial-note">Hero image</div>
                            <div class="editorial-note">Headline tone</div>
                        </div>
                    </div>
                    <div class="story-shell">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Edition brief</p>
                        <p class="mt-4 text-[#D8B48D] leading-7">This page uses a magazine cover aesthetic with a large hero, a strong editorial top section, and story cards that feel like feature spreads.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-10 lg:grid-cols-[1.5fr_0.95fr]">
            <div class="space-y-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Story library</p>
                        <h2 class="text-4xl font-semibold text-[#F8EFE6]">Featured posts</h2>
                    </div>
                    <span class="issue-badge">{{ $blogs->count() }} stories</span>
                </div>

                @if ($blogs->count())
                    <div class="grid gap-6 sm:grid-cols-2">
                        @foreach($blogs as $blog)
                            <article class="feature-card">
                                <div class="relative aspect-[16/9] overflow-hidden">
                                    <img src="{{ asset('images/'.$blog->image) }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0C1519]/95 to-transparent p-6">
                                        <span class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Post #{{ $blog->id }}</span>
                                        <h3 class="mt-3 text-3xl font-semibold text-[#F8EFE6]">{{ $blog->title }}</h3>
                                    </div>
                                </div>
                                <div class="p-7">
                                    <p class="text-[#D8B48D] leading-7">{{ Str::limit($blog->content, 120) }}</p>
                                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex flex-wrap gap-3">
                                            <a href="{{ route('blogs.show', $blog->id) }}" class="secondary-button text-sm">Read</a>
                                            <a href="{{ route('blogs.edit', $blog->id) }}" class="primary-button text-sm">Edit</a>
                                        </div>
                                        <span class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">{{ $blog->created_at?->format('M j, Y') }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="story-shell text-center">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Empty issue</p>
                        <p class="mt-6 text-3xl font-semibold text-[#F8EFE6]">No stories published yet.</p>
                        <p class="mt-4 max-w-2xl mx-auto text-lg leading-8 text-[#D8B48D]">Publish your first story to transform this page into a rich editorial showcase.</p>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 story-shell">
                <div class="space-y-4">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Featured column</p>
                    <h3 class="text-3xl font-semibold text-[#F8EFE6]">From the editor</h3>
                    <p class="text-[#D8B48D] leading-7">A magazine experience should feel sculpted. Your blog dashboard now focuses on hero imagery, spacing, and headline hierarchy.</p>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Creative guide</p>
                    <ul class="mt-4 space-y-3 text-sm leading-7">
                        <li>• Strong visual anchor.</li>
                        <li>• Big, expressive headings.</li>
                        <li>• Clean, generous whitespace.</li>
                    </ul>
                </div>
                <div class="editorial-note">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#CF9D7B]">Finish line</p>
                    <p class="mt-4 text-sm leading-7">The refreshed page now looks and feels less like a CRUD admin and more like an editorial publication hub.</p>
                </div>
            </aside>
        </section>
    </div>
</x-guest-layout>
