@extends('layouts.auth')

@section('page.title', 'Work Book/Register')


@section('auth.content')

    <x-card>
        <div class="card-body d-flex justify-content-between">
            <h4 class="m-0">
                {{ __('Register') }}
            </h4>
            <a href="{{ route('login') }}">
                {{ __('Login') }}
            </a>
        </div>
        
        <div class="card-body">
            <x-errors />
            <x-form action="{{ route('register.store') }}" method="POST">
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" autofocus>
                    <x-error name="name" />
                </div>
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                    <x-error name="email" />
                </div>
                <div class="mb-3">
                    <label class="required mb-2">{{ __('Password') }}</label>
                    <input type="password" name="password" value="{{ old('password') }}" class="form-control">
                    <x-error name="password" />
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="agreement" value="1" class="form-check-input" id="agreement">
                            <label class="form-check-label" for="agreement">
                                {{ __('Consent to Processing Personal Data') }}
                            </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    {{ __('Register') }}
                </button>
            </x-form>
        </div>
    </x-card>

@endsection