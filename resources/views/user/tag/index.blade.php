@extends('layouts.base.user')

@section('page.title', 'Tags')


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
        <h1 class="h3 text-start m-0">{{ __('Tags') }}</h1>
        <a href="{{ route('user.tags.create') }}">
            <button class="btn btn-primary btn-sm">{{ __('Add New Tag') }}</button>
        </a>
    </div>

    @if(empty($tags))
        {{ __('No one tag') }}
    @else
        
        <div class="container mt-5">
            <div class="d-flex">
                @foreach ($tags as $tag)
                <div class="hover-buttons">
                  <!-- Основная кнопка -->
                    <button type="button" class="btn btn-light m-2">{{ $tag->name }}</button>
                  <!-- Группа кнопок, которая появится при наведении -->
                    <div class="btn-group">
                    <!-- Дополнительные кнопки -->
                        <a class="btn btn-success" href="#" role="button">{{ __('Edit') }}</a>
                        <a class="btn btn-danger" href="#" role="button">{{ __('Delete') }}</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
    @endif

</section>



@endsection