<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Laravel Site')</title>
</head>
<body>
    @include('front.partials.header')

    <main>
        @yield('content')
    </main>

    @include('front.partials.footer')
</body>
</html>
