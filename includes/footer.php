<?php
declare(strict_types=1);
$year = date('Y');
?>
<footer class="border-t border-slate-200 dark:border-slate-800/80 bg-white dark:bg-navy-950">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-slate-200 dark:border-slate-800/80">
            <!-- Brand Summary -->
            <div class="md:col-span-5 space-y-4">
                <a href="#home" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-navy-900 dark:bg-blue-600 text-white font-display font-bold text-sm">
                        CM
                    </span>
                    <div>
                        <span class="block font-display font-bold text-slate-900 dark:text-white">
                            <?= e($site['profile']['full_name']) ?>
                        </span>
                        <span class="block text-xs text-slate-500 dark:text-slate-400">
                            <?= e($site['profile']['current_role']) ?>
                        </span>
                    </div>
                </a>
                <p class="text-sm text-slate-600 dark:text-slate-400 max-w-sm leading-relaxed">
                    Computer Science graduate from <?= e($site['profile']['school']) ?>, building clean web applications, reliable IT systems, and practical learning experiences in <?= e($site['profile']['location']) ?>.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-900 dark:text-white mb-4">
                    Navigation
                </h3>
                <ul class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-sm">
                    <?php foreach ($site['navigation'] as $item): ?>
                        <li>
                            <a href="#<?= e($item['id']) ?>" class="text-slate-600 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="<?= e($site['resume']['view_url']) ?>" class="text-slate-600 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                            Resume / CV
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Social Links -->
            <div class="md:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-900 dark:text-white mb-4">
                    Connect
                </h3>
                <div class="flex flex-wrap gap-2.5">
                    <?php foreach ($site['socials'] as $social): ?>
                        <?php $isExternal = str_starts_with($social['url'], 'http'); ?>
                        <a
                            href="<?= e($social['url']) ?>"
                            <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:border-blue-500 hover:text-blue-600 hover:-translate-y-0.5 dark:border-slate-800 dark:bg-navy-900 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-all"
                            aria-label="<?= e($social['name']) ?>"
                            title="<?= e($social['name']) ?><?= !empty($social['is_placeholder']) ? ' (Update link in config/site.php)' : '' ?>"
                        >
                            <?= icon($social['icon'], 'w-4 h-4') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                    <?= icon('map-pin', 'w-3.5 h-3.5 text-blue-600 dark:text-blue-400 shrink-0') ?>
                    <span><?= e($site['profile']['location']) ?></span>
                </p>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
            <p>&copy; <?= e($year) ?> <?= e($site['profile']['full_name']) ?>. All rights reserved.</p>
            <p>Crafted with PHP, Tailwind CSS &amp; clean semantic HTML.</p>
        </div>
    </div>
</footer>

<!-- Floating Back-to-Top Button -->
<button
    type="button"
    id="back-to-top"
    aria-label="Back to top"
    class="fixed bottom-6 right-6 z-40 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-navy-900 text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-500 shadow-lg shadow-navy-950/20 opacity-0 pointer-events-none translate-y-3 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
>
    <?= icon('arrow-up', 'w-5 h-5') ?>
</button>

<!-- Toast Notification Container -->
<div id="toast-container" aria-live="polite" class="fixed bottom-6 left-4 sm:left-6 z-[110] flex flex-col gap-2 pointer-events-none max-w-xs sm:max-w-sm"></div>

<!-- Interactive Quick Command Palette (Ctrl+K) -->
<?php
$paletteActions = [];
foreach ($site['navigation'] as $nav) {
    $paletteActions[] = [
        'group' => 'Navigation',
        'label' => 'Go to ' . $nav['label'],
        'hint' => '#' . $nav['id'],
        'type' => 'section',
        'target' => $nav['id'],
    ];
}
foreach ($projects['items'] ?? [] as $proj) {
    $paletteActions[] = [
        'group' => 'Projects',
        'label' => 'Preview ' . $proj['title'],
        'hint' => $proj['category_label'],
        'type' => 'project',
        'target' => $proj['id'],
    ];
}
foreach ($services['items'] ?? [] as $svc) {
    $paletteActions[] = [
        'group' => 'Services',
        'label' => 'Inquire: ' . $svc['title'],
        'hint' => $svc['tag'],
        'type' => 'service',
        'target' => $svc['title'],
    ];
}
$paletteActions[] = [
    'group' => 'Quick Actions',
    'label' => 'Copy Email (' . $site['contact']['email'] . ')',
    'hint' => 'Clipboard',
    'type' => 'copy',
    'target' => $site['contact']['email'],
    'copyLabel' => 'Email address',
];
$paletteActions[] = [
    'group' => 'Quick Actions',
    'label' => 'Copy Phone (' . $site['contact']['phone'] . ')',
    'hint' => 'Clipboard',
    'type' => 'copy',
    'target' => $site['contact']['phone'],
    'copyLabel' => 'Phone number',
];
$paletteActions[] = [
    'group' => 'Quick Actions',
    'label' => 'Toggle Light / Dark Theme',
    'hint' => 'Appearance',
    'type' => 'theme',
    'target' => 'toggle',
];
$paletteActions[] = [
    'group' => 'Quick Actions',
    'label' => 'Open Printable Resume / CV',
    'hint' => 'resume.php',
    'type' => 'url',
    'target' => $site['resume']['view_url'],
];
?>
<script id="command-palette-data" type="application/json">
    <?= json_encode($paletteActions, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>

<div
    id="command-palette"
    class="modal-backdrop fixed inset-0 z-[120] flex items-start justify-center pt-[12vh] px-4 bg-navy-950/70 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-label="Quick navigation and actions"
>
    <div class="modal-panel w-full max-w-xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 shadow-2xl overflow-hidden">
        <div class="flex items-center gap-3 px-4 py-3.5 border-b border-slate-200 dark:border-slate-800">
            <span class="text-slate-400 dark:text-slate-500"><?= icon('search', 'w-4 h-4') ?></span>
            <input
                type="text"
                id="command-palette-input"
                placeholder="Jump to section, preview a project, inquire about a service..."
                autocomplete="off"
                class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none"
            >
            <button
                type="button"
                data-close-palette
                class="font-mono-code text-[11px] px-2 py-1 rounded-md border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white"
            >
                ESC
            </button>
        </div>
        <div id="command-palette-list" class="max-h-80 overflow-y-auto p-2 space-y-1"></div>
        <div class="px-4 py-2.5 border-t border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-navy-950/70 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span>Use <kbd class="font-mono-code px-1 rounded bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-700">&uarr;</kbd> <kbd class="font-mono-code px-1 rounded bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-700">&darr;</kbd> and <kbd class="font-mono-code px-1 rounded bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-700">Enter</kbd></span>
            <span>Shortcut: <kbd class="font-mono-code px-1 rounded bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-700">Ctrl+K</kbd></span>
        </div>
    </div>
</div>

<script src="assets/js/app.js" defer></script>
</body>
</html>
