<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">

    <style>
        /* ✅ Global theme (works with Tailwind CDN v2) */
        body.theme-bg {
            background: #ffffff !important;
            color: #111827 !important;
        }

        @media (prefers-color-scheme: dark) {
            body.theme-bg {
                background: #111827 !important;
                color: #ffffff !important;
            }
        }

        /* ✅ Assignment cards (light = white, dark = same dark look) */
        .assignment-card {
            background: #ffffff !important;
            color: #111827 !important;
            border-color: #e5e7eb !important;
        }

        @media (prefers-color-scheme: dark) {
            .assignment-card {
                background: rgba(31, 41, 55, 0.5) !important; /* قريب من bg-gray-800/50 */
                color: #ffffff !important;
                border-color: #374151 !important;
            }
        }
    </style>

</head>

<script>
    (function () {
        function hideRubricStuff() {
            document.querySelectorAll('*').forEach(el => {
                const t = (el.innerText || '').trim();
                // ... (مكمّل سكربتك مثل ما هو عندك)
            });
        }

        hideRubricStuff();

        const obs = new MutationObserver(() => hideRubricStuff());
        obs.observe(document.documentElement, { childList: true, subtree: true });
    })();
</script>

<body class="bg-gray-900 text-white theme-bg">

    <div class="min-h-screen p-6">
        @yield('content')
    </div>

</body>

</html>
