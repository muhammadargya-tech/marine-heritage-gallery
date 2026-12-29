<style>
    html.js-enabled #pageTransitionContent {
        animation: pageTransitionEnter .38s cubic-bezier(.4, 0, .2, 1) both;
    }

    html.js-enabled #pageTransitionContent.is-leaving {
        animation: pageTransitionLeave .3s cubic-bezier(.4, 0, .2, 1) both;
        pointer-events: none;
    }

    @keyframes pageTransitionEnter {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pageTransitionLeave {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-8px); }
    }

    @media (prefers-reduced-motion: reduce) {
        html.js-enabled #pageTransitionContent,
        html.js-enabled #pageTransitionContent.is-leaving {
            animation: none;
        }
    }
</style>
<script>
    document.documentElement.classList.add('js-enabled');

    (() => {
        const content = document.getElementById('pageTransitionContent');
        if (!content) return;

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isLeaving = false;

        window.addEventListener('pageshow', () => {
            isLeaving = false;
            content.classList.remove('is-leaving');
        });

        if (reducedMotion) return;

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || isLeaving || event.defaultPrevented) return;
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search) return;
            if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return;

            event.preventDefault();
            isLeaving = true;
            content.classList.add('is-leaving');

            window.setTimeout(() => {
                window.location.assign(url.href);
            }, 300);
        });
    })();
</script>
