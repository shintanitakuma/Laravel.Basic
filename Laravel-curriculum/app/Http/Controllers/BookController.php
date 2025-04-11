<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    /**
     * 著書一覧ページ
     */
    public function index()
    {
        $books = Book::with('author')->get(); // 著者情報も取得
        return view('front.books.index', compact('books'));
    }

    /**
     * 著書詳細ページ
     */
    public function show(Book $book)
    {
        return view('front.books.show', compact('book'));
    }

    /**
     * 著書削除処理（DELETE /books/{book}）
     */
    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', '著書を削除しました');
    }
}
