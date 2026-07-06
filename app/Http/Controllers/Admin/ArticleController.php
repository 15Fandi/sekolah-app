<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Daftar Artikel
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search = $request->search;

        $articles = Article::when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.articles.index', compact(
            'articles',
            'search'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.articles.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Artikel
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {

            $thumbnail = $request->file('thumbnail')
                ->store('articles', 'public');

        }

        Article::create([

            'user_id' => Auth::id(),

            'title' => $request->title,

            'slug' => Str::slug($request->title) . '-' . time(),

            'thumbnail' => $thumbnail,

            'content' => $request->content,

            'status' => 'draft',

        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        return view(
            'admin.articles.edit',
            compact('article')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $request->validate([

            'title' => 'required|max:255',

            'content' => 'required',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        if ($request->hasFile('thumbnail')) {

            if (
                $article->thumbnail &&
                Storage::disk('public')->exists($article->thumbnail)
            ) {
                Storage::disk('public')->delete($article->thumbnail);
            }

            $article->thumbnail = $request
                ->file('thumbnail')
                ->store('articles', 'public');
        }

        $article->update([

            'title' => $request->title,

            'content' => $request->content,

            'thumbnail' => $article->thumbnail,

        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if (
            $article->thumbnail &&
            Storage::disk('public')->exists($article->thumbnail)
        ) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return back()->with(
            'success',
            'Artikel berhasil dihapus.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Publish
    |--------------------------------------------------------------------------
    */

    public function publish($id)
    {
        $article = Article::findOrFail($id);

        $article->update([
            'status' => 'published'
        ]);

        return back()->with(
            'success',
            'Artikel berhasil dipublish.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Draft
    |--------------------------------------------------------------------------
    */

    public function draft($id)
    {
        $article = Article::findOrFail($id);

        $article->update([
            'status' => 'draft'
        ]);

        return back()->with(
            'success',
            'Artikel dikembalikan menjadi draft.'
        );
    }
}