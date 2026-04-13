<header class="flex flex-col z-50 sticky top-0 w-full shadow-sm">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/preline@2.6.0/dist/preline.css" />
  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet" />
   <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              blue:    '#003f88',  /* deep navy – primary bar */
              navy:    '#002060',  /* darker hover */
              sky:     '#0066cc',  /* active/accent */
              gold:    '#e8a020',  /* RBC accent */
              topbar:  '#001845', /* very dark top strip */
            }
          },
          fontFamily: {
            sans: ['"Source Sans 3"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    /* ── Global reset ── */
    *, *::before, *::after { box-sizing: border-box; }
    body { font-family: 'Source Sans 3', sans-serif; background: #f5f6fa; }
 
    /* ── Top utility bar ── */
    .topbar {
      background: #001845;
      font-size: 12px;
      color: #aac4e8;
      letter-spacing: 0.02em;
    }
    .topbar a { color: #aac4e8; transition: color .18s; }
    .topbar a:hover { color: #ffffff; }
    .topbar .divider { border-left: 1px solid rgba(255,255,255,.18); height: 14px; }
 
    /* ── Logo bar ── */
    .logo-bar { background: #ffffff; border-bottom: 1px solid #d8e4f0; }
    .logo-bar .portal-title {
      font-size: 19px;
      font-weight: 700;
      color: #003f88;
      line-height: 1.2;
    }
    .logo-bar .portal-sub {
      font-size: 11px;
      color: #6b7c99;
      font-weight: 400;
      letter-spacing: .04em;
      text-transform: uppercase;
    }
 
    /* ── Main nav ── */
    .main-nav {
      background: #003f88;
      position: relative;
      z-index: 50;
    }
 
    /* Nav items */
    .nav-item {
      display: flex;
      align-items: center;
      gap: 5px;
      padding: 0 14px;
      height: 48px;
      font-size: 13.5px;
      font-weight: 600;
      color: #dce8f8;
      letter-spacing: .02em;
      white-space: nowrap;
      cursor: pointer;
      border-bottom: 3px solid transparent;
      transition: background .18s, border-color .18s, color .18s;
      position: relative;
      text-decoration: none;
      user-select: none;
    }
    .nav-item svg { flex-shrink: 0; }
    .nav-item:hover {
      background: rgba(255,255,255,.12);
      color: #ffffff;
      border-bottom-color: #e8a020;
    }
    .nav-item.active {
      background: rgba(255,255,255,.15);
      color: #ffffff;
      border-bottom-color: #e8a020;
    }
    .nav-item .chevron {
      transition: transform .22s;
    }
    .nav-item.open .chevron { transform: rotate(180deg); }
 
    /* Dropdown panel */
    .dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      min-width: 240px;
      background: #ffffff;
      border-top: 3px solid #e8a020;
      border-radius: 0 0 6px 6px;
      box-shadow: 0 8px 30px rgba(0,0,0,.16);
      opacity: 0;
      pointer-events: none;
      transform: translateY(-6px);
      transition: opacity .2s, transform .2s;
      z-index: 999;
    }
    .dropdown.show {
      opacity: 1;
      pointer-events: auto;
      transform: translateY(0);
    }
    .dropdown-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 18px;
      font-size: 13px;
      color: #2d3f60;
      font-weight: 400;
      cursor: pointer;
      transition: background .15s, color .15s;
      text-decoration: none;
      border-bottom: 1px solid #f0f4fb;
    }
    .dropdown-item:last-child { border-bottom: none; }
    .dropdown-item:hover {
      background: #eef4ff;
      color: #003f88;
    }
    .dropdown-item svg { color: #5580b0; flex-shrink: 0; }
    .dropdown-item:hover svg { color: #003f88; }
 
    /* Mega menu */
    .mega-menu {
      position: absolute;
      top: 100%;
      left: 0;
      width: 600px;
      background: #ffffff;
      border-top: 3px solid #e8a020;
      border-radius: 0 0 6px 6px;
      box-shadow: 0 8px 30px rgba(0,0,0,.16);
      opacity: 0;
      pointer-events: none;
      transform: translateY(-6px);
      transition: opacity .2s, transform .2s;
      z-index: 999;
      padding: 18px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
    }
    .mega-menu.show {
      opacity: 1;
      pointer-events: auto;
      transform: translateY(0);
    }
    .mega-col-title {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #7b95b8;
      padding: 4px 8px 8px;
      grid-column: span 2;
      border-bottom: 1px solid #e8eef8;
      margin-bottom: 6px;
    }
    .mega-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 9px 10px;
      border-radius: 5px;
      cursor: pointer;
      transition: background .15s;
      text-decoration: none;
    }
    .mega-item:hover { background: #eef4ff; }
    .mega-item-icon {
      width: 32px; height: 32px;
      border-radius: 6px;
      background: #e6eeff;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      color: #003f88;
    }
    .mega-item-icon svg { color: #003f88; }
    .mega-item-title {
      font-size: 13px;
      font-weight: 600;
      color: #1e2f50;
      line-height: 1.3;
    }
    .mega-item-desc {
      font-size: 11.5px;
      color: #7b95b8;
      margin-top: 1px;
    }
    .mega-item:hover .mega-item-title { color: #003f88; }
 
    /* Search */
    .search-btn {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 0 14px;
      height: 48px;
      color: #dce8f8;
      font-size: 13px;
      cursor: pointer;
      transition: background .18s, color .18s;
    }
    .search-btn:hover { background: rgba(255,255,255,.12); color: #fff; }
 
    /* Mobile hamburger */
    .hamburger { display: none; }
 
    /* Section label in dropdown */
    .dropdown-section-label {
      padding: 8px 18px 4px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #9ab0cc;
    }
 
    @media (max-width: 1024px) {
      .hamburger { display: flex; }
      .desktop-nav { display: none !important; }
    }
 
    /* Breadcrumb / page hero mock */
    .page-hero {
      background: linear-gradient(135deg, #002b6e 0%, #003f88 60%, #0055b3 100%);
      padding: 36px 0 28px;
      color: #fff;
    }
  </style>
  <div class="topbar">
  <div class="max-w-screen-xl mx-auto px-4 flex items-center justify-between h-8 gap-4">
    <div class="flex items-center gap-4 py-2">
      <span class="flex items-center gap-1">
        <h3 class="text-[16px] font-bold text-white">RMSP</h3>
      </span>
    </div>
 
    <!-- Right: quick links -->
    <div class="flex items-center gap-4">
      <a href="#" class="group flex items-center gap-2 px-3 transition-colors duration-200 leading-none">
          <i data-lucide="globe" class="w-4 h-4 text-white group-hover:text-yellow-400 transition-colors duration-200"></i>
          <span class="text-[13px] font-medium tracking-wide text-white group-hover:text-yellow-400 transition-colors duration-200">
              EN
          </span>
      </a>
      <div class="divider"></div>
      <a href="#" class="group flex items-center gap-2 px-3 transition-colors duration-200 leading-none">
          <i data-lucide="phone" class="w-4 h-4 text-white group-hover:text-yellow-400 transition-colors duration-200"></i>
          <span class="text-[13px] font-medium tracking-wide text-white group-hover:text-yellow-400 transition-colors duration-200">
              Contact
          </span>
      </a>
      <div class="divider"></div>
      <a href="#" class="group flex items-center gap-2 px-3 transition-colors duration-200 leading-none">
          <i data-lucide="lock" class="w-4 h-4 text-white group-hover:text-yellow-400 transition-colors duration-200"></i>
          <span class="text-[13px] font-medium tracking-wide text-white group-hover:text-yellow-400 transition-colors duration-200">
              Login
          </span>
      </a>
      <!-- Social -->
      <div class="flex items-center gap-2">
        <a href="#" aria-label="Twitter/X"><i data-lucide="twitter" class="w-3 h-3"></i></a>
        <a href="#" aria-label="Facebook"><i data-lucide="facebook" class="w-3 h-3"></i></a>
        <a href="#" aria-label="YouTube"><i data-lucide="youtube" class="w-3 h-3"></i></a>
      </div>
    </div>
  </div>
</div>
<!-- ════════════════════════════════════════════
     2. LOGO / BRAND BAR
════════════════════════════════════════════ -->
<div class="logo-bar sm:hidden">
  <div class="max-w-screen-xl mx-auto px-4 flex items-center justify-between py-3">
    <!-- Logo + Title -->
    <div class="flex items-center gap-4">
      
      <div>
        <div class="portal-title">Rwanda Media Sector Portal</div>
      </div>
    </div>
 
    <!-- Right: search + login CTA -->
    <div class="hidden md:flex items-center gap-3">
      <a href="#" class="flex items-center gap-2 bg-brand-blue text-white text-sm font-semibold px-4 py-2 rounded-full hover:bg-brand-navy transition-colors">
        <i data-lucide="user" class="w-4 h-4"></i>
        My Account
      </a>
    </div>
 
    <!-- Mobile hamburger -->
    <button id="mobile-toggle" class="hamburger items-center gap-2 text-brand-blue" aria-label="Toggle menu">
      <i data-lucide="menu" class="w-6 h-6"></i>
    </button>
  </div>
</div>
 
<!-- ════════════════════════════════════════════
     3. MAIN NAVIGATION
════════════════════════════════════════════ -->
<nav class="main-nav">
  <div class="max-w-screen-xl mx-auto px-4 flex items-center justify-center gap-1 desktop-nav" id="desktop-nav">

    <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" wire:navigate>
      <i data-lucide="home" class="w-4 h-4"></i>
      Home
    </a>
 
    <div class="relative group" id="menu-about">
  {{-- The parent is active if any child route is active --}}
  <div class="nav-item {{ request()->routeIs(['overview', 'about', 'achievements']) ? 'active' : '' }}" 
       onclick="toggleMenu('about')">
    <i data-lucide="info" class="w-4 h-4"></i>
    About
    <i data-lucide="chevron-down" class="w-3.5 h-3.5 chevron ml-0.5"></i>
  </div>

  <div class="dropdown" id="dropdown-about">
      <div class="dropdown-section-label">About the Sector</div>
        
        {{-- 2. Individual Child Items --}}
        <a href="{{ route('overview') }}" 
          class="dropdown-item {{ request()->routeIs('overview') ? 'active' : '' }}" 
          wire:navigate>
          <i data-lucide="info" class="w-4 h-4"></i>
          Overview
        </a>

        <a href="{{ route('about') }}" 
          class="dropdown-item {{ request()->routeIs('about') ? 'active' : '' }}" 
          wire:navigate>
          <i data-lucide="help-circle" class="w-4 h-4"></i>
          About
        </a>

        <a href="{{ route('achievements') }}" 
          class="dropdown-item {{ request()->routeIs('achievements') ? 'active' : '' }}" 
          wire:navigate>
          <i data-lucide="paperclip" class="w-4 h-4"></i>
          Achievements
        </a>
      </div>
    </div>

    <a href="{{ route('media-directory') }}" class="nav-item {{ request()->routeIs('media-directory') ? 'active' : '' }}" wire:navigate>
      <i data-lucide="tv-2" class="w-4 h-4"></i>
      Media Directory
    </a>
 
    <div class="relative group" id="menu-regulation">
    <div class="nav-item {{ request()->routeIs(['data-statistics', 'documents']) ? 'active' : '' }}" 
         onclick="toggleMenu('regulation')">
        <i data-lucide="shield-check" class="w-4 h-4"></i>
        <span>Data Research</span>
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 chevron ml-0.5"></i>
    </div>

    <div class="dropdown" id="dropdown-regulation">
        <a href="{{ route('data-statistics') }}" 
           class="dropdown-item {{ request()->routeIs('data-statistics') ? 'active' : '' }}" 
           wire:navigate>
            <i data-lucide="file-text" class="w-4 h-4"></i>
            Data & Statistics
        </a>
        
        <a href="{{ route('documents') }}" 
           class="dropdown-item {{ request()->routeIs('documents') ? 'active' : '' }}" 
           wire:navigate>
            <i data-lucide="book-open" class="w-4 h-4"></i>
            Documentation Centre
        </a>
      </div>
    </div>
 
    <div class="relative" id="menu-stats">
      <div class="nav-item" onclick="toggleMenu('stats')">
        <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
        News & Updates
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 chevron ml-0.5"></i>
      </div>
      <div class="dropdown" id="dropdown-stats">
        <a href="{{ route('newsroom') }}" class="dropdown-item" wire:navigate>
          <i data-lucide="trending-up" class="w-4 h-4"></i>
          Newsroom
        </a>
        <a href="{{ route('community') }}" class="dropdown-item" wire:navigate>
          <i data-lucide="pie-chart" class="w-4 h-4"></i>
          Community
        </a>
      </div>
    </div>
 
    <div class="relative" id="menu-resources">
      <div class="nav-item" onclick="toggleMenu('resources')">
        <i data-lucide="folder-open" class="w-4 h-4"></i>
        Resources & Learning
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 chevron ml-0.5"></i>
      </div>
      <div class="dropdown" id="dropdown-resources">
        <a href="#" class="dropdown-item">
          <i data-lucide="file-text" class="w-4 h-4"></i>
          Legal Framework
        </a>
        <a href="#" class="dropdown-item">
          <i data-lucide="mic" class="w-4 h-4"></i>
          Media Freedom
        </a>
        <a href="#" class="dropdown-item">
          <i data-lucide="calendar" class="w-4 h-4"></i>
          Professionalism
        </a>
        <a href="#" class="dropdown-item">
          <i data-lucide="rss" class="w-4 h-4"></i>
          Well Being
        </a>
        <a href="#" class="dropdown-item">
          <i data-lucide="handshake" class="w-4 h-4"></i>
          Solidality
        </a>
      </div>
    </div>
 
    <div class="relative" id="menu-services">
    {{-- Add active to parent if ANY child route is active --}}
    <div class="nav-item {{ request()->routeIs(['media-events', 'opportunities']) ? 'active' : '' }}" 
         onclick="toggleMenu('services')">
        <i data-lucide="settings" class="w-4 h-4"></i>
        Stakeholder Services
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 chevron ml-0.5"></i>
    </div>

    <div class="dropdown" id="dropdown-services">
        <a href="{{ route('media-events') }}" 
           class="dropdown-item {{ request()->routeIs('media-events') ? 'active' : '' }}" 
           wire:navigate>
            <i data-lucide="file-text" class="w-4 h-4"></i>
            Media Events
        </a>

        <a href="{{ route('opportunities') }}" 
           class="dropdown-item {{ request()->routeIs('opportunities') ? 'active' : '' }}" 
           wire:navigate>
            <i data-lucide="file-text" class="w-4 h-4"></i>
            Opportunities
        </a>
    </div>
</div>

  </div><div class="hidden md:hidden" id="mobile-nav">
    <div class="px-4 py-3 space-y-1 bg-brand-navy">
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="home" class="w-4 h-4"></i> Home
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="info" class="w-4 h-4"></i> About
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="tv-2" class="w-4 h-4"></i> Media Landscape
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="shield-check" class="w-4 h-4"></i> Regulation
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Statistics
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="folder-open" class="w-4 h-4"></i> Resources
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="settings" class="w-4 h-4"></i> Services
      </a>
      <a href="#" class="flex items-center gap-2 text-white text-sm py-2 px-3 rounded hover:bg-white/10">
        <i data-lucide="newspaper" class="w-4 h-4"></i> News
      </a>
    </div>
  </div>
  <div class="hidden" id="mobile-nav"></div>
</nav>