@php
    $mediaType = $mediaType ?? 'image';
    $mediaUrl = $mediaUrl ?? null;
    $imageUrl = $imageUrl ?? $mediaUrl;
    $mediaClass = $mediaClass ?? '';
@endphp

@if ($mediaType === 'video' && filled($mediaUrl))
    <video data-story-media="video" controls preload="metadata" playsinline poster="{{ $imageUrl }}" aria-label="Play video: {{ $title }}" class="relative z-20 {{ $mediaClass }}">
        <source src="{{ $mediaUrl }}">
        तपाईंको ब्राउजरले यो भिडियो चलाउन सक्दैन।
    </video>
@else
    <img src="{{ $imageUrl }}" alt="{{ $title }}" class="{{ $mediaClass }}" @if (! empty($loading)) loading="{{ $loading }}" @endif>
@endif
