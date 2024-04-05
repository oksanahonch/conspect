
@extends('layouts.base.user')

@section('page.title', 'Add Conspect')


@section('content_user')

    <div class="container text-start">
        <div class="container text-start">
            <a href="{{ route('user.conspects') }}">
                {{ __('Back') }}
            </a>
            <h1 class="m-3 h3 border-bottom">{{ __('Add Conspect') }}</h1>
        </div>
        <x-post.form :categories="$categories" action="{{ route('user.conspects.store') }}" method="post" titleButton="{{ __('Add Conspect') }}" />
    </div>


    

    
@endsection
