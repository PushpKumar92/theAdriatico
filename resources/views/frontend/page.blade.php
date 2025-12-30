@extends('layouts.main')

@section('meta_title', $page->meta_title ?? 'Default Title')
@section('meta_description', $page->meta_description ?? 'Default description...')
@section('meta_keywords', $page->meta_keywords ?? 'default, keywords')

@section('meta_tags')
{!! $page->meta_tags ?? '' !!}
@endsection

@section('content')
<div class="container py-5">
    <h1>{{ $page->title }}</h1>
    <div>{!! $page->content !!}</div>
</div>
@endsection