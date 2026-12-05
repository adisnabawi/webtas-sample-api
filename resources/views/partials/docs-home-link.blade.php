<a href="{{ $homeUrl }}" class="webtas-home-link" aria-label="Back to the WEBTAS home page">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5" /><path d="m12 19-7-7 7-7" /></svg>
    Back to home
</a>
<style>
    .webtas-home-link {
        position: fixed;
        left: 16px;
        bottom: 16px;
        z-index: 1000;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 999px;
        background: #005bbb;
        color: #fff;
        font: 600 14px/1 ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        text-decoration: none;
        box-shadow: 0 6px 20px rgb(0 70 143 / 30%);
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .webtas-home-link:hover {
        background: #00468f;
        transform: translateY(-1px);
    }

    .webtas-home-link:focus-visible {
        outline: 3px solid #4d9bff;
        outline-offset: 3px;
    }

    /* On wide screens, sit above the sidebar's "powered by Stoplight" footer. */
    @media (min-width: 768px) {
        .webtas-home-link {
            bottom: 64px;
        }
    }

    .webtas-home-link svg {
        width: 16px;
        height: 16px;
    }

    @media (prefers-reduced-motion: reduce) {
        .webtas-home-link {
            transition: none;
        }

        .webtas-home-link:hover {
            transform: none;
        }
    }
</style>
