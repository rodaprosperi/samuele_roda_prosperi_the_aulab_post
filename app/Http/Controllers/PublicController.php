<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Mail\CareerRequestMail;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PublicController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['homepage']),
        ];
    }

    public function homepage()
    {
        $articles = Article::where('is_accepted', true)->orderBy('created_at', 'desc')->take(4)->get();
        return view('homepage', compact('articles'));
    }

    public function careers()
    {
        return view('careers');
    }

    public function careersSubmit(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $user = Auth::user();
        $role = $request->role;
        $message = $request->message;
        $data = compact('user', 'role', 'message');

        //Mail::to('admin@aulabpost.it')->send(new CareerRequestMail($data));

        switch ($role) {
            case 'admin':
                $user->is_admin = null;
                break;
            case 'revisor':
                $user->is_revisor = null;
                break;
            case 'writer':
                $user->is_writer = null;
                break;
        }

        $user->save();

        return redirect()->route('homepage')->with('success', 'Richiesta inviata con successo!');
    }
}
