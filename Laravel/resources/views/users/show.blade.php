<h1>{{ $user->name }} ({{ $user->company->name }})</h1>
<h2>著書一覧</h2>
@if($user->books->isEmpty())
    <p>著書はありません。</p>
@else
    <ul>
        @foreach($user->books as $book)
            <li><a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a></li>
        @endforeach
    </ul>
@endif
<form action="{{ route('users.destroy', $user->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">削除</button>
</form>
