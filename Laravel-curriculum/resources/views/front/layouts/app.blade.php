<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>著書管理</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <div class="header__inner">
          <img src="{{ asset('images/logo.png') }}" alt="practice-logo" class="logo">
            <nav class="nav">
                <ul>
                    <li><a href="{{ route('books.index') }}">一覧</a></li>
                    <li><a href="{{ route('books.create') }}">新規登録</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} 著書管理アプリ
    </footer>
</body>
</html>