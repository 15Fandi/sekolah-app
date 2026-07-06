@extends('layouts.dashboard')

@section('content')

<div class="flex items-center justify-between mb-8">

    <div>

        <h1 class="text-3xl font-bold text-gray-800">
            Artikel Saya
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola artikel kesehatan yang akan dipublikasikan.
        </p>

    </div>

    <a href="{{ route('doctor.articles.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow">

        + Tulis Artikel

    </a>

</div>


{{-- Search --}}

<div class="bg-white rounded-xl shadow p-5 mb-6">

    <form>

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul artikel..."
            class="w-full border rounded-lg px-4 py-3 focus:ring focus:ring-blue-200">

    </form>

</div>


<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="min-w-full">

<thead class="bg-gray-100">

<tr>

<th class="px-5 py-4 text-left">Thumbnail</th>

<th class="px-5 py-4 text-left">Judul</th>

<th class="px-5 py-4 text-center">Status</th>

<th class="px-5 py-4 text-center">Tanggal</th>

<th class="px-5 py-4 text-center">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($articles as $article)

<tr class="border-t hover:bg-gray-50">

<td class="px-5 py-4">

@if($article->thumbnail)

<img
src="{{ asset('storage/'.$article->thumbnail) }}"
class="w-24 h-16 object-cover rounded">

@else

<div
class="w-24 h-16 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">

No Image

</div>

@endif

</td>

<td class="px-5 py-4">

<h2 class="font-semibold">

{{ $article->title }}

</h2>

<p class="text-sm text-gray-500">

{{ Str::limit(strip_tags($article->content),60) }}

</p>

</td>

<td class="px-5 py-4 text-center">

@if($article->status=='published')

<span
class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">

Published

</span>

@else

<span
class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">

Draft

</span>

@endif

</td>

<td class="px-5 py-4 text-center">

{{ $article->created_at->format('d M Y') }}

</td>

<td class="px-5 py-4">

<div class="flex justify-center gap-2">

<a
href="{{ route('doctor.articles.edit',$article->id) }}"
class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">

Edit

</a>

<form
action="{{ route('doctor.articles.destroy',$article->id) }}"
method="POST"
class="delete-form">

@csrf

@method('DELETE')

<button
class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded">

Hapus

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="py-20 text-center">

<h2 class="text-xl font-semibold">

Belum ada artikel.

</h2>

<p class="text-gray-500">

Silakan buat artikel pertama Anda.

</p>

</td>

</tr>

@endforelse

</tbody>

</table>

</div>


<div class="mt-6">

{{ $articles->links() }}

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form=>{

form.addEventListener('submit',function(e){

e.preventDefault();

Swal.fire({

title:'Hapus artikel?',

text:'Data tidak bisa dikembalikan.',

icon:'warning',

showCancelButton:true,

confirmButtonColor:'#dc2626',

confirmButtonText:'Ya, Hapus'

}).then((result)=>{

if(result.isConfirmed){

form.submit();

}

});

});

});

</script>

@endpush