<style>
    .logout-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background-color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .logout-overlay.is-active {
        opacity: 1;
        pointer-events: all;
    }
    .logout-overlay-content {
        text-align: center;
        transform: translateY(8px) scale(0.98);
        opacity: 0;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                    opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .logout-overlay.is-active .logout-overlay-content {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
    .logout-overlay-logo {
        color: #ffffff;
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -0.3px;
        margin-bottom: 6px;
    }
    .logout-overlay-sub {
        color: #d97706;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.6px;
    }
    body.is-logging-out .navbar,
    body.is-logging-out .container {
        transform: scale(0.98);
        opacity: 0.4;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                    opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @media print {
        .logout-overlay {
            display: none !important;
        }
    }
</style>

<div class="logout-overlay" id="logoutOverlay" aria-hidden="true">
    <div class="logout-overlay-content">
        <div class="logout-overlay-logo">ParkEase Hotel</div>
        <div class="logout-overlay-sub">Terima kasih, sampai jumpa.</div>
    </div>
</div>

<script>
(function () {
    var overlay = document.getElementById('logoutOverlay');
    if (!overlay) return;

    var logoutLinks = document.querySelectorAll('a[href*="logout.php"]');
    logoutLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (e.defaultPrevented) {
                return;
            }
            e.preventDefault();
            var targetUrl = link.getAttribute('href');
            document.body.classList.add('is-logging-out');
            overlay.classList.add('is-active');
            overlay.setAttribute('aria-hidden', 'false');

            setTimeout(function () {
                window.location.href = targetUrl;
            }, 380);
        });
    });
})();
</script>
