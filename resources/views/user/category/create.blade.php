@extends('layouts.base.user')

@section('page.title', 'Add Category')


@section('content_user')

    <div class="container text-start">
        <div class="container text-start">
            <a href="{{ route('user.category') }}">
                {{ __('Back') }}
            </a>
            <h1 class="m-3 h3 border-bottom">{{ __('Add Category') }}</h1>
        </div>
        <form action="{{ route('user.category.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="required mb-2">{{ __('Category Title') }}</label>
                <x-input name="name" value="{{ $category->name ?? '' }}" autofocus />
            </div>
        
            <button type="submit" class="btn btn-primary mt-3">{{ __('Add New Category') }}</button>
      </form>
    </div>

    


    

    
@endsection