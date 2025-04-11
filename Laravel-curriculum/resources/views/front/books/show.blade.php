@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section>
            <h1>著書詳細ページ</h1>

            <h2>{{ $book->title }}</h2>
            <p>著者：
                {{ $book->author->name ?? '著者情報なし' }}
            </p>
            <p>コメント：{{ $book->comment }}</p>

            <a href="{{ route('books.index') }}">← 著書一覧へ戻る</a>
        </section>
    </main>
@endsection