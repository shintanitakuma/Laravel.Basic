<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    // 著書一覧
    public function index()
    {
        $books = Book::with('author')->get();
        return view('front.books.index', compact('books'));
    }

    // 著書詳細
    public function show(Book $book)
    {
        return view('front.books.show', compact('book'));
    }

    // 著書登録フォーム
    public function create()
    {
        $authors = Author::all();
        return view('front.books.create', compact('authors'));
    }

    // 著書登録処理
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'comment' => 'nullable|string',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', '著書を登録しました');
    }

    // 編集フォーム
    public function edit(Book $book)
    {
        $authors = Author::all();
        return view('front.books.edit', compact('book', 'authors'));
    }

    // 更新処理
    public function update(Request $request, Book $book): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'comment' => 'nullable|string',
        ]);

        $book->update($request->all());

        return redirect()->route('books.show', $book)->with('success', '著書を更新しました');
    }

    // 削除処理
    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', '著書を削除しました');
    }
}