<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AuthorController extends Controller
{
    /**
     * 著者一覧ページ
     */
    public function index()
    {
        $authors = Author::all();
        return view('front.authors.index', compact('authors'));
    }

    /**
     * 著者作成フォーム
     */
    public function create()
    {
        return view('front.authors.create');
    }

    /**
     * 著者の保存処理
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Author::create([
            'name' => $request->name,
        ]);

        return redirect()->route('authors.index')->with('success', '著者を登録しました');
    }
}