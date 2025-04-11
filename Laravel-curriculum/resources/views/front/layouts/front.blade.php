<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>トップページ</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <img src="{{ asset('images/logo.png') }}" alt="practice-logo" class="logo">
            <nav class="nav">
                <ul>
                    <li><a href="/">home</a></li>
                    <li><a href="/about">about</a></li>
                </ul>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
        <p>フッターです。</p>
    </footer>
</body>
</html>