<div>
    @foreach ($items as $item)
        <a href="{{ Route($item['route'], $item['consumer_id']) }}" class="btn {{ $item['style'] }} btn-sm rounded">{{ $item['label'] }}</a>
    @endforeach
</div>