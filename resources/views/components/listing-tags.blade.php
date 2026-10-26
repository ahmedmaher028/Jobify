@props(['tagsCsv'])

@php
$tags = array_filter(array_map('trim', explode(',', $tagsCsv ?? '')));
@endphp

<ul class="relative z-10 flex flex-wrap gap-1.5">
  @foreach($tags as $tag)
  <li>
    <a href="/?tag={{ urlencode($tag) }}"
      class="inline-block bg-pill text-gray-400 hover:bg-jobify hover:text-white rounded-md px-2.5 py-1 text-[10px] font-medium transition">{{$tag}}</a>
  </li>
  @endforeach
</ul>
