@extends('layouts.dashboard')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-3xl font-bold">
                Detail Artikel
            </h1>

            <p class="text-gray-500 mt-1">
                Preview artikel dokter
            </p>

        </div>

        <a
            href="{{ route('doctor.articles.index') }}"
            class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow overflow-hidden">

        @if($article->thumbnail)

            <img
                src="{{ asset('storage/'.$article->thumbnail) }}"
                class="w-full h-80 object-cover">

        @endif

        <div class="p-8">

            <div class="flex gap-3 mb-5">

                @if($article->status=='published')

                    <span class="px-4 py-1 rounded-full bg-green-100 text-green-700">

                        Published

                    </span>

                @else

                    <span class="px-4 py-1 rounded-full bg-yellow-100 text-yellow-700">

                        Draft

                    </span>

                @endif

            </div>

            <h2 class="text-4xl font-bold mb-6">

                {{ $article->title }}

            </h2>

            <div class="prose max-w-none">

                {!! nl2br(e($article->content)) !!}

            </div>

        </div>

    </div>

</div>

@endsection