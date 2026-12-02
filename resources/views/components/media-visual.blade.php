{{--
    Visual for one nasa_media record. Handles:
    local file present, local file missing (falls back to source_url),
    external URL failing to load, video entries and records without any URL.
--}}
@props(['item', 'hero' => false, 'previewUrl' => null])
@php
    $isImage = $item->media_type === 'image';

    $hasLocalImage = $item->local_storage_path
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->local_storage_path);

    $imageUrl = ($hero && $previewUrl)
        ? $previewUrl
        : ($hasLocalImage ? asset('storage/'.$item->local_storage_path) : $item->source_url);

    $source = (string) $item->source_url;
    $host = strtolower((string) parse_url($source, PHP_URL_HOST));

    $isEmbed = ! $isImage && $source !== ''
        && (str_ends_with($host, 'youtube.com')
            || str_ends_with($host, 'youtube-nocookie.com')
            || $host === 'player.vimeo.com');

    $isVideoFile = ! $isImage && $source !== ''
        && (bool) preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $source);

    $frame = $hero ? 'min-h-[16rem]' : 'aspect-[16/10]';
@endphp

@if ($isImage && $imageUrl)
    <div class="relative w-full overflow-hidden bg-black/40 {{ $frame }}">
        <img
            src="{{ $imageUrl }}"
            alt="{{ $item->title }}"
            loading="lazy"
            fetchpriority="low"
            decoding="async"
            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            class="{{ $hero ? 'mx-auto block max-h-[72vh] w-full object-contain motion-safe:animate-settle' : 'h-full w-full object-cover' }}"
        >
        <div style="display:none;" class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-raised/60 text-center text-dust">
            <x-icon name="image-off" class="h-8 w-8" />
            <span class="text-sm">Image unavailable</span>
        </div>
    </div>
@elseif ($hero && $isEmbed)
    <div class="aspect-video w-full bg-black">
        <iframe
            src="{{ $source }}"
            title="{{ $item->title }}"
            loading="lazy"
            allowfullscreen
            referrerpolicy="strict-origin-when-cross-origin"
            class="h-full w-full border-0"
        ></iframe>
    </div>
@elseif ($hero && $isVideoFile)
    <video controls preload="metadata" class="max-h-[72vh] w-full bg-black">
        <source src="{{ $source }}">
    </video>
@elseif (! $isImage)
    <div class="flex w-full flex-col items-center justify-center gap-3 bg-raised/60 px-6 text-center {{ $frame }}">
        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-seam-strong text-ink">
            <x-icon name="play" class="h-5 w-5 translate-x-px" />
        </span>
        <span class="text-sm font-medium text-ink">NASA Video</span>
        @if ($source !== '')
            <a href="{{ $source }}" target="_blank" rel="noopener noreferrer" class="link text-sm">Watch video</a>
        @endif
    </div>
@else
    <div class="flex w-full flex-col items-center justify-center gap-2 bg-raised/60 text-center text-dust {{ $frame }}">
        <x-icon name="image-off" class="h-8 w-8" />
        <span class="text-sm">Image unavailable</span>
    </div>
@endif
