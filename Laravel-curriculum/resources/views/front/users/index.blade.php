@extends('front.layouts.front')

@section('content')
    <main class="main">
        <section>
            <h1>ユーザー一覧ページです。</h1>

            <h2>ユーザー一覧</h2>

            @if ($users->isEmpty())
                <p>ユーザーは登録されていません。</p>
            @else
                @foreach ($users as $user)
                    <div class="user-item" style="margin-bottom: 1.5em;">
                        <a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a><br>
                        所属会社：{{ $user->company->name ?? '未登録' }}<br>
                        著書数：{{ $user->books->count() }}
                    </div>
                @endforeach
            @endif
        </section>
    </main>
@endsection