<?php
    // Get the currently logged-in user
    $authUser = session('auth_user');

    // Determine the user's role
    $userRole = $authUser['role'] ?? null;

    // Set the appropriate home page
    if ($userRole === 'teacher') {
        $homeRoute = route('performance.students');
    } elseif ($userRole === 'learner') {
        $homeRoute = route('activity.dashboard');
    } else {
        $homeRoute = route('authentication.login');
    }

    // Determine whether the current page is the user's home page
    $isHomePage = (
        ($userRole === 'teacher' && request()->routeIs('performance.students'))
        ||
        ($userRole === 'learner' && request()->routeIs('activity.dashboard'))
    );

    // Check whether the user is logged in
    $isLoggedIn = !empty($authUser);
?>

<nav class="navbar ds-navbar">

    <div class="container d-flex align-items-center justify-content-between">

        
        <a class="navbar-brand ds-brand d-inline-flex align-items-center gap-2 text-decoration-none"
           href="<?php echo e($homeRoute); ?>">

            <span class="ds-brand-badge">
                <i class="bi bi-sun-fill"></i>
            </span>

            <span>DailySteps</span>

        </a>


        
        <div class="d-inline-flex align-items-center gap-2">

            
            <?php if($isLoggedIn && !$isHomePage): ?>

                <button type="button"
                        class="ds-icon-btn ds-back-btn"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='<?php echo e($homeRoute); ?>'; }"
                        aria-label="Back"
                        title="Back">

                    <svg class="ds-back-chevron"
                         viewBox="0 0 28 28"
                         fill="none"
                         aria-hidden="true">

                        <path d="M21 3L11 3L3 14L11 25L21 25L12 14L21 3Z"
                              fill="#164E63"
                              stroke="#3B3226"
                              stroke-width="2"
                              stroke-linejoin="round" />

                    </svg>

                </button>

            <?php endif; ?>


            
            <?php if($isLoggedIn): ?>

                <a class="ds-icon-btn ds-home-btn"
                   href="<?php echo e($homeRoute); ?>"
                   aria-label="Home"
                   title="<?php echo e($userRole === 'teacher' ? 'Student List' : 'Home'); ?>">

                    <i class="bi bi-house-door-fill"></i>

                </a>


                
                <button type="button"
                        class="ds-icon-btn ds-logout-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#logoutConfirmationModal"
                        aria-label="Logout"
                        title="Logout">

                    <i class="bi bi-box-arrow-right"></i>

                </button>

            <?php endif; ?>

        </div>

    </div>

</nav>




<?php if($isLoggedIn): ?>

    <div class="modal fade ds-logout-modal"
         id="logoutConfirmationModal"
         tabindex="-1"
         aria-labelledby="logoutModalTitle"
         aria-describedby="logoutModalDescription"
         aria-hidden="true"
         data-bs-backdrop="static"
         data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content ds-logout-modal-content">

                
                <div class="modal-body text-center p-4 p-md-5">

                    
                    <div class="ds-logout-illustration mb-3">
                        <i class="bi bi-emoji-smile-fill"></i>
                    </div>


                    
                    <h2 class="ds-logout-title"
                        id="logoutModalTitle">

                        Going somewhere?

                    </h2>


                    
                    <p class="ds-logout-description"
                       id="logoutModalDescription">

                        Do you want to leave DailySteps?

                    </p>


                    <p class="ds-logout-reminder">
                        Your learning progress is safe!
                    </p>


                    
                    <button type="button"
                            class="btn ds-stay-btn w-100 mt-3"
                            data-bs-dismiss="modal">

                        <i class="bi bi-heart-fill me-2"></i>
                        Stay and Continue!

                    </button>


                    
                    <form action="<?php echo e(route('authentication.logout')); ?>"
                          method="POST"
                          class="mt-3">

                        <?php echo csrf_field(); ?>

                        <button type="submit"
                                class="btn ds-confirm-logout-btn w-100">

                            Yes, Log Out

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

<?php endif; ?>
<?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/layouts/header.blade.php ENDPATH**/ ?>