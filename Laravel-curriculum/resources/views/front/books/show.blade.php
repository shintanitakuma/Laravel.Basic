@extends('front.layouts.app')

@section('content')
  <main class="main">
    <section>
      <h1>著書詳細ページです。</h1>

      <div class="action-links">
        <a href="{{ route('books.edit', $book->id) }}" class="edit-link">編集</a>

        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');" style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="delete-button">削除</button>
        </form>

        <a href="{{ route('books.index') }}" class="back-link">← 一覧に戻る</a>
      </div>

      <div class="book-details">
        <p><strong>著書名:</strong> {{ $book->title }}</p>
        <p><strong>著者名:</strong> {{ $book->author->name }}</p>
        <p><strong>コメント:</strong> {{ $book->comment }}</p>
      </div>
    </section>
  </main>
@endsection