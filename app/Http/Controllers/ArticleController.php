<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Requests\ArticleRequest;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $articles = Article::all();

        return view('article.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('article.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {

        $img = 'public/img/default.jpg';

        if ($request->file('img')) {

            $img = $request->file('img')->store('img', 'public');

        }

        //
        Article::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'body' => $request->body,
            'img' => $img,
        ]);

        return redirect()->back()->with('message', 'Articolo salvato correttamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        //
        return view('article.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        //
        return view('article.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ArticleRequest $request, Article $article)
    {
        //
        $img = $article->img;
        
        if ($request->file('img')) {
        
            $img = $request->file('img')->store('img', 'public');
            
        }
        
        //
        $article->updateOrFail([
        'title' => $request->title,
        'subtitle' => $request->subtitle,
        'body' => $request->body,
        'img' => $img,
        ]);
        
        return redirect()->route('article.show', $article)->with('message', 'Articolo aggiornato correttamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        //
        $article->deleteOrFail();

        return redirect()->route('article.index')->with('message', 'Articolo eliminato correttamente');
    }
}
