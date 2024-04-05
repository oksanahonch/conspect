@extends('layouts.base.user')

@section('page.title', 'Add Tag')


@section('content_user')

    <div class="container text-start">
        <div class="container text-start">
            <a href="{{ route('user.tags') }}">
                {{ __('Back') }}
            </a>
            <h1 class="m-3 h3 border-bottom">{{ __('Add Tag') }}</h1>
        </div>
        <form action="{{ route('user.tags.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="required mb-2">{{ __('Tag Title') }}</label>
                <x-input name="name" value="{{ $tag->name ?? '' }}" autofocus />
            </div>
        
            <button type="submit" class="btn btn-primary mt-3">{{ __('Add New Tag') }}</button>
      </form>
    </div>

    


    

    
@endsection