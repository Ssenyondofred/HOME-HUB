@extends('layouts.noheader')
@section('page', 'New Password')
@section('content')

<div class="auth-wrapper">
    <div class="container min-vh-100 py-10 d-flex align-items-center">
        <div class="w-100">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    
                    <div class="card mb-0">
                        <div class="p-sm-8 px-md-10 card-body">
                            <h4 class="mb-2 text-gradient fw-bold text-center">Create New Password</h4>
                            <p class="mb-7 text-center text-muted">
                                Enter your new password below to regain access to your {{ env('APP_FULL_NAME') }} account.
                            </p>

                            <form action="{{ route('password.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">

                                <div class="row g-4 mt-3">
                                    <div class="col-12">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input 
                                            type="email" 
                                            id="email" 
                                            name="email" 
                                            placeholder="Enter your email address" 
                                            class="form-control fs--1 @error('email') is-invalid @enderror" 
                                            value="{{ $email ?? old('email') }}" 
                                            required 
											readonly
                                            autocomplete="email" 
                                            autofocus 
                                        />
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="password" class="form-label">New Password</label>
                                        <input 
                                            type="password" 
                                            id="password" 
                                            name="password" 
                                            placeholder="Enter new password" 
                                            class="form-control fs--1 @error('password') is-invalid @enderror" 
                                            required 
                                            autocomplete="new-password" 
                                        />
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                                        <input 
                                            type="password" 
                                            id="password_confirmation" 
                                            name="password_confirmation" 
                                            placeholder="Confirm new password" 
                                            class="form-control fs--1 @error('password_confirmation') is-invalid @enderror" 
                                            required 
                                            autocomplete="new-password" 
                                        />
                                        @error('password_confirmation')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary w-100">
                                            Reset Password
                                        </button>
                                    </div>

                                    <div class="col-12 d-flex justify-content-center">
                                        <a href="{{ route('login') }}" class="fs-sm text-muted">
                                            ← Back to Sign In
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection