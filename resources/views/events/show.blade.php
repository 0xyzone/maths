@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
    $eventLogoUrl = $event->logoUrl();
    $eventBannerUrl = $event->bannerUrl();
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
    <x-public-theme />
</head>
<body class="pub-canvas min-h-screen antialiased">
    <div class="scroll-progress-bar" aria-hidden="true"></div>
    <div class="ambient-stage" aria-hidden="true">
        <div
            style="
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 54vh;
                min-height: 300px;
                overflow: hidden;
                pointer-events: none;
                -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.9) 46%, rgba(0, 0, 0, 0) 100%);
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.9) 46%, rgba(0, 0, 0, 0) 100%);
            "
        >
            <img
                src="{{ $eventBannerUrl }}"
                alt=""
                style="
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    object-position: center;
                    display: block;
                    opacity: 0.48;
                    filter: blur(1.2px) saturate(1.08);
                    transform: scale(1.02);
                "
            >
        </div>
        <div class="ambient-orb ambient-orb--one"></div>
        <div class="ambient-orb ambient-orb--two"></div>
        <div class="ambient-orb ambient-orb--three"></div>
        <div class="ambient-logo-float">
            <div class="ambient-logo-cursor">
                <x-brand-logo size="hero" :mark-only="true" />
            </div>
        </div>
    </div>

    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="shrink-0"><x-brand-logo /></a>
            <div class="flex items-center gap-3 text-xs sm:text-sm font-medium">
                <a href="{{ route('tickets.track') }}" class="text-slate-300 hover:text-white transition hidden sm:inline">Track Tickets</a>
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white transition">&larr; All Exhibitions</a>
                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}" class="glass-emboss-btn px-4 py-2 rounded-full text-white font-semibold">
                        Get Tickets
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16 lg:py-20 space-y-16 sm:space-y-24">
        <section class="glass-surface-3d relative overflow-hidden rounded-3xl sm:rounded-[2.25rem] p-6 sm:p-12">
            @if ($eventLogoUrl)
                <div aria-hidden="true"
                     style="
                        position: absolute;
                        top: 50%;
                        right: -10%;
                        transform: translateY(-50%);
                        height: 118%;
                        aspect-ratio: 1 / 1;
                        pointer-events: none;
                        z-index: 0;
                        opacity: 0.3;
                        filter: blur(2.5px);
                        -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.95) 28%, rgba(0, 0, 0, 0) 88%);
                        mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.95) 28%, rgba(0, 0, 0, 0) 88%);
                     ">
                    <img src="{{ $eventLogoUrl }}" alt="" class="w-full h-full object-contain">
                </div>
            @endif

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-start justify-between gap-8">
                <div class="min-w-0 flex-1 max-w-3xl space-y-5">
                    <span class="hero-animate glass-recessed inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-medium"
                          style="color: {{ $accentBright }};">
                        {{ ucfirst($event->status) }} Exhibition
                    </span>
                    <div class="hero-animate flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">
                        @if ($eventLogoUrl)
                            <img src="{{ $eventLogoUrl }}"
                                 alt="{{ $event->title }} logo"
                                 class="w-20 h-20 sm:w-28 sm:h-28 rounded-3xl object-contain shrink-0 drop-shadow-[0_12px_28px_rgba(0,0,0,0.48)]">
                        @endif
                        <h1 class="min-w-0 flex-1 text-white font-extralight tracking-[-0.035em] leading-[1.06]"
                            style="font-size: clamp(2.15rem, 4.8vw, 4.1rem); overflow-wrap: anywhere;">
                            {{ $event->title }}
                        </h1>
                    </div>
                    @if ($event->theme)
                        <p class="hero-animate body-readable text-slate-200">{{ $event->theme }}</p>
                    @endif
                    @if ($event->description)
                        <p class="hero-animate body-readable max-w-xl">{{ $event->description }}</p>
                    @endif

                    <div class="hero-animate glass-recessed rounded-2xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Where</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->venue ?? 'Venue to be announced' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Starts</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->starts_at?->format('M j, Y · g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">Ends</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->ends_at?->format('M j, Y · g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-slate-400">School Exhibitor Fee</span>
                            <strong class="meta-readable text-white font-medium">{{ $event->formattedFeeLabel() }}</strong>
                        </div>
                    </div>
                </div>

                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <div class="hero-animate w-full lg:w-auto">
                        <a href="{{ route('events.checkout', $event) }}"
                           class="glass-emboss-btn w-full lg:w-auto px-6 py-3.5 rounded-full text-sm font-semibold text-white inline-flex items-center justify-center gap-2">
                            <span>Book Entry Passes</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        @if ($event->ticketTypes->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Entry Options</p>
                    <h2 class="section-gigantic text-white">Ticket <span style="color: {{ $accentBright }};">passes</span></h2>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->ticketTypes as $tier)
                        <div class="glass-surface-3d glass-tilt rounded-3xl p-6 sm:p-7 flex flex-col justify-between gap-5 motion-reveal">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xl font-extralight text-white">{{ $tier->name }}</h3>
                                    <span class="glass-recessed px-3 py-1 rounded-full text-xs font-semibold" style="color: {{ $accentBright }};">
                                        {{ $tier->formattedPrice($event) }}
                                    </span>
                                </div>
                                @if ($tier->description)
                                    <p class="body-readable mt-3">{{ $tier->description }}</p>
                                @endif
                            </div>
                            <div class="meta-readable pt-3 border-t border-white/10">
                                @if ($tier->availableQuantity($event->getKey()) !== null)
                                    {{ $tier->availableQuantity($event->getKey()) }} pass(es) remaining
                                @else
                                    Available at standard capacity
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->sessions->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Lineup &amp; Timings</p>
                    <h2 class="section-gigantic text-white">Schedule &amp; <span style="color: {{ $accentBright }};">demonstrations</span></h2>
                </div>
                <div class="grid gap-4">
                    @foreach ($event->sessions as $session)
                        <div class="glass-surface-3d rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 motion-reveal">
                            <div>
                                <div class="text-base font-medium text-white">{{ $session->title }}</div>
                                <div class="meta-readable mt-1">
                                    {{ ucwords(str_replace('_', ' ', $session->session_type)) }}
                                    @if ($session->speaker_name) &middot; {{ $session->speaker_name }} @endif
                                </div>
                            </div>
                            <div class="glass-recessed px-4 py-2.5 rounded-xl meta-readable sm:text-right">
                                <div class="font-medium text-white">{{ $session->zone_or_hall ?? 'Main Hall' }}</div>
                                <div>{{ $session->starts_at?->format('M j, g:i A') ?? 'TBA' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->exhibitors->isNotEmpty())
            <section class="space-y-8">
                <div class="space-y-2 scroll-title">
                    <p class="meta-readable">Participating Schools</p>
                    <h2 class="section-gigantic text-white">Confirmed <span style="color: {{ $accentBright }};">exhibitors</span></h2>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->exhibitors as $exhibitor)
                        <div class="glass-surface-3d glass-tilt rounded-2xl p-6 flex items-start gap-4 motion-reveal">
                            @if ($exhibitor->school?->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($exhibitor->school->logo) }}"
                                     alt="{{ $exhibitor->school->name }}"
                                     class="w-12 h-12 object-contain shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-base font-medium text-white truncate">{{ $exhibitor->school?->name }}</div>
                                <div class="meta-readable mt-0.5">{{ $exhibitor->exhibit_title ?? 'Maths Exhibition Booth' }}</div>
                                <div class="meta-readable mt-1.5">
                                    Booth: <strong class="text-slate-200">{{ $exhibitor->booth_number ?? 'TBA' }}</strong>
                                    &middot; {{ $exhibitor->students->count() }} {{ \Illuminate\Support\Str::plural('student', $exhibitor->students->count()) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <div id="event-live-streams-slot">
            @include('events.partials.live-streams', ['event' => $event])
        </div>

        <div id="event-gallery-slot">
            @include('events.partials.gallery', ['event' => $event])
        </div>
    </main>

    {{-- Subtle Live-Updated Pill --}}
    <div id="event-live-sync-pill"
         class="fixed bottom-5 right-5 z-50 glass-surface-3d px-4 py-2 rounded-full text-xs font-medium text-white flex items-center gap-2 opacity-0 pointer-events-none transition duration-300">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span>Updated live</span>
    </div>

    {{-- Gallery Lightbox Modal --}}
    <div id="event-media-lightbox"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-8 bg-black/80 backdrop-blur-xl">
        <div class="glass-surface-3d rounded-3xl max-w-4xl w-full p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h3 id="lightbox-title" class="text-base sm:text-lg font-light text-white truncate"></h3>
                <button id="lightbox-close" type="button" class="glass-emboss-pill px-3.5 py-1.5 rounded-full text-xs font-medium text-white cursor-pointer">
                    Close
                </button>
            </div>
            <div id="lightbox-stage" class="w-full max-h-[72vh] rounded-2xl overflow-hidden bg-black/60 flex items-center justify-center"></div>
            <p id="lightbox-caption" class="meta-readable"></p>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/hls.js@1.5.18/dist/hls.min.js"></script>
    <script>
        (function () {
            const eventId = {{ $event->getKey() }};
            const feedUrl = @json(route('events.media-feed', $event));
            const streamsSlot = document.getElementById('event-live-streams-slot');
            const gallerySlot = document.getElementById('event-gallery-slot');
            const syncPill = document.getElementById('event-live-sync-pill');

            const lightbox = document.getElementById('event-media-lightbox');
            const lightboxStage = document.getElementById('lightbox-stage');
            const lightboxTitle = document.getElementById('lightbox-title');
            const lightboxCaption = document.getElementById('lightbox-caption');
            const lightboxClose = document.getElementById('lightbox-close');

            function bindHlsPlayers(root) {
                (root || document).querySelectorAll('video[data-hls-src]').forEach((video) => {
                    if (video.dataset.hlsBound === '1') return;
                    video.dataset.hlsBound = '1';
                    const src = video.getAttribute('data-hls-src');
                    if (!src) return;
                    if (video.canPlayType('application/vnd.apple.mpegurl')) {
                        video.src = src;
                    } else if (window.Hls && window.Hls.isSupported()) {
                        const hls = new window.Hls();
                        hls.loadSource(src);
                        hls.attachMedia(video);
                    }
                });
            }

            function closeLightbox() {
                if (!lightbox || !lightboxStage) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxStage.innerHTML = '';
            }

            function bindLightboxTriggers(root) {
                (root || document).querySelectorAll('[data-lightbox-trigger]').forEach((btn) => {
                    if (btn.dataset.lbBound === '1') return;
                    btn.dataset.lbBound = '1';
                    btn.addEventListener('click', () => {
                        if (!lightbox || !lightboxStage) return;
                        const type = btn.getAttribute('data-lightbox-type');
                        const src = btn.getAttribute('data-lightbox-src');
                        const title = btn.getAttribute('data-lightbox-title') || '';
                        const caption = btn.getAttribute('data-lightbox-caption') || '';

                        lightboxTitle.textContent = title;
                        lightboxCaption.textContent = caption;
                        lightboxStage.innerHTML = '';

                        if (type === 'video') {
                            const vid = document.createElement('video');
                            vid.src = src;
                            vid.controls = true;
                            vid.autoplay = true;
                            vid.playsInline = true;
                            vid.className = 'max-h-[70vh] w-full object-contain';
                            lightboxStage.appendChild(vid);
                        } else {
                            const img = document.createElement('img');
                            img.src = src;
                            img.alt = title;
                            img.className = 'max-h-[70vh] w-full object-contain';
                            lightboxStage.appendChild(img);
                        }

                        lightbox.classList.remove('hidden');
                        lightbox.classList.add('flex');
                    });
                });
            }

            lightboxClose?.addEventListener('click', closeLightbox);
            lightbox?.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeLightbox();
            });

            function flashLivePill() {
                if (!syncPill) return;
                syncPill.classList.remove('opacity-0');
                syncPill.classList.add('opacity-100');
                setTimeout(() => {
                    syncPill.classList.remove('opacity-100');
                    syncPill.classList.add('opacity-0');
                }, 3200);
            }

            async function refreshMediaFeed() {
                try {
                    const res = await fetch(feedUrl, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (streamsSlot && typeof data.streamsHtml === 'string') {
                        streamsSlot.innerHTML = data.streamsHtml;
                        bindHlsPlayers(streamsSlot);
                    }
                    if (gallerySlot && typeof data.galleryHtml === 'string') {
                        gallerySlot.innerHTML = data.galleryHtml;
                        bindLightboxTriggers(gallerySlot);
                    }
                    flashLivePill();
                } catch (_) {
                    // Ignore transient network errors
                }
            }

            function bindEcho() {
                if (!window.Echo) return false;
                window.Echo.channel(`event.${eventId}`)
                    .listen('.EventMediaUpdated', () => {
                        refreshMediaFeed();
                    });
                return true;
            }

            bindHlsPlayers(document);
            bindLightboxTriggers(document);

            if (!bindEcho()) {
                let tries = 0;
                const timer = setInterval(() => {
                    tries++;
                    if (bindEcho() || tries > 30) {
                        clearInterval(timer);
                    }
                }, 400);
            }
        })();
    </script>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
