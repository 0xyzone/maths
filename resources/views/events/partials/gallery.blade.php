@php
    $isProd = app()->environment('production');
    $accentBright = $isProd ? '#a5f3fc' : '#e2e8f0';
@endphp

@if ($event->mediaItems->isNotEmpty())
    <section class="space-y-8">
        <div class="space-y-2">
            <p class="meta-readable">Photos &amp; Highlights</p>
            <h2 class="section-gigantic text-white">Event <span style="color: {{ $accentBright }};">gallery</span></h2>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($event->mediaItems as $item)
                <article class="glass-surface-3d glass-tilt rounded-3xl overflow-hidden flex flex-col">
                    <button
                        type="button"
                        data-lightbox-trigger
                        data-lightbox-type="{{ $item->isVideo() ? 'video' : 'image' }}"
                        data-lightbox-src="{{ $item->url() }}"
                        data-lightbox-title="{{ $item->title ?? $event->title }}"
                        data-lightbox-caption="{{ $item->caption ?? '' }}"
                        class="group relative aspect-[4/3] w-full overflow-hidden bg-slate-950/60 text-left cursor-pointer focus:outline-none">
                        @if ($item->isVideo())
                            <video
                                src="{{ $item->url() }}"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                muted
                                playsinline
                                preload="metadata">
                            </video>
                            <span class="absolute top-3 right-3 glass-recessed px-2.5 py-1 rounded-full text-[11px] font-medium text-white">
                                Video
                            </span>
                        @else
                            <img
                                src="{{ $item->url() }}"
                                alt="{{ $item->title ?? $event->title }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        @endif
                    </button>

                    @if ($item->title || $item->caption)
                        <div class="p-5 space-y-1">
                            @if ($item->title)
                                <h3 class="text-base font-medium text-white">{{ $item->title }}</h3>
                            @endif
                            @if ($item->caption)
                                <p class="meta-readable line-clamp-2">{{ $item->caption }}</p>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
