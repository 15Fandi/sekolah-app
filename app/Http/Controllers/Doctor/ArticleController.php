<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * ==========================================================
     * DAFTAR ARTIKEL DOKTER
     * ==========================================================
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $articles = Article::where('user_id', Auth::id())
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('doctor.articles.index', compact('articles'));
    }

    /**
     * ==========================================================
     * FORM TAMBAH ARTIKEL
     * ==========================================================
     */
    public function create()
    {
        return view('doctor.articles.create');
    }

    /**
     * ==========================================================
     * SIMPAN ARTIKEL
     * ==========================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|max:2048',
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
            ->route('doctor.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    /**
     * ==========================================================
     * DETAIL ARTIKEL
     * ==========================================================
     */
    public function show($id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('doctor.articles.show', compact('article'));
    }

    /**
     * ==========================================================
     * FORM EDIT
     * ==========================================================
     */
    public function edit($id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('doctor.articles.edit', compact('article'));
    }

    /**
     * ==========================================================
     * UPDATE ARTIKEL
     * ==========================================================
     */
    public function update(Request $request, $id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $thumbnail = $article->thumbnail;

        if ($request->hasFile('thumbnail')) {

            if ($thumbnail) {
                Storage::disk('public')->delete($thumbnail);
            }

            $thumbnail = $request->file('thumbnail')
                ->store('articles', 'public');
        }

        $article->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
            'thumbnail' => $thumbnail,
        ]);

        return redirect()
            ->route('doctor.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * ==========================================================
     * HAPUS ARTIKEL
     * ==========================================================
     */
    public function destroy($id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()
            ->route('doctor.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * ==========================================================
     * PUBLISH
     * ==========================================================
     */
    public function publish($id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        $article->update([
            'status' => 'published'
        ]);

        return back()->with('success', 'Artikel berhasil dipublish.');
    }

    /**
     * ==========================================================
     * DRAFT
     * ==========================================================
     */
    public function draft($id)
    {
        $article = Article::where('user_id', Auth::id())
            ->findOrFail($id);

        $article->update([
            'status' => 'draft'
        ]);

        return back()->with('success', 'Artikel dikembalikan ke draft.');
    }
}