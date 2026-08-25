<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500,600&display=swap" rel="stylesheet" />

    <!-- Early theme detection to prevent FOUC -->
    @include('components.theme-init-script')

    <!-- x-cloak styles to hide elements until Alpine.js initializes -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="app-shell-page app-shell-grid shell-atelier shell-atelier--sidebar font-sans text-sm antialiased min-h-screen overflow-x-hidden transition-colors duration-300"
    data-shell-theme="atelier" data-shell-variant="sidebar">
    <a href="#app-main-content" class="shell-atelier__skip-link">
        {{ __('Skip to main content') }}
    </a>

    {{-- Conventional console shell: fixed 240px sidebar + sticky h-14 topbar.
         Alpine state exists only for the below-lg slide-over drawer. --}}
    <div class="flex min-h-screen w-full overflow-x-hidden" x-data="{
        sidebarOpen: false,
        isDesktop: false,
        sidebarTrigger: null,
        openSidebar(triggerElement = null) {
            this.sidebarTrigger = triggerElement;
            this.sidebarOpen = true;

            this.$nextTick(() => {
                this.$refs.sidebarCloseButton?.focus();
            });
        },
        closeSidebar() {
            this.sidebarOpen = false;

            if (!this.isDesktop) {
                this.$nextTick(() => {
                    this.sidebarTrigger?.focus();
                });
            }
        }
    }" x-init="
        const desktopMediaQuery = window.matchMedia('(min-width: 1024px)');
        isDesktop = desktopMediaQuery.matches;

        const handleDesktopViewport = (event) => {
            isDesktop = event.matches;

            if (event.matches) {
                closeSidebar();
                document.body.classList.remove('overflow-y-hidden');
            }
        };

        if (desktopMediaQuery.addEventListener) {
            desktopMediaQuery.addEventListener('change', handleDesktopViewport);
        } else if (desktopMediaQuery.addListener) {
            desktopMediaQuery.addListener(handleDesktopViewport);
        }

        $watch('sidebarOpen', (isOpen) => {
            document.body.classList.toggle('overflow-y-hidden', isOpen && !isDesktop);
        });
    " @keydown.escape.window="closeSidebar()">
        <!-- Sidebar Navigation -->
        @include('layouts.sidebar')

        <!-- Mobile Slide-over Sidebar Backdrop -->
        <div x-cloak x-show="sidebarOpen && !isDesktop" x-transition.opacity @click="closeSidebar()" class="sidebar-overlay"
            aria-hidden="true"></div>

        <!-- Main Content Column -->
        <div class="app-shell-body app-shell-content-column relative z-0 flex min-w-0 flex-1 flex-col"
            :inert="sidebarOpen && !isDesktop" :aria-hidden="(sidebarOpen && !isDesktop).toString()" x-cloak>
            <div class="app-shell-canvas" aria-hidden="true"></div>

            <!-- Topbar: page title left; identity lives in the sidebar bottom cluster -->
            <header class="app-topbar">
                <div class="app-topbar-bar">
                    <button type="button"
                        class="app-topbar-menu-btn inline-flex lg:hidden"
                        @click="openSidebar($el)" :aria-expanded="sidebarOpen.toString()"
                        aria-controls="app-sidebar" aria-label="{{ __('Open navigation menu') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 id="app-sidebar-title" class="app-topbar-title truncate font-semibold" data-app-shell-header-copy>
                        @isset($header)
                            {{ $header }}
                        @else
                            {{ __('Dashboard') }}
                        @endisset
                    </h1>
                </div>
            </header>

            @unless(empty($actions) && empty($subheader))
                <!-- Page head: description left, actions right - one row,
                     never stacked fragments -->
                <div class="app-page-head">
                    @isset($subheader)
                        <p class="app-page-head__desc">
                            {{ $subheader }}
                        </p>
                    @endisset
                    @isset($actions)
                        <div class="app-page-head__actions">
                            {{ $actions }}
                        </div>
                    @endisset
                </div>
            @endunless

            <!-- Page Content -->
            <main id="app-main-content" class="flex-1 min-w-0 overflow-y-auto overflow-x-hidden" aria-label="{{ __('Application content') }}">
                <div class="app-shell-content-wrap">
                    <div class="app-shell-content mx-auto w-full sm:px-6 lg:px-8">
                        <div class="app-shell-stack">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="app-shell-footer px-4 py-3 sm:px-6 lg:px-8">
                <div class="app-shell-footer-copy text-center text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. {{ __('All rights reserved.') }}
                </div>
            </footer>
        </div>
    </div>
</body>

</html>
