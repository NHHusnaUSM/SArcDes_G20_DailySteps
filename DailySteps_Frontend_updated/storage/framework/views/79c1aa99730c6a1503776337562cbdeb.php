


<?php $__env->startSection('title', 'Register | DailySteps'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/authentication/register.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-register-page flex-grow-1 py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7 col-md-9">

                <div class="ds-register-card">

                    
                    <div class="text-center mb-4">

                        <div class="ds-register-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <h1 class="ds-register-title">
                            Create Your Account!
                        </h1>

                        <p class="ds-register-subtitle">
                            Join DailySteps and start your learning journey.
                        </p>

                    </div>


                    
                    <?php if($errors->any()): ?>

                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>

                    <?php endif; ?>


                    <form
                        action="<?php echo e(route('authentication.register.submit')); ?>"
                        method="POST"
                    >

                        <?php echo csrf_field(); ?>


                        
                        <div class="mb-4">

                            <label class="ds-register-label">
                                I am registering as
                            </label>

                            <div class="ds-role-options">

                                <label class="ds-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="learner"
                                        <?php echo e(old('role', 'learner') === 'learner' ? 'checked' : ''); ?>

                                        required
                                    >

                                    <span class="ds-role-content">
                                        <i class="bi bi-emoji-smile"></i>
                                        <strong>Learner</strong>
                                    </span>

                                </label>


                                <label class="ds-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="teacher"
                                        <?php echo e(old('role') === 'teacher' ? 'checked' : ''); ?>

                                    >

                                    <span class="ds-role-content">
                                        <i class="bi bi-person-workspace"></i>
                                        <strong>Teacher</strong>
                                    </span>

                                </label>

                            </div>

                            <?php $__errorArgs = ['role'];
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

                            <label for="name" class="ds-register-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control ds-register-input"
                                placeholder="Enter your full name"
                                value="<?php echo e(old('name')); ?>"
                                autocomplete="name"
                                required
                            >

                            <?php $__errorArgs = ['name'];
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

                            <label for="email" class="ds-register-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control ds-register-input"
                                placeholder="Enter your email"
                                value="<?php echo e(old('email')); ?>"
                                autocomplete="email"
                                required
                            >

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


                        
                        <div class="mb-3" id="teacherSelection">

                            <label for="assigned_teacher_id" class="ds-register-label">
                                Select Your Teacher
                            </label>

                            <select
                                name="assigned_teacher_id"
                                id="assigned_teacher_id"
                                class="form-select ds-register-input"
                            >

                                <option value="">
                                    Choose your teacher
                                </option>

                                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <option
                                        value="<?php echo e($teacher['id']); ?>"
                                        <?php echo e(old('assigned_teacher_id') == $teacher['id'] ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($teacher['name']); ?>

                                    </option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                            <?php if(empty($teachers)): ?>
                                <small class="text-muted">
                                    No registered teachers are available yet.
                                </small>
                            <?php endif; ?>

                            <?php $__errorArgs = ['assigned_teacher_id'];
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


                        
                        <div class="mb-4" id="disabilitySelection">

                            <label class="ds-register-label">
                                Type of Disability
                            </label>

                            <p class="ds-disability-description">
                                Select all that apply. This information is optional.
                            </p>

                            <?php
                                $disabilityOptions = [
                                    'Autism Spectrum Disorder (ASD)',
                                    'Visual Impairment',
                                    'Hearing Impairment',
                                    'Physical Disability',
                                    'Intellectual Disability',
                                    'Speech and Language Disability',
                                    'Multiple Disabilities',
                                    'Other',
                                    'Prefer not to disclose'
                                ];
                            ?>

                            <div class="ds-disability-options">

                                <?php $__currentLoopData = $disabilityOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <label class="ds-disability-option">

                                        <input
                                            type="checkbox"
                                            name="disability_types[]"
                                            value="<?php echo e($disability); ?>"
                                            <?php echo e(in_array($disability, old('disability_types', [])) ? 'checked' : ''); ?>

                                        >

                                        <span><?php echo e($disability); ?></span>

                                    </label>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>

                            <?php $__errorArgs = ['disability_types'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <?php $__errorArgs = ['disability_types.*'];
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

                            <label for="password" class="ds-register-label">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control ds-register-input"
                                placeholder="Minimum 8 characters"
                                autocomplete="new-password"
                                required
                            >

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


                        
                        <div class="mb-4">

                            <label for="password_confirmation" class="ds-register-label">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control ds-register-input"
                                placeholder="Re-enter your password"
                                autocomplete="new-password"
                                required
                            >

                        </div>


                        
                        <button type="submit" class="ds-register-button w-100">

                            Create Account

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>


                    
                    <div class="ds-register-login text-center mt-4">

                        Already have an account?

                        <a href="<?php echo e(route('authentication.login')); ?>">
                            Login here
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('assets/js/authentication/register.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/authentication/register/index.blade.php ENDPATH**/ ?>