@props([
    'items' => [],
    'mobile' => false,
])

<div @class([
    'hidden items-center gap-8 md:flex' => ! $mobile,
    'mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 lg:px-8' => $mobile,
])>
    @foreach ($items as $item)
        <a
            href="#{{ $item['id'] }}"
            class="nav-link-site {{ $loop->first ? 'is-active' : '' }}"
            data-section-link="{{ $item['id'] }}"
            @if ($loop->first) aria-current="page" @else aria-current="false" @endif
        >
            {{ $item['label'] }}
        </a>
    @endforeach
</div>
