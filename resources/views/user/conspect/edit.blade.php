@extends('layouts.base.user')

@section('page.title', 'Edit Conspect')


@section('content_user')

    <div class="container text-start">
        <div class="container text-start">
            <a href="{{ route('user.conspects.show', $conspect->id) }}">
                {{ __('Back') }}
            </a>
            <h1 class="m-3 h3 border-bottom">{{ __('Edit Conspect') }}</h1>
        </div>

        <x-post.form :conspect="$conspect" :categories="$categories" titleButton="{{ __('Save') }}" action="{{ route('user.conspects.update', $conspect->id) }}" method="put" />
            
    </div>


    

    
@endsection