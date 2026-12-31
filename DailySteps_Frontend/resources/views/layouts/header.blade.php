<nav class="navbar ds-navbar">

    <div class="container d-flex align-items-center justify-content-between">

        {{-- Brand Logo (No Box) --}}
        <a class="navbar-brand ds-brand d-inline-flex align-items-center gap-2 text-decoration-none"
           href="{{ route('activity.dashboard') }}">
            <span class="ds-brand-badge">
                <i class="bi bi-sun-fill"></i>
            </span>
            <span>DailySteps</span>
        </a>

        {{-- Right Icon Buttons: Back Chevron (hidden on Dashboard) & Home --}}
        <div class="d-inline-flex align-items-center gap-2">

            @unless (request()->routeIs('activity.dashboard'))
                {{-- Chunky Left Chevron Back Button --}}
                <button type="button"
                        class="ds-icon-btn ds-back-btn"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ route('activity.dashboard') }}'; }"
                        aria-label="Back"
                        title="Back">
                    <svg class="ds-back-chevron" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path d="M21 3L11 3L3 14L11 25L21 25L12 14L21 3Z"
                              fill="#164E63"
                              stroke="#3B3226"
                              stroke-width="2"
                              stroke-linejoin="round" />
                    </svg>
                </button>
            @endunless

            {{-- Glossy 3D Bubble Home Icon Button --}}
            <a class="ds-icon-btn ds-home-btn"
               href="{{ route('activity.dashboard') }}"
               aria-label="Home"
               title="Home">
                <i class="bi bi-house-door-fill"></i>
            </a>

        </div>

    </div>

</nav>

<style>
    .ds-navbar {
        height: 70px;
        background-color: rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 2px solid rgba(255, 255, 255, 0.75);
        padding: 8px 0;
    }

    /* Clean Brand (No Pill Box) */
    .ds-brand {
        font-weight: 900;
        font-size: 1.3rem;
        color: var(--ds-text-dark, #3B3226);
        letter-spacing: -0.01em;
        padding: 4px 0;
        background: none;
        border: none;
        box-shadow: none;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .ds-brand:hover {
        color: var(--ds-text-dark, #3B3226);
        transform: scale(1.03);
    }

    .ds-brand:active {
        transform: scale(0.97);
    }

    .ds-brand-badge {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(180deg, var(--ds-honey-light, #FFE07D) 0%, var(--ds-honey, #FBBF36) 100%);
        color: var(--ds-text-dark, #3B3226);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        border: 2px solid #FFFFFF;
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.78),
            0 3px 0 var(--ds-honey-shadow, #D48C14);
    }

    /* Shared Glossy Bubble Icon Button Base */
    .ds-icon-btn {
        position: relative;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        text-decoration: none;
        border: 3px solid #FFFFFF;
        cursor: pointer;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.2s ease;
    }

    .ds-icon-btn::before {
        content: '';
        position: absolute;
        top: 4px;
        left: 9px;
        right: 9px;
        height: 36%;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.75), transparent);
        pointer-events: none;
    }

    /* Back Button — Soft Cream Bubble with Chunky Chevron */
    .ds-back-btn {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFF7E2 100%);
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.9),
            0 5px 0 #E5CFA0,
            0 8px 16px rgba(130, 108, 66, 0.14);
    }

    .ds-back-chevron {
        width: 24px;
        height: 24px;
        position: relative;
        z-index: 1;
        transition: transform 0.2s ease;
    }

    .ds-back-btn:hover {
        transform: translateY(-3px) scale(1.06);
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.95),
            0 7px 0 #E5CFA0,
            0 12px 20px rgba(130, 108, 66, 0.18);
    }

    .ds-back-btn:hover .ds-back-chevron {
        transform: translateX(-2px);
    }

    .ds-back-btn:active {
        transform: translateY(2px) scale(0.96);
        box-shadow: 0 2px 0 #E5CFA0;
    }

    /* Home Button — Honey Gold Bubble */
    .ds-home-btn {
        background: linear-gradient(180deg, var(--ds-honey-light, #FFE07D) 0%, var(--ds-honey, #FBBF36) 100%);
        color: var(--ds-teal-ink, #164E63);
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.8),
            0 5px 0 var(--ds-honey-shadow, #D48C14),
            0 8px 16px rgba(168, 91, 10, 0.18);
    }

    .ds-home-btn:hover {
        color: var(--ds-teal-ink, #164E63);
        transform: translateY(-3px) scale(1.06);
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.85),
            0 7px 0 var(--ds-honey-shadow, #D48C14),
            0 12px 20px rgba(168, 91, 10, 0.22);
    }

    .ds-home-btn:active {
        transform: translateY(2px) scale(0.96);
        box-shadow: 0 2px 0 var(--ds-honey-shadow, #D48C14);
    }
</style>