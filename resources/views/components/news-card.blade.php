@props([
    'article',
    'headingTag' => 'h3',
])

@php
    $isHighlighted = $article['category'] === 'Kerja Sama';
@endphp

<a href="{{ route('news.show', $article['slug']) }}"
   data-component-id="card-interactive"
   data-component-type="card"
   data-component-variant="interactive"
   class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
    <img src="{{ asset($article['image']) }}"
         alt="{{ $article['image_alt'] }}"
         class="w-full h-48 object-cover"
         loading="lazy">

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md {{ $isHighlighted ? 'bg-gold-bright text-on-gold-bright' : 'bg-light-surface-container text-light-primary' }}">
                {{ $article['category'] }}
            </span>
            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $article['date_short'] }}</span>
        </div>

        <{{ $headingTag }} class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change text-balance">
            {{ $article['title'] }}
        </{{ $headingTag }}>

        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $article['excerpt'] }}</p>
    </div>
</a>
