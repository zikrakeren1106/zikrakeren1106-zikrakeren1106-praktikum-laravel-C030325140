@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-light-primary text-light-on-primary py-section border-b border-light-primary-container">
    <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
        @if (count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-body-sm text-light-on-primary-container">
                @foreach ($breadcrumbs as $crumb)
                    @if (! $loop->last)
                        <a href="{{ $crumb['url'] }}" class="hover:text-gold-bright transition-colors duration-state-change">{{ $crumb['label'] }}</a>
                        <span aria-hidden="true">/</span>
                    @else
                        <span class="text-gold-bright">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="font-headline text-display-md-mobile sm:text-display-md text-light-on-primary text-balance">{{ $title }}</h1>

        @if ($subtitle)
            <p class="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">{{ $subtitle }}</p>
        @endif
    </div>
</section>
