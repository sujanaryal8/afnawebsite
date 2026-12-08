<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} | AFNA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { afna: {
                primary: 'rgb(var(--c-primary) / <alpha-value>)', dark: 'rgb(var(--c-dark) / <alpha-value>)',
                light: 'rgb(var(--c-light) / <alpha-value>)', accent: 'rgb(var(--c-accent) / <alpha-value>)',
                crimson: 'rgb(var(--c-crimson) / <alpha-value>)' } },
            fontFamily: { sans: ['var(--font-body)', 'sans-serif'], serif: ['var(--font-serif)', 'serif'] }
        } } }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $theme['fontBody'] ?? 'Plus Jakarta Sans') }}:wght@400;500;600;700;800&family={{ str_replace(' ', '+', $theme['fontHead'] ?? 'Plus Jakarta Sans') }}:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $toRgb = static fn (string $hex): string => implode(' ', array_map('hexdec', str_split(ltrim($hex, '#'), 2)));
    @endphp
    <style>
        :root {
            --c-primary: {{ $toRgb($theme['primary'] ?? '#0B3B8C') }};
            --c-dark: {{ $toRgb($theme['dark'] ?? '#061E4A') }};
            --c-light: {{ $toRgb($theme['light'] ?? '#EBF3FF') }};
            --c-accent: {{ $toRgb($theme['accent'] ?? '#1D63DC') }};
            --c-crimson: {{ $toRgb($theme['crimson'] ?? '#DC143C') }};
            --primary: {{ $theme['primary'] ?? '#0B3B8C' }};
            --dark: {{ $theme['dark'] ?? '#061E4A' }};
            --light: {{ $theme['light'] ?? '#EBF3FF' }};
            --page-bg: {{ $theme['pageBg'] ?? '#F8FAFC' }};
            --section-bg: {{ $theme['secA'] ?? '#FFFFFF' }};
            --font-body: "{{ $theme['fontBody'] ?? 'Plus Jakarta Sans' }}", sans-serif;
            --font-heading: "{{ $theme['fontHead'] ?? 'Plus Jakarta Sans' }}", sans-serif;
            --font-serif: Merriweather, serif;
        }
        body { background: var(--page-bg); font-family: var(--font-body); }
        h1, h2, h3 { font-family: var(--font-heading); }
        .nav-link.active { color: rgb(var(--c-primary)); border-bottom: 2px solid rgb(var(--c-primary)); font-weight: 700; }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    @include('site-header', ['pageType' => $pageType, 'texts' => $texts, 'branding' => $branding])

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
            <span class="inline-block rounded-full px-3 py-1 text-xs font-bold uppercase tracking-widest" style="color:var(--primary);background:var(--light)">
                @if($type === 'profiles') Diplomatic Directory
                @elseif($type === 'news') Diplomatic Updates
                @else Visual Archives
                @endif
            </span>
            <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold" style="color:var(--dark)">{{ $pageTitle }}</h1>
            <p class="mt-3 text-slate-600">{{ $description }}</p>
        </div>

        @if($type === 'profiles')
            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($items as $item)
                    <article class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm" style="background:var(--section-bg)">
                        @if($item->photo)
                            <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full h-56 object-cover" loading="lazy">
                        @endif
                        <div class="p-6">
                            @if($item->host_mission)
                                <p class="text-xs font-bold uppercase tracking-wider" style="color:var(--primary)">{{ $item->host_label ?: 'Host Mission' }} · {{ $item->host_mission }}</p>
                            @endif
                            <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $item->name }}</h2>
                            @if($item->full_post)
                                <p class="mt-1 text-sm font-semibold" style="color:var(--primary)">{{ $item->full_post }}</p>
                            @endif
                            @if($item->role_line || $item->sub_line)
                                <p class="mt-1 text-sm text-slate-500">{{ $item->role_line }}@if($item->role_line && $item->sub_line) · @endif{{ $item->sub_line }}</p>
                            @endif
                            @if($item->summary)
                                <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $item->summary }}</p>
                            @endif
                            <details class="mt-4 border-t border-slate-100 pt-4 group">
                                <summary class="cursor-pointer list-none text-sm font-bold hover:underline" style="color:var(--primary)">
                                    Full Profile <i class="fa-solid fa-chevron-down ml-1 text-xs transition group-open:rotate-180"></i>
                                </summary>
                                <div class="mt-3 space-y-3">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Diplomatic Biography</h3>
                                    <p class="whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $item->bio ?: $item->summary ?: 'Full biography not added yet.' }}</p>
                                </div>
                            </details>
                            @if($item->tag)
                                <span class="mt-4 inline-block rounded px-2 py-1 text-xs font-semibold" style="color:var(--primary);background:var(--light)">{{ $item->tag }}</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="col-span-full rounded-xl bg-white p-8 text-center text-slate-500">Profiles will be added soon.</p>
                @endforelse
            </div>
        @elseif($type === 'news')
            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($items as $item)
                    @php
                        $newsUrl = trim($item->link_url ?? '');
                        $hasNewsUrl = $newsUrl !== '' && $newsUrl !== '#' && preg_match('~^(https?://|mailto:|/(?!/)|#.+)~i', $newsUrl) === 1;
                    @endphp
                    <article class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm flex flex-col transition hover:shadow-lg" style="background:var(--section-bg)">
                        @if($hasNewsUrl)
                            <a href="{{ $newsUrl }}" @if($item->external) target="_blank" rel="noopener noreferrer" @endif aria-label="{{ $item->link_text ?: 'Read more' }}: {{ $item->title }}" class="flex h-full flex-col text-inherit no-underline">
                        @endif
                                @if($item->photo)
                                    <img src="{{ $item->photo }}" alt="{{ $item->title }}" class="w-full h-48 object-cover" loading="lazy">
                                @endif
                                <div class="p-6 flex-1">
                                    <span class="inline-block rounded px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-white" style="background:var(--primary)">{{ $item->category }}</span>
                                    <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $item->title }}</h2>
                                    @if($item->meta)
                                        <p class="mt-2 text-xs font-medium text-slate-500">{{ $item->meta }}</p>
                                    @endif
                                    @if($item->description)
                                        <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $item->description }}</p>
                                    @endif
                                </div>
                                @if($hasNewsUrl)
                                    <div class="px-6 pb-6">
                                        <span class="inline-flex items-center gap-2 text-sm font-bold hover:underline" style="color:var(--primary)">
                                            {{ $item->link_text ?: 'Read more' }} <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </span>
                                    </div>
                                @endif
                        @if($hasNewsUrl)
                            </a>
                        @endif
                    </article>
                @empty
                    <p class="col-span-full rounded-xl bg-white p-8 text-center text-slate-500">News and events will be added soon.</p>
                @endforelse
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($items as $item)
                    <article class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm" style="background:var(--section-bg)">
                        @if($item->image)
                            @if(str_starts_with($item->image, '/storage/images/') || str_starts_with($item->image, 'https://') || str_starts_with($item->image, 'http://'))
                                <button type="button" data-gallery-open data-full-src="{{ App\Support\PublicImageUrl::fromStoredPath($item->image) }}" data-title="{{ $item->title }}" aria-label="View full-size {{ $item->title }}" class="block w-full overflow-hidden text-left">
                                <img src="{{ App\Support\PublicImageUrl::fromStoredPath($item->image) }}" alt="{{ $item->title }}" class="w-full h-64 object-cover transition hover:scale-[1.02]" loading="lazy">
                                </button>
                            @else
                                <img src="{{ App\Support\PublicImageUrl::fromStoredPath($item->image) }}" alt="{{ $item->title }}" class="w-full h-64 object-cover" loading="lazy">
                            @endif
                        @endif
                        <div class="p-5">
                            @if($item->tag)
                                <span class="text-xs font-bold uppercase tracking-wider" style="color:var(--primary)">{{ $item->tag }}</span>
                            @endif
                            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $item->title }}</h2>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full rounded-xl bg-white p-8 text-center text-slate-500">Photos will be added soon.</p>
                @endforelse
            </div>
        @endif
    </main>

    @if($type === 'gallery')
        <div id="galleryLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/90 p-4" role="dialog" aria-modal="true" aria-labelledby="galleryLightboxCaption">
            <button type="button" id="galleryLightboxClose" aria-label="Close photo" class="absolute right-5 top-4 text-4xl font-bold text-white hover:text-amber-300">&times;</button>
            <figure class="w-full max-w-6xl text-center">
                <img id="galleryLightboxImage" src="" alt="" class="mx-auto max-h-[82vh] max-w-full rounded-xl object-contain shadow-2xl">
                <figcaption id="galleryLightboxCaption" class="mt-3 text-sm font-medium text-white"></figcaption>
            </figure>
        </div>
        <script>
            const lightbox = document.getElementById('galleryLightbox');
            const lightboxImage = document.getElementById('galleryLightboxImage');
            const lightboxCaption = document.getElementById('galleryLightboxCaption');
            const closeLightbox = () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxImage.src = '';
                document.body.classList.remove('overflow-hidden');
            };
            document.querySelectorAll('[data-gallery-open]').forEach((button) => {
                button.addEventListener('click', () => {
                    lightboxImage.src = button.dataset.fullSrc;
                    lightboxImage.alt = button.dataset.title;
                    lightboxCaption.textContent = button.dataset.title;
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    document.getElementById('galleryLightboxClose').focus();
                });
            });
            document.getElementById('galleryLightboxClose').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', (event) => {
                if (event.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !lightbox.classList.contains('hidden')) closeLightbox();
            });
        </script>
    @endif

    <footer class="mt-10 py-6 text-center text-sm text-slate-300" style="background:{{ $theme['footerBg'] ?? '#020617' }}">
        © {{ date('Y') }} Association of Former Nepali Ambassadors (AFNA).
        <a href="{{ route('home') }}" class="ml-2 font-semibold text-white hover:underline">Home</a>
    </footer>
</body>
</html>
