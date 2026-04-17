<x-layout :title="$pageTitle">
    <h2>Tags</h2>

    @foreach ($tag as $tag)
        <h2 class="text-2xl">{{ $tag->title }}</h2>
        <br>
    @endforeach

</x-layout>