<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $adminRequests   = User::where('is_admin', null)->get();
        $revisorRequests = User::where('is_revisor', null)->get();
        $writerRequests  = User::where('is_writer', null)->get();
        $tags            = Tag::all();
        $categories      = Category::all();

        return view('admin.dashboard', compact('adminRequests', 'revisorRequests', 'writerRequests', 'tags', 'categories'));
    }

    public function acceptAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'Utente promosso ad Admin!');
    }

    public function acceptRevisor(User $user)
    {
        $user->is_revisor = true;
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'Utente promosso a Revisor!');
    }

    public function acceptWriter(User $user)
    {
        $user->is_writer = true;
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'Utente promosso a Writer!');
    }

    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate(['name' => 'required|unique:tags,name,' . $tag->id]);
        $tag->update(['name' => strtolower($request->name)]);
        return redirect()->back()->with('success', 'Tag aggiornato correttamente');
    }

    public function destroyTag(Tag $tag)
    {
        $tag->articles()->detach();
        $tag->delete();
        return redirect()->back()->with('success', 'Tag eliminato correttamente');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|unique:categories,name,' . $category->id]);
        $category->update(['name' => strtolower($request->name)]);
        return redirect()->back()->with('success', 'Categoria aggiornata correttamente');
    }

    public function destroyCategory(Category $category)
    {
        $category->articles()->update(['category_id' => null]);
        $category->delete();
        return redirect()->back()->with('success', 'Categoria eliminata correttamente');
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories,name']);
        Category::create(['name' => strtolower($request->name)]);
        return redirect()->back()->with('success', 'Categoria inserita correttamente');
    }
}
