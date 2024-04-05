@extends('layouts.auth')

@section('page.title', 'Work Book/Login')


@section('auth.content')

    <x-card>
        <div class="card-body d-flex justify-content-between">
            <h4 class="m-0">
                {{ __('Login') }}
            </h4>
            <a href="{{ route('register') }}">
                {{ __('Register') }}
            </a>
        </div>

        <div class="card-body">
            <x-form action="{{ route('login.store') }}" method="POST">
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" autofocus>
                    <x-errors />
                </div>
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Password') }}</label>
                    <input type="password" name="password" value="{{ old('password') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    {{ __('Sign In') }}
                </button>
            </x-form>
        </div>
    </x-card>

@endsection



