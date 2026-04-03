@if ($data)
    @foreach ($data as $item)
        <p class="h3">{{ $item['post_title'] }}</p>
        <img src="{{ $item['thumbnail_url'] }}" alt="{{ $item['thumbnail_alt'] }}" loading="lazy">
    @endforeach
@else
    <p>Danh mục đang up date sản phẩm</p>
@endif
