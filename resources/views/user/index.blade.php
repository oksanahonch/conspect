@extends('layouts.base.user')

@section('page.title', 'Work Book/Home/User')


@section('content_user')

<div class="text-center">
    <h1 class="h2 text-primary"> {{ __('Welcome ') . $user->name }} </h1>
</div>

@endsection