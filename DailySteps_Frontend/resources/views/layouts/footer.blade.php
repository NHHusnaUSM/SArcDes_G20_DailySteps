<footer class="ds-footer text-center py-2 mt-auto">

    <div class="container">

        <span class="ds-footer-pill">
            &copy; {{ date('Y') }} <strong>DailySteps</strong> &middot; Group 20
        </span>

    </div>

</footer>

<style>
    .ds-footer {
        background-color: var(--ds-cream-bottom, #FFFBF0);
        border-top: 2px solid #F3E4BE;
    }

    .ds-footer-pill {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFF9EB 100%);
        color: var(--ds-text-muted, #7C705F);
        font-size: 0.88rem;
        font-weight: 700;
        padding: 5px 20px;
        border-radius: 999px;
        border: 2px solid #FFFFFF;
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.9),
            0 3px 0 #F0DDB0,
            0 6px 12px rgba(130, 108, 66, 0.08);
    }

    .ds-footer-pill strong {
        color: var(--ds-text-dark, #3B3226);
        font-weight: 900;
    }
</style>