@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section>
            <h1>ユーザー詳細ページです。</h1>

            <h2>ユーザー詳細</h2>
            <p>{{ $user->name }}</p>
            <p>所属企業：{{ $user->company->name }}</p>

            <!-- 削除ボタン -->
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">削除</button>
            </form>

            <h2>著書一覧</h2>
            @if($user->books->isEmpty())
                <p>著書はありません。</p>
            @else
                @foreach($user->books as $book)
                    <div>
                        <a href="#">{{ $book->title }}</a><br>
                        コメント：{{ $book->comment }}
                    </div>
                @endforeach
            @endif
        </section>
    </main>
@endsection