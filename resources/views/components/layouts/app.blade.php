<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'ARJ Dash' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            /* 1. Flex Container Wrapper */
    nav[role="navigation"] .relative.z-0 {
        display: inline-flex !important;
        flex-direction: row !important;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #3b82f6; /* blue-500 outer border */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    /* 2. Standard State: bg-blue-500 (#3b82f6) and text-white */
    nav[role="navigation"] a, 
    nav[role="navigation"] span[disabled] span {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-width: 46px;
        height: 46px;
        background-color: #3b82f6 !important; 
        color: #ffffff !important;
        text-decoration: none;
        font-weight: 600;
        border-right: 1px solid rgba(255, 255, 255, 0.2); /* Soft white divider */
        transition: background-color 0.2s ease;
    }

    /* 3. THE ACTIVE STATE: #003F88 and text-slate-200 */
    nav[role="navigation"] span[aria-current="page"] span {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-width: 46px;
        height: 46px;
        background-color: #003F88 !important; /* Your specific Deep Blue */
        color: #e2e8f0 !important;           /* text-slate-200 */
        cursor: default;
        z-index: 30;
        border-right: 1px solid #003366;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.1); /* Subtle inner shadow for depth */
    }

    /* 4. Hover State for links */
    nav[role="navigation"] a:hover {
        background-color: #2563eb !important; /* blue-600 */
    }

    /* 5. Fix for Giant Arrows */
    nav[role="navigation"] svg {
        width: 1.25rem !important;
        height: 1.25rem !important;
        stroke: currentColor;
        stroke-width: 2.5;
    }

    /* 6. Hide Laravel's extra text for a clean UI */
    nav[role="navigation"] .hidden.sm\:flex-1 {
        display: none !important;
    }
        </style>
    </head>
    <body class="bg-slate-100 dark:bg-slate-150">
        @livewire('partials.navbar')
        <main>
            {{ $slot }}
        </main>
        @livewire('partials.footer')
        @livewireScripts
    </body>
</html>
