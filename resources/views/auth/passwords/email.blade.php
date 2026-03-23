@extends('layouts.noheader')
@section('page', 'Password Reset')
@section('content')

<div class="auth-wrapper">
    <div class="container min-vh-100 py-10 d-flex align-items-center">
        <div class="w-100">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    
                    <div class="card mb-0">
                        <div class="p-sm-8 px-md-10 card-body">
                            <h4 class="mb-2 text-gradient fw-bold text-center">Password Reset</h4>
                            <p class="mb-7 text-center text-muted">
                                Enter your email and {{ env('APP_FULL_NAME') }} will send you a password recovery link.
                            </p>

                            <form action="{{ route('password.email') }}" method="POST">
                                @csrf

                                <div class="row g-4 mt-3">
                                    <div class="col-12">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input 
                                            type="email" 
                                            id="email" 
                                            name="email" 
                                            placeholder="Enter your email address" 
                                            class="form-control fs--1 @error('email') is-invalid @enderror" 
                                            value="{{ old('email') }}" 
                                            required 
                                            autocomplete="email" 
                                            autofocus 
                                        />
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 mt-4">
                                        @if (session('status'))
                                            <div class="alert alert-success" role="alert">
                                                {{ session('status') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-12 d-flex justify-content-between align-items-center">
                                        <a href="{{ route('login') }}" class="fs-sm text-muted">
                                            ← Back to Sign In
                                        </a>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary w-100">
                                            Send Password Reset Link
                                        </button>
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