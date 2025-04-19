@extends('front.layouts.app')

@section('content')
  <main class="main">
    <section>
      <h1>著書一覧ページです。</h1>

      {{-- 新規登録ページへのリンク --}}
      <p>
        <a href="{{ route('books.create') }}" class="button new">新規登録</a>
      </p>

      <h1>著書詳細ページです。</h1>

      {{-- 一覧ページへのリンク --}}
      <p>
        <a href="{{ route('books.index') }}" class="button new">一覧</a>
      </p>

      {{-- 著書一覧 --}}
      @if ($books->isEmpty())
        <p>著書はまだ登録されていません。</p>
      @else
        <ul class="book-list">
          @foreach ($books as $book)
            <li>
              <a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a><br>
              著者: {{ $book->author->name }}<br>
              コメント: {{ Str::limit($book->comment, 50) }}
            </li>
          @endforeach
        </ul>
      @endif
    </section>
  </main>
@endsection