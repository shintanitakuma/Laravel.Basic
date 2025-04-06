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

    <main class="main">
        <h1>トップページです。</h1>
        <section class="company-list">
            <h2>企業一覧</h2>
            <ul>
                <li>株式会社AAA</li>
                <li>株式会社BBB</li>
                <li>株式会社CCC</li>
            </ul>
        </section>
    </main>

    <footer class="footer">
        <p>フッターです。</p>
    </footer>
</body>
</html>
