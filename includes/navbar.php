<?php
declare(strict_types=1);
?>
<header id="site-header" class="fixed top-0 inset-x-0 z-50 border-b border-transparent transition-all duration-300">
    <!-- Live Scroll Progress Indicator -->
    <div class="pointer-events-none absolute top-0 left-0 right-0 h-[2.5px] bg-transparent overflow-hidden" aria-hidden="true">
        <div id="scroll-progress-bar" class="h-full w-0 bg-gradient-to-r from-blue-600 via-sky-400 to-blue-500 transition-[width] duration-75"></div>
    </div>
    <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between" aria-label="Primary Navigation">
        <!-- Brand -->
        <a href="#home" class="group flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded-lg">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-navy-900 dark:bg-blue-600 text-white font-display font-bold text-sm tracking-wide shadow-sm group-hover:scale-105 transition-transform">
                CM
            </span>
            <div class="leading-tight">
                <span class="block font-display font-bold text-slate-900 dark:text-white text-sm sm:text-base tracking-tight">
                    <?= e($site['profile']['full_name']) ?>
                </span>
                <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                    Web Dev &amp; IT Admin
                </span>
            </div>
        </a>

        <!-- Desktop Links -->
        <div class="hidden md:flex items-center gap-1">
            <?php foreach ($site['navigation'] as $item): ?>
                <a
                    href="#<?= e($item['id']) ?>"
                    data-nav-link="<?= e($item['id']) ?>"
                    class="nav-link px-3 py-2 text-sm font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400 transition-colors rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                >
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Right Actions -->
        <div class="flex items-center gap-2 sm:gap-2.5">
            <button
                type="button"
                data-open-palette
                class="inline-flex items-center gap-2 h-10 px-2.5 sm:px-3 rounded-xl border border-slate-200 bg-white/80 text-slate-600 hover:border-blue-400 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-900/80 dark:text-slate-300 dark:hover:border-blue-500/60 dark:hover:text-blue-400 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                aria-label="Open quick navigation palette"
                title="Quick Jump & Actions (Ctrl+K)"
            >
                <?= icon('search', 'w-4 h-4') ?>
                <kbd class="hidden lg:inline-flex items-center gap-0.5 font-mono-code text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 dark:bg-navy-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700">Ctrl K</kbd>
            </button>

            <button
                type="button"
                data-theme-toggle
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white/80 text-slate-700 hover:border-blue-400 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-900/80 dark:text-slate-200 dark:hover:border-blue-500/60 dark:hover:text-blue-400 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                aria-label="Toggle color theme"
            >
                <span class="hidden dark:inline-flex"><?= icon('sun', 'w-4 h-4') ?></span>
                <span class="inline-flex dark:hidden"><?= icon('moon', 'w-4 h-4') ?></span>
            </button>

            <a
                href="<?= e($site['resume']['view_url']) ?>"
                class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-navy-900 text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-500 shadow-sm hover:shadow-blue-600/25 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                <?= icon('file-text', 'w-4 h-4') ?>
                <span>Resume</span>
            </a>

            <!-- Mobile Hamburger -->
            <button
                type="button"
                id="mobile-menu-toggle"
                class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white/80 text-slate-700 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-900/80 dark:text-slate-200 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Toggle navigation menu"
            >
                <span id="menu-icon-open"><?= icon('menu', 'w-5 h-5') ?></span>
                <span id="menu-icon-close" class="hidden"><?= icon('x', 'w-5 h-5') ?></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Navigation Panel -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-navy-950/95 backdrop-blur-lg">
        <div class="max-w-6xl mx-auto px-4 py-4 space-y-1">
            <?php foreach ($site['navigation'] as $item): ?>
                <a
                    href="#<?= e($item['id']) ?>"
                    data-nav-link="<?= e($item['id']) ?>"
                    class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-600 dark:text-slate-200 dark:hover:bg-navy-800 dark:hover:text-blue-400 transition-colors"
                >
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
            <div class="pt-3 mt-2 border-t border-slate-200 dark:border-slate-800">
                <a
                    href="<?= e($site['resume']['view_url']) ?>"
                    class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold bg-blue-600 text-white hover:bg-blue-500 transition-colors"
                >
                    <?= icon('file-text', 'w-4 h-4') ?>
                    <span>View / Download Resume</span>
                </a>
            </div>
        </div>
    </div>
</header>
