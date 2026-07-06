@php
$isEdit = isset($article);
@endphp

<div class="bg-white rounded-xl shadow-lg">

    <div class="border-b px-8 py-6">

        <h2 class="text-2xl font-bold">

            {{ $isEdit ? 'Edit Artikel' : 'Tulis Artikel Baru' }}

        </h2>

        <p class="text-gray-500 mt-1">

            Lengkapi informasi artikel kesehatan.

        </p>

    </div>

    <div class="p-8">

        <form
            action="{{ $isEdit ? route('doctor.articles.update',$article->id) : route('doctor.articles.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Judul --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Judul Artikel

                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title',$article->title ?? '') }}"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400"
                    required>

            </div>

            {{-- Thumbnail --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Thumbnail

                </label>

                <input
                    type="file"
                    name="thumbnail"
                    id="thumbnail"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-6">

                @if($isEdit && $article->thumbnail)

                    <img
                        id="preview"
                        src="{{ asset('storage/'.$article->thumbnail) }}"
                        class="w-72 rounded-lg shadow">

                @else

                    <img
                        id="preview"
                        class="hidden w-72 rounded-lg shadow">

                @endif

            </div>

            {{-- Isi Artikel --}}

            <div class="mb-8">

                <label class="block font-semibold mb-2">

                    Isi Artikel

                </label>

                <textarea
                    name="content"
                    rows="14"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400"
                    required>{{ old('content',$article->content ?? '') }}</textarea>

            </div>

            <div class="flex gap-3">

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg">

                    {{ $isEdit ? 'Update Artikel' : 'Simpan Artikel' }}

                </button>

                <a
                    href="{{ route('doctor.articles.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 px-8 py-3 rounded-lg">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

<script>

document.getElementById('thumbnail').addEventListener('change',function(e){

const reader=new FileReader();

reader.onload=function(){

const preview=document.getElementById('preview');

preview.src=reader.result;

preview.classList.remove('hidden');

}

reader.readAsDataURL(e.target.files[0]);

});

</script>