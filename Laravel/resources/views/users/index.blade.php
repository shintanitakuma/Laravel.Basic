@foreach($users as $user)
    <p>{{ $user->name }} ({{ $user->company->name }}) - 著書数: {{ $user->books_count }}</p>
    <a href="{{ route('users.show', $user->id) }}">詳細</a>
@endforeach
