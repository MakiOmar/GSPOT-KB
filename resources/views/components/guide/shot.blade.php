@props(['file', 'alt', 'caption' => null, 'marks' => [], 'frames' => []])

{{-- marks: [number, x%, y%] (badge centre); frames: [x%, y%, width%, height%] (red outline) --}}
<figure class="guide-card my-2">
    <a href="{{ asset('img/guide/'.$file) }}" target="_blank" rel="noopener" class="guide-shot" title="اضغط لفتح الصورة بالحجم الكامل">
        <img src="{{ asset('img/guide/'.$file) }}" alt="{{ $alt }}" loading="lazy">
        @foreach ($frames as [$fx, $fy, $fw, $fh])
            <span class="guide-box-frame" style="left:{{ $fx }}%;top:{{ $fy }}%;width:{{ $fw }}%;height:{{ $fh }}%"></span>
        @endforeach
        @foreach ($marks as [$n, $mx, $my])
            <span class="guide-mark" style="left:{{ $mx }}%;top:{{ $my }}%">{{ $n }}</span>
        @endforeach
    </a>
    @if ($caption)
        <figcaption class="mt-2 text-center text-sm text-gray-500">{{ $caption }} <span class="no-print">(اضغط على الصورة للتكبير)</span></figcaption>
    @endif
</figure>
