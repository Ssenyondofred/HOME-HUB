<?php $__env->startSection('page', 'Sign In'); ?>
<?php $__env->startSection('content'); ?>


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
							<form action="<?php echo e(route('login')); ?>" method="POST" name="login_form">
							<?php echo csrf_field(); ?>

							<div class="row g-4 mt-3">
								<div class="col-12 mt-0">
									<label for="email" class="form-label">Email Address</label>
									<input 
										type="email" 
										id="email" 
										name="email" 
										placeholder="Enter your email address" 
										class="form-control fs--1 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
										value="<?php echo e(old('email')); ?>" 
										required 
										autocomplete="email" 
										autofocus 
									/>
									<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
										<span class="invalid-feedback" role="alert">
											<strong><?php echo e($message); ?></strong>
										</span>
									<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
								</div>

								<div class="col-12">
									<label for="password" class="form-label">Password</label>
									<input 
										type="password" 
										id="password" 
										name="password" 
										placeholder="Enter your password" 
										class="form-control fs--1 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
										required 
										autocomplete="current-password" 
									/>
									<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
										<span class="invalid-feedback" role="alert">
											<strong><?php echo e($message); ?></strong>
										</span>
									<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
								</div>

								<div class="col-12 d-flex justify-content-between align-items-center">
									<div class="form-check check-primary mb-0">
										<input 
											class="form-check-input" 
											type="checkbox" 
											name="remember" 
											id="rememberMe" 
											<?php echo e(old('remember') ? 'checked' : ''); ?> 
										/>
										<label class="form-check-label" for="rememberMe">Remember me</label>
									</div>

									<?php if(Route::has('password.request')): ?>
										<a href="<?php echo e(route('password.request')); ?>" class="fs-sm">Forgot Password?</a>
									<?php endif; ?>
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.noheader', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/auth/login.blade.php ENDPATH**/ ?>