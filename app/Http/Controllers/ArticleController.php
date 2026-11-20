<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show', 'byCategory', 'byUser']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::where('is_accepted', true)->orderBy('created_at', 'desc')->get();
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required',
        'subtitle' => 'required',
        'body' => 'required',
        'image' => 'nullable|image',
        'category_id' => 'required',
        'tags' => 'nullable|string'
    ]);

    $article = new Article();
    $article->is_accepted = null;
    $article->title = $request->title;
    $article->subtitle = $request->subtitle;
    $article->body = $request->body;
    $article->category_id = $request->category_id;
    $article->slug = Str::slug($request->title);
    $article->user_id = Auth::user()->id;

    if ($request->hasFile('image')) {
        $article->image = $request->file('image')->store('images', 'public');
    }

    $article->save();

    if ($request ->filled('tags')){
        $tagName= explode(',', $request->input('tags'));
        $tagIds = [];
        foreach ($tagName as $name) {
            $tagName = strtolower(trim($name));
            $tag = Tag::firstOrCreate(['name' => $tagName]);
            $tagIds[] = $tag->id;
        }
        $article->tags()->attach($tagIds);
    }

    return redirect()->route('homepage')->with('success', 'Articolo creato con successo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            return redirect()->route('writer.dashboard')->with('error', 'Non puoi modificare questo articolo.');
        }

        $categories = Category::all();

        return view('articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            return redirect()->route('writer.dashboard')->with('error', 'Non puoi modificare questo articolo.');
        }

        $request->validate([
            'title' => 'required|min:5|unique:articles,title,' . $article->id,
            'subtitle' => 'required|min:5',
            'body' => 'required|min:5',
            'image' => 'nullable|image',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $article->image = $request->file('image')->store('images', 'public');
        }

        $article->title = $request->title;
        $article->slug = Str::slug($request->title);
        $article->subtitle = $request->subtitle;
        $article->body = $request->body;
        $article->category_id = $request->category_id;
        $article->is_accepted = null; // torna in revisione
        $article->save();

        $tagIds = [];
        if ($request->filled('tags')) {
            foreach (explode(',', $request->tags) as $tagName) {
                $tagName = strtolower(trim($tagName));
                if ($tagName !== '') {
                    $tagIds[] = Tag::updateOrCreate(['name' => $tagName])->id;
                }
            }
        }
        $article->tags()->sync($tagIds);

        return redirect()->route('writer.dashboard')->with('success', 'Articolo modificato: è tornato in revisione.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            return redirect()->route('writer.dashboard')->with('error', 'Non puoi eliminare questo articolo.');
        }

        $article->tags()->detach();

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('writer.dashboard')->with('success', 'Articolo eliminato.');
    }

    public function byCategory(Category $category)
{
   $articles = Article::where('is_accepted', true)->where('category_id', $category->id)->orderBy('created_at', 'desc')->get();
    return view('articles.by-category', compact('articles', 'category'));
}

public function byUser(User $user)
{
    $articles = Article::where('is_accepted', true)->where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
    return view('articles.by-user', compact('articles', 'user'));
}
 public function search(Request $request)
    {
        $query = $request->input('query');

        $articles = Article::search($query)
            ->query(fn($builder) => $builder
                ->where('is_accepted', true)
                ->orderBy('created_at', 'desc')
        )
        ->get();

        return view('articles.search-index', compact('articles', 'query'));
        }
}
