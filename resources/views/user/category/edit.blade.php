@extends('layouts.base.user')

@section('page.title', 'Category')


@section('content_user')

<style>
    .hover-buttons .btn-group {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    .hover-buttons:hover .btn-group {
      opacity: 1;
      visibility: visible;
    }
</style>

<section class="container">
    <div class="d-flex justify-content-between m-4 align-items-center">
        <h1 class="h3 text-start m-0">{{ __('Categories') }}</h1>
        <a href="{{ route('user.category.create') }}">
            <button class="btn btn-primary btn-sm">{{ __('Add New Category') }}</button>
        </a>
    </div>

    @if(empty($categories))
        {{ __('No one category') }}
    @else
        
        <div class="container mt-5">
            <div class="d-flex">
                @foreach ($categories as $category)
                <div class="hover-buttons">
                  <!-- Основная кнопка -->
                    <button type="button" class="btn btn-light m-2">{{ $category->name }}</button>
                  <!-- Группа кнопок, которая появится при наведении -->
                    <div class="btn-group">
                    <!-- Дополнительные кнопки -->
                        <a class="btn btn-sm btn-success" href="{{ route('user.category.create') }}" role="button">{{ __('Edit') }}</a>
                        <a class="btn btn-sm btn-danger" href="{{ route('user.category.create') }}" role="button">{{ __('Delete') }}</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
    @endif

</section>



@endsection