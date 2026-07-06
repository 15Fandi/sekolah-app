@extends('layouts.dashboard')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold">

        Tulis Artikel

    </h1>

    <p class="text-gray-500">

        Buat artikel kesehatan baru.

    </p>

</div>

@include('components.articles.form')

@endsection