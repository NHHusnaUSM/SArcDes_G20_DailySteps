


<?php $__env->startSection('title', 'Login | DailySteps'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/authentication/login.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-login-page flex-grow-1 d-flex align-items-center py-5">

    <div class="container">

        <div class="row justify-content-center align-items-center g-5">

            
            <div class="col-lg-5 text-center text-lg-start">

                <div class="ds-login-mascot mb-3">
                    <img
                        src="<?php echo e(asset('assets/images/robot/robot-welcome.png')); ?>"
                        alt="DailySteps friendly robot"
                        onerror="this.style.display='none'"
                    >
                </div>

                <h1 class="ds-login-welcome">
                    Welcome to <span>DailySteps!</span>
                </h1>

                <p class="ds-login-description">
                    Hiiii! Let's continue our learning journey together!
                </p>

                <div class="ds-login-decoration">
                    <i class="bi bi-stars"></i>
                    <span>Learn at your own pace, one step at a time.</span>
                </div>

            </div>


            
            <div class="col-lg-5 col-md-8">

                <div class="ds-login-card">

                    <div class="text-center mb-4">

                        <div class="ds-login-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h2 class="ds-login-title">Login</h2>

                        <p class="ds-login-subtitle">
                            Enter your account details to get started.
                        </p>

                    </div>


                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>


                    
                    <form
                        action="<?php echo e(route('authentication.login.submit')); ?>"
                        method="POST"
                    >

                        <?php echo csrf_field(); ?>

                        
                        <div class="mb-3">

                            <label for="email" class="ds-login-label">
                                Email Address
                            </label>

                            <div class="ds-login-input-wrapper">

                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="<?php echo e(old('email')); ?>"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>


                        
                        <div class="mb-3">

                            <label for="password" class="ds-login-label">
                                Password
                            </label>

                            <div class="ds-login-input-wrapper">

                                <i class="bi bi-lock"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="ds-password-toggle"
                                    id="togglePassword"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>


                        
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <label class="ds-remember-label">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                >
                                Remember me
                            </label>

                        </div>


                        
                        <button type="submit" class="ds-login-button w-100">

                            Login

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>


                    
                    <div class="ds-login-register text-center mt-4">

                        Don't have an account?

                        <a href="<?php echo e(route('authentication.register')); ?>">
                            Register here
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('assets/js/authentication/login.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/authentication/login/index.blade.php ENDPATH**/ ?>