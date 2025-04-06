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

    <main class="main">
        <h1>aboutページです。</h1>
        <section class="user-list">
            <h2>ユーザー一覧</h2>
            <ul>
                @foreach ($users as $user)
                    <li>
                        {{ $user->name }}<br>
                        所属企業：{{ $user->company->name ?? '未所属' }}
                    </li>
                @endforeach
            </ul>
        </section>
    </main>

    <footer class="footer">
        <p>フッターです。</p>
    </footer>
</body>

</html>