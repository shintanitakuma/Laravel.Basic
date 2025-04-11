@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section>
            <h1>著書一覧ページです。</h1>

            <h2>著書一覧</h2>

            @if ($books->isEmpty())
                <p>著書はありません。</p>
            @else
                @foreach ($books as $book)
                    <div class="book-item" style="margin-bottom: 1.5em;">
                        <a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a><br>
                        著者：{{ $book->author->name }}<br>
                        コメント：{{ $book->comment }}
                    </div>
                @endforeach
            @endif
        </section>
    </main>
@endsection