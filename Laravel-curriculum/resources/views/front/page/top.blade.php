@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section>
            <h1>トップページです。</h1>

            <h2>一覧ページ</h2>
            <ul class="link-list">
                <li><a href="{{ route('users.index') }}">ユーザー</a></li>
                <li><a href="{{ route('books.index') }}">著書</a></li>
            </ul>
        </section>
    </main>
@endsection