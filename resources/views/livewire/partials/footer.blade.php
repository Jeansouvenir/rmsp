  <!-- Footer -->
<footer class="bg-slate-900 text-slate-300 mt-16">

    <div class="max-w-7xl mx-auto px-6 py-12">

        <!-- Top Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

            <!-- Brand -->
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">
                    Rwanda Media Hub
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Access media laws, directories, reports, events, and resources — all in one place.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white text-sm font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Home</a></li>
                    <li><a href="#" class="hover:text-white transition">Media Houses</a></li>
                    <li><a href="#" class="hover:text-white transition">Events</a></li>
                    <li><a href="#" class="hover:text-white transition">Resources</a></li>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <h3 class="text-white text-sm font-semibold mb-4">Resources</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Reports</a></li>
                    <li><a href="#" class="hover:text-white transition">Publications</a></li>
                    <li><a href="#" class="hover:text-white transition">Policies</a></li>
                    <li><a href="#" class="hover:text-white transition">Guidelines</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white text-sm font-semibold mb-4">Contact</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        Kigali, Rwanda
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        +250 788 123 456
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        info@rwandamediahub.org
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-slate-700 pt-8 mt-8 flex justify-between text-center">
            <p class="text-sm text-slate-400">
                &copy; {{ date('Y')}} Rwanda Media Sector Hub. All rights reserved.
            </p>
            <p class="text-sm text-slate-400">
                Powered by <a href="https://havath.com" target="_blank"><span class="text-slate-200">Havath Ltd</span></a>.
            </p>
        </div>
    </div>
</footer>
  <script>
    // ── Dropdown / mega menu logic ──
/**
   * 1. THE INITIALIZER 
   * Handles Icons, Dates, and Mobile Toggle Reset
   */
  function initPageElements() {
    // Re-render Lucide Icons
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }

    // Update the date (Rwandan Locale)
    const dateEl = document.getElementById('topbar-date');
    if (dateEl) {
      dateEl.textContent = new Date().toLocaleDateString('en-RW', { 
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
      });
    }

    // --- MOBILE MENU LOGIC ---
    const mobileBtn = document.getElementById('mobile-toggle');
    const mobileNav = document.getElementById('mobile-nav');

    if (mobileBtn && mobileNav) {
      // Ensure menu is ALWAYS closed on new page load/navigation
      mobileNav.classList.add('hidden'); 

      // Use a clean click listener
      mobileBtn.onclick = (e) => {
        e.stopPropagation(); // Prevent the "click outside" listener from firing immediately
        mobileNav.classList.toggle('hidden');
      };
    }
  }

  /**
   * 2. DESKTOP DROPDOWN LOGIC
   */
  function toggleMenu(key) {
    const dropdown = document.getElementById('dropdown-' + key);
    const menuWrapper = document.getElementById('menu-' + key);
    const navItem = menuWrapper?.querySelector('.nav-item');

    if (!dropdown) return;

    const isAlreadyOpen = dropdown.classList.contains('show');

    // Close all other menus
    closeAllMenus();

    if (!isAlreadyOpen) {
      dropdown.classList.add('show');
      navItem?.classList.add('open');
    }
  }

  function closeAllMenus() {
    document.querySelectorAll('.dropdown, .mega-menu').forEach(el => el.classList.remove('show'));
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('open'));
    // Optionally hide mobile nav here too if you want it to close when clicking desktop areas
  }
    
  // First load
  document.addEventListener('DOMContentLoaded', initPageElements);

  // Every Livewire navigation
  document.addEventListener('livewire:navigated', initPageElements);

  // Global "Click Outside" to close everything
  document.addEventListener('click', (e) => {
    const isClickInsideNav = e.target.closest('.main-nav');
    const isClickOnToggle = e.target.closest('#mobile-toggle');

    if (!isClickInsideNav && !isClickOnToggle) {
      closeAllMenus();
      
      // Also hide mobile nav when clicking outside
      const mobileNav = document.getElementById('mobile-nav');
      if (mobileNav) mobileNav.classList.add('hidden');
    }
  });

  // Inline Search Logic
  function toggleSearchBar() {
    const bar = document.getElementById('inline-search');
    const input = document.getElementById('search-input');
    if (bar) {
      bar.classList.toggle('hidden');
      if (!bar.classList.contains('hidden') && input) {
        setTimeout(() => input.focus(), 50);
      }
    }
  }

  </script>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/preline@2.6.0/dist/preline.js"></script>
</footer>