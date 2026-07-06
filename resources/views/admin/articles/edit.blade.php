@extends('layouts.dashboard')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold">

        Edit Artikel

    </h1>

    <p class="text-gray-500">

        Perbarui informasi artikel.

    </p>

</div>

@include('components.articles.form')

@endsection