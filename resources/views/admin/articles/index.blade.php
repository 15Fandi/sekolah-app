@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-8">

<div>
    <h1 class="text-3xl font-bold">
        Kelola Artikel
    </h1>

    <p class="text-gray-500">
        Daftar seluruh artikel website
    </p>
</div>

</div>

<form method="GET" class="mb-6">

<input
    type="text"
    name="search"
    value="{{ request('search') }}"
    placeholder="Cari artikel..."
    class="border rounded-lg px-4 py-2 w-80">

</form>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-gray-100">

<tr>

<th class="p-4 text-left">Thumbnail</th>

<th class="p-4 text-left">Judul</th>

<th class="p-4 text-left">Status</th>

<th class="p-4 text-center">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($articles as $article)

<tr class="border-t">

<td class="p-4">

@if($article->thumbnail)

<img
src="{{ asset('storage/'.$article->thumbnail) }}"
class="w-24 h-16 rounded object-cover">

@endif

</td>

<td class="p-4">

<div class="font-semibold">

{{ $article->title }}

</div>

</td>

<td class="p-4">

@if($article->status=='published')

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
Published
</span>

@else

<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
Draft
</span>

@endif

</td>

<td class="p-4">

<div class="flex gap-2 justify-center">

@if($article->status=='draft')

<form method="POST"
action="{{ route('admin.articles.publish',$article->id) }}">

@csrf
@method('PUT')

<button
class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded">

Publish

</button>

</form>

@else

<form method="POST"
action="{{ route('admin.articles.draft',$article->id) }}">

@csrf
@method('PUT')

<button
class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded">

Draft

</button>

</form>

@endif

<a
href="{{ route('admin.articles.edit',$article->id) }}"
class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">

Edit

</a>

<form
method="POST"
action="{{ route('admin.articles.destroy',$article->id) }}">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus artikel ini?')"
class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded">

Delete

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="4"
class="text-center py-10">

Belum ada artikel.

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
