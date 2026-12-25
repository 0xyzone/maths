@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
@endphp

@if ($event->liveStreams->isNotEmpty())
    <section class="space-y-8">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 meta-readable">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                </span>
                <span>Live Broadcast</span>
            </div>
            <h2 class="section-gigantic text-white">Watch <span style="color: {{ $accentBright }};">live</span></h2>
        </div>

        <div class="grid grid-cols-1 gap-6 {{ $event->liveStreams->count() > 1 ? 'lg:grid-cols-2' : '' }}">
            @foreach ($event->liveStreams as $stream)
                <article class="glass-surface-3d rounded-3xl p-4 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 px-1">
                        <h3 class="text-lg sm:text-xl font-light text-white">{{ $stream->title }}</h3>
                        <span class="glass-recessed inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium text-rose-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            LIVE
                        </span>
                    </div>

                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-black/70 border border-white/10">
                        @if ($stream->isHls())
                            <video
                                class="w-full h-full object-cover"
                                controls
                                playsinline
                                data-hls-src="{{ $stream->stream_url }}">
                            </video>
                        @else
                            <iframe
                                src="{{ $stream->resolvedEmbedUrl() }}"
                                title="{{ $stream->title }}"
                                class="w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy">
                            </iframe>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
