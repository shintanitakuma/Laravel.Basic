@extends('front.layouts.master')

@section('title', $title ?? 'ページ')

@section('content')
    <h2>{{ $title ?? 'ページ' }}</h2>
    <p>{{ $content ?? 'ページ内容がありません。' }}</p>
@endsection
