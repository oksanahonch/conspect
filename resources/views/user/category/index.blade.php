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
    .categories-list-container {
        max-height: 400px;
        overflow-y: auto;
    }

</style>

<section class="container">
    <div class="d-flex justify-content-between m-4 align-items-center">
        <h1 class="h3 text-start m-0">{{ __('Categories') }}</h1>
        <a href="{{ route('user.category.create') }}">
            <button class="btn btn-primary btn-sm">{{ __('Add New Category') }}</button>
        </a>
    </div>

    {{-- @if(empty($categories))
        {{ __('No one category') }}
    @else --}}

        <div class="container mt-5">
            <div class="d-flex flex-row flex-wrap justify-content-start row-gap-4 column-gap-3 categories-list-container">
                @foreach ($categories as $category)
                <div class="hover-buttons d-flex flex-column">
                  <!-- Основная кнопка -->
                    <button type="button" class="btn btn-light m-2">{{ $category->name }}</button>
                  <!-- Группа кнопок, которая появится при наведении -->
                    <div class="btn-group">
                    <!-- Дополнительные кнопки -->
                        <a class="btn btn-sm btn-success" href="{{ route('user.category.edit', $category) }}" role="button">{{ __('Edit') }}</a>
                        <a class="btn btn-sm btn-danger" href="{{ route('user.category.delete', $category) }}" role="button">{{ __('Delete') }}</a>
                    </div>
                </div>
                @endforeach
                @foreach ($categories as $category)
                <div class="hover-buttons d-flex flex-column">
                  <!-- Основная кнопка -->
                    <button type="button" class="btn btn-light m-2">{{ $category->name }}</button>
                  <!-- Группа кнопок, которая появится при наведении -->
                    <div class="btn-group">
                    <!-- Дополнительные кнопки -->
                        <a class="btn btn-sm btn-success" href="{{ route('user.category.edit', $category) }}" role="button">{{ __('Edit') }}</a>
                        <a class="btn btn-sm btn-danger" href="{{ route('user.category.delete', $category) }}" role="button">{{ __('Delete') }}</a>
                    </div>
                </div>
                @endforeach
                @foreach ($categories as $category)
                <div class="hover-buttons d-flex flex-column">
                  <!-- Основная кнопка -->
                    <button type="button" class="btn btn-light m-2">{{ $category->name }}</button>
                  <!-- Группа кнопок, которая появится при наведении -->
                    <div class="btn-group">
                    <!-- Дополнительные кнопки -->
                        <a class="btn btn-sm btn-success" href="{{ route('user.category.edit', $category) }}" role="button">{{ __('Edit') }}</a>
                        <a class="btn btn-sm btn-danger" href="{{ route('user.category.delete', $category) }}" role="button">{{ __('Delete') }}</a>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>

        @if(isset($categoryToEdit))
        <hr>

        <div class="container text-start">
            <div class="container text-start">
                <h1 class="m-3 h4">{{ __('Edit Category') }}</h1>
            </div>
            <form action="{{ route('user.category.update', $categoryToEdit) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Category Title') }}</label>
                    <x-input name="name" value="{{ $categoryToEdit->name ?? '' }}" autofocus />
                </div>
            
                <button type="submit" class="btn btn-sm btn-success mt-3">{{ __('Edit Category') }}</button>
                <a class="btn btn-sm btn-danger mt-3 ms-3" href="{{ route('user.category') }}" role="button">{{ __('Cancel') }}</a>
          </form>
        </div>


        @endif
        
    {{-- @endif --}}

</section>



@endsection