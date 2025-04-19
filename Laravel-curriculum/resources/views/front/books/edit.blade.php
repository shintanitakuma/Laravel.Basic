@extends('front.layouts.app')

@section('content')
  <main class="main">
    <section>
      <h1>著書編集ページです。</h1>

      @if ($errors->any())
        <div class="error-messages">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">著書名</label>
        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" placeholder="タイトルを入力してください">

        <label for="author_id">著者名</label>
        <select name="author_id" id="author_id">
          @foreach ($authors as $author)
            <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
              {{ $author->name }}
            </option>
          @endforeach
        </select>

        <label for="comment">コメント</label>
        <textarea name="comment" id="comment" rows="5" placeholder="本文を入力してください">{{ old('comment', $book->comment) }}</textarea>

        <button type="submit">更新</button>
        <a href="{{ route('books.show', $book->id) }}" class="button cancel">キャンセル</a>
      </form>
    </section>
  </main>
@endsection