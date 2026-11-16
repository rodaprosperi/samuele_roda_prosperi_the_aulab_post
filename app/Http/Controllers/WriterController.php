<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class WriterController extends Controller
{
    public function dashboard(){
        $toReview = Article::where('user_id', Auth::id())->where('is_accepted', null)->get();
        $accepted = Article::where('user_id', Auth::id())->where('is_accepted', true)->get();
        $rejected = Article::where('user_id', Auth::id())->where('is_accepted', false)->get();

        return view('writer.dashboard', compact('toReview', 'accepted', 'rejected'));
    }
}
