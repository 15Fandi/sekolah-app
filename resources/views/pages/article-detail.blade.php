<x-app-layout>
<div class="max-w-4xl mx-auto py-16 px-6">

    @if($article->thumbnail)

        <img
            src="{{ asset('storage/'.$article->thumbnail) }}"
            class="w-full rounded-xl mb-10">

    @endif

    <h1 class="text-5xl font-bold">

        {{ $article->title }}

    </h1>

    <p class="text-gray-500 mt-3">

        {{ $article->created_at->format('d F Y') }}

    </p>

    <div class="prose max-w-none mt-10">

        {!! $article->content !!}

    </div>

</div>

</x-app-layout>