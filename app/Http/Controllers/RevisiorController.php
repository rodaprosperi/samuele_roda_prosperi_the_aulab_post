<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class RevisorController extends Controller
{
    public function dashboard()
    {
        $toReview = Article::where('is_accepted', null)->get();
        $accepted = Article::where('is_accepted', true)->get();
        $rejected = Article::where('is_accepted', false)->get();

        return view('revisor.dashboard', compact('toReview', 'accepted', 'rejected'));
    }

    public function accept(Article $article)
    {
        $article->is_accepted = true;
        $article->save();

        return redirect()->route('revisor.dashboard')->with('success', 'Articolo accettato!');
    }

    public function reject(Article $article)
    {
        $article->is_accepted = false;
        $article->save();

        return redirect()->route('revisor.dashboard')->with('success', 'Articolo rifiutato!');
    }

    public function reset(Article $article)
    {
        $article->is_accepted = null;
        $article->save();

        return redirect()->route('revisor.dashboard')->with('success', 'Articolo rimesso in revisione!');
    }
}
