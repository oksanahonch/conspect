@extends('layouts.base.user')

@section('page.title', 'Conspects')


@section('content_user')

<section class="container">
    <div class="d-flex justify-content-between m-4 align-items-center">
        <h1 class="h3 text-start m-0">{{ __('User Conspects') }}</h1>
        <a href="{{ route('user.conspects.create') }}">
            <button class="btn btn-primary btn-sm">Add New Conspect</button>
        </a>
    </div>

    @include('user.conspect.filter')

    @if(empty($conspects))
        {{ __('No conspects') }}
    @else
        <div class="d-flex flex-column row-gap-2">
        @foreach ($conspects as $conspect)
            <div class="card text-start p-3">
                <div>
                    <h2 class="h6">
                        <a href="{{ route('user.conspects.show', $conspect->id)}}">
                            {{ $conspect->title }}
                        </a>
                    </h2>
                    <div class="h6">
                        {{ __('Category: ') }} {{ $conspect->category->name ?? '' }}
                    </div>
                </div>
                <div class="mb-3">
                    {!! nl2br($conspect->content) !!}
                </div>
                <div class="small text-muted">
                    {{ $conspect->created_at->format('d.m.Y H:i:s') }}
                </div>
                
            </div>
        @endforeach
        </div>
        <div class="mt-3">
            {{ $conspects->links() }}
        </div>
    @endif

</section>



@endsection