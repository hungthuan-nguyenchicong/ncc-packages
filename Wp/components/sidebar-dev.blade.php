@php
    $data = app(\Ncc\Wp\Categories\CategoryLoader::class)->getAllCat();
@endphp

<div class="list-group">
    <a href="/" class="list-group-item list-group-item-action list-group-item-warning">Home</a>
    @if ($data)
        @foreach ($data as $item)
            <a href="{{ route('wp-category', ['slug' => $item['slug']], false) }}"
                class="list-group-item list-group-item-action list-group-item-warning">
                {{ $item['name'] }}
            </a>
        @endforeach
    @endif
</div>
