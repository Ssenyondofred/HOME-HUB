@extends('layouts.noheader')
@section('page', 'Sign In')
@section('content')


<div class="auth-wrapper">
	<div class="container min-vh-100 py-10 d-flex align-items-center">
		<div class="w-100">
			<div class="row justify-content-center">
				<div class="col-12 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
					
					<div class="card mb-0">
						<div class="p-sm-8 px-md-10 card-body">
							<h4 class="mb-2 text-gradient fw-bold text-centerS">Welcome Back!</h4>
							<p class="mb-7 text-centers text-muted">Sign Into Your HOMEHUB Account to continue</p>
							<!-- Social login buttons -->
							<form action="{{ route('login') }}" method="POST" name="login_form">
							@csrf

							<div class="row g-4 mt-3">
								<div class="col-12 mt-0">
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

								<div class="col-12">
									<label for="password" class="form-label">Password</label>
									<input 
										type="password" 
										id="password" 
										name="password" 
										placeholder="Enter your password" 
										class="form-control fs--1 @error('password') is-invalid @enderror" 
										required 
										autocomplete="current-password" 
									/>
									@error('password')
										<span class="invalid-feedback" role="alert">
											<strong>{{ $message }}</strong>
										</span>
									@enderror
								</div>

								<div class="col-12 d-flex justify-content-between align-items-center">
									<div class="form-check check-primary mb-0">
										<input 
											class="form-check-input" 
											type="checkbox" 
											name="remember" 
											id="rememberMe" 
											{{ old('remember') ? 'checked' : '' }} 
										/>
										<label class="form-check-label" for="rememberMe">Remember me</label>
									</div>

									@if (Route::has('password.request'))
										<a href="{{ route('password.request') }}" class="fs-sm">Forgot Password?</a>
									@endif
								</div>

								<div class="col-12 mt-4">
									<button type="submit" class="btn btn-primary w-100">Sign In</button>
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