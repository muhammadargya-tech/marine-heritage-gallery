<style>
    html.js-enabled #pageTransitionContent {
        animation: pageTransitionEnter .22s ease-out both;
    }

    @keyframes pageTransitionEnter {
        from { opacity: 0.92; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        html.js-enabled #pageTransitionContent {
            animation: none;
        }
    }
</style>
<script>
    document.documentElement.classList.add('js-enabled');
</script>
