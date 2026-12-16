@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'tag' => 'h2',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs']) }}>
    @if ($eyebrow)
        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">{{ $eyebrow }}</span>
    @endif

    <{{ $tag }} class="font-headline text-headline-lg text-light-primary text-balance">{{ $title }}</{{ $tag }}>

    @if ($description)
        <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">{{ $description }}</p>
    @endif

    {{ $slot ?? '' }}
</div>
