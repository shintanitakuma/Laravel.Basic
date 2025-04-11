{{--
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>Aboutページ</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <img src="{{ asset('images/logo.png') }}" alt="practice-logo" class="logo">
            <nav class="nav">
                <ul>
                    <li><a href="{{ url('/') }}">home</a></li>
                    <li><a href="{{ url('/about') }}">about</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <footer class="footer">
        <p>フッターです。</p>
    </footer>
</body>

</html> --}}

@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section class="section">
            <h2>aboutページです。</h2>

            <h3>ユーザー一覧</h3>
            <ul>
                @foreach ($users as $user)
                    <li>
                        <p>{{ $user->name }}</p>
                        <p>所属企業：{{ $user->company->name ?? '未所属' }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    </main>
@endsection