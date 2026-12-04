<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $metaTitle = $title ?? config('app.name', 'CapitalPath');
        $metaDescription = 'CapitalPath helps investors grow capital through guided investing and verified copy trading.';
        $metaImage = url('images/og-capitalpath.png');
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:site_name" content="{{ config('app.name', 'CapitalPath') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:secure_url" content="{{ $metaImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="CapitalPath logo">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <title>{{ $metaTitle }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/capitalpath-icon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <noscript>
        <style>[data-page-loader] { display: none; }</style>
    </noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&family=Reenie+Beanie&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#08090d] font-sans text-gray-200 antialiased">
    <div data-page-loader role="status" aria-live="polite" aria-label="Loading CapitalPath" class="fixed inset-0 z-[200] flex items-center justify-center bg-ink">
        <div class="flex flex-col items-center gap-5">
            <div class="relative flex h-24 w-24 items-center justify-center">
                <span class="page-loader-ring absolute inset-0 rounded-full border border-[#FF69B4]/40"></span>
                <span class="absolute inset-4 rounded-full border border-[#FF1493]/20"></span>
                <img src="{{ asset('images/capitalpath-icon.svg') }}" alt="CapitalPath" class="relative h-12 w-auto" data-page-loader-logo>
            </div>
            <p class="font-display text-xs font-semibold uppercase tracking-[0.35em] text-white/60">CapitalPath</p>
            <div class="h-0.5 w-24 overflow-hidden rounded-full bg-white/10">
                <span class="page-loader-bar block h-full w-1/2 rounded-full bg-[#FF1493]"></span>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div data-toast role="status" aria-live="polite" class="fixed right-4 top-4 z-[100] flex w-[calc(100%-2rem)] max-w-sm items-start gap-3 rounded-xl border border-green-300/40 bg-[#0CA24B] px-4 py-3 text-sm font-semibold text-white shadow-2xl sm:right-6 sm:top-6">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"></path></svg>
            <span class="flex-1">{{ session('status') }}</span>
            <button type="button" data-toast-close class="text-white/80 transition hover:text-white" aria-label="Dismiss notification">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
            </button>
        </div>
    @endif

    {{ $slot }}

    <script>
        const pageLoader = document.querySelector('[data-page-loader]');

        const showPageLoader = () => {
            if (!pageLoader) {
                return;
            }

            pageLoader.classList.remove('is-hidden');
            pageLoader.setAttribute('aria-hidden', 'false');
        };

        const hidePageLoader = () => {
            if (!pageLoader) {
                return;
            }

            pageLoader.classList.add('is-hidden');
            pageLoader.setAttribute('aria-hidden', 'true');
        };

        document.addEventListener('DOMContentLoaded', () => window.setTimeout(hidePageLoader, 300));
        window.addEventListener('load', () => window.setTimeout(hidePageLoader, 150));
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                hidePageLoader();
            }
        });

        if (document.readyState !== 'loading') {
            window.setTimeout(hidePageLoader, 300);
        }

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');

            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            if ((link.target && link.target !== '_self') || link.hasAttribute('download') || link.dataset.noPageLoader !== undefined) {
                return;
            }

            const href = link.getAttribute('href');

            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
                return;
            }

            const url = new URL(link.href, window.location.href);

            if (url.origin !== window.location.origin) {
                return;
            }

            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
                return;
            }

            showPageLoader();
        });

        document.addEventListener('submit', (event) => {
            if (event.defaultPrevented || event.target.dataset.noPageLoader !== undefined) {
                return;
            }

            showPageLoader();
        });

        const setMobileMenu = (isOpen) => {
            const menu = document.getElementById('public-mobile-menu');

            if (!menu) {
                return;
            }

            menu.classList.toggle('translate-x-full', !isOpen);
            menu.classList.toggle('translate-x-0', isOpen);
            menu.setAttribute('aria-hidden', String(!isOpen));
            menu.inert = !isOpen;

            const backdrop = document.querySelector('[data-mobile-menu-backdrop]');

            if (backdrop) {
                backdrop.classList.toggle('hidden', !isOpen);
            }

            document.querySelectorAll('[data-mobile-menu-toggle]').forEach((button) => {
                button.setAttribute('aria-expanded', String(isOpen));
            });

            document.body.classList.toggle('overflow-hidden', isOpen);
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMobileMenu(false);
            }
        });

        document.addEventListener('click', function (event) {
            const toggle = event.target.closest('[data-password-toggle]');

            if (toggle) {
                const field = toggle.parentElement.querySelector('[data-password-field]');

                if (field) {
                    field.type = field.type === 'password' ? 'text' : 'password';
                }
            }

            const menuButton = event.target.closest('[data-menu-toggle]');

            if (menuButton) {
                const menu = menuButton.parentElement.querySelector('[data-menu]');

                if (menu) {
                    menu.classList.toggle('hidden');
                }
            }

            if (event.target.closest('[data-mobile-menu-toggle]')) {
                setMobileMenu(true);
            }

            if (event.target.closest('[data-mobile-menu-close]') || event.target.closest('[data-mobile-menu-backdrop]')) {
                setMobileMenu(false);
            }

            if (event.target.closest('#public-mobile-menu a')) {
                setMobileMenu(false);
            }

            const languageButton = event.target.closest('[data-language-toggle]');

            if (languageButton) {
                const menu = languageButton.parentElement.querySelector('[data-language-menu]');

                if (menu) {
                    menu.classList.toggle('hidden');
                }
            }

            const languageOption = event.target.closest('[data-language-option]');

            if (languageOption) {
                const label = languageOption.parentElement.parentElement.querySelector('[data-language-label]');

                if (label) {
                    label.textContent = languageOption.dataset.languageOption;
                }

                languageOption.parentElement.classList.add('hidden');
            }
        });

        const bindToast = (toast) => {
            const dismissToast = () => {
                toast.style.transition = 'opacity 200ms ease, transform 200ms ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                setTimeout(() => toast.remove(), 200);
            };

            const closeToast = toast.querySelector('[data-toast-close]');

            if (closeToast) {
                closeToast.addEventListener('click', dismissToast);
            }

            setTimeout(dismissToast, 5000);
        };

        document.querySelectorAll('[data-toast]').forEach(bindToast);

        window.showToast = (message) => {
            const toast = document.createElement('div');
            toast.setAttribute('data-toast', '');
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            toast.className = 'fixed right-4 top-4 z-[100] flex w-[calc(100%-2rem)] max-w-sm items-start gap-3 rounded-xl border border-green-300/40 bg-[#0CA24B] px-4 py-3 text-sm font-semibold text-white shadow-2xl sm:right-6 sm:top-6';
            toast.innerHTML = '<svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"></path></svg><span class="flex-1"></span><button type="button" data-toast-close class="text-white/80 transition hover:text-white" aria-label="Dismiss notification"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg></button>';
            toast.querySelector('span').textContent = message;
            document.body.appendChild(toast);
            bindToast(toast);
        };
    </script>
    @stack('scripts')
</body>
</html>
