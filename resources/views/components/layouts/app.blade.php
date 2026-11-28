<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('images/icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#08090d] font-sans text-gray-200 antialiased">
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
