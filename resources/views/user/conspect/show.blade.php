@extends('layouts.base.user')

@section('page.title', $conspect->title)


@section('content_user')

<div class="container text-start">
    <div>
        <a href="{{ route('user.conspects') }}">
            {{ __('Back') }}
        </a>
    </div>
    <div class="d-flex justify-content-between m-4 align-items-center">
        <h1 class="h3 text-start m-0 pb-4 border-bottom">Conspect: {{ $conspect->title }}</h1>
    </div>

    <div class="d-flex justify-content-between m-4 align-items-center">
        <a href="{{ route('user.conspects.edit', $conspect->id) }}">
            <button class="btn btn-primary btn-sm">{{ __('Edit Conspect') }}</button>
        </a>
        <form action="{{ route('user.conspects.delete', $conspect) }}" method="POST">
            @method('DELETE')
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete Conspect') }}</button>
        </form>
    </div>
    <div class="h6">
        {{ __('Category: ') }} {{ $conspect->category->name ?? '' }}
    </div>

    <div class="small text-muted mb-3">
        {{ $conspect->created_at->format('Y-m-d H:i:s') }}
    </div>
    <p>
        {!! nl2br($conspect->content) !!}
    </p>
    
</div>

@endsection