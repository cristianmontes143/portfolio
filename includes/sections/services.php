<?php
declare(strict_types=1);
$customIdea = $services['custom_idea'];
?>
<section id="services" class="py-20 sm:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading & Quick Industry Filters -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12" data-reveal>
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    <?= e($services['eyebrow']) ?>
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                    <?= e($services['title']) ?>
                </h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <?= e($services['subtitle']) ?>
                </p>
            </div>

            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter services by industry">
                <?php foreach ($services['categories'] as $catKey => $catLabel): ?>
                    <button
                        type="button"
                        data-service-filter="<?= e($catKey) ?>"
                        aria-pressed="<?= $catKey === 'all' ? 'true' : 'false' ?>"
                        class="filter-btn <?= $catKey === 'all' ? 'is-active' : '' ?> px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:border-blue-400 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-900 dark:text-slate-300 dark:hover:border-blue-500/60 dark:hover:text-blue-400 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    >
                        <?= e($catLabel) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Responsive Service Cards Grid (centered final row for visual balance) -->
        <div class="flex flex-wrap justify-center gap-6">
            <?php foreach ($services['items'] as $index => $service): ?>
                <article
                    data-service-card
                    data-service-category="<?= e($service['category'] ?? 'all') ?>"
                    data-reveal
                    data-reveal-delay="<?= e((string) (($index % 3) * 70)) ?>"
                    class="portfolio-card spotlight-card group relative w-full md:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900/90 p-6 sm:p-7 flex flex-col justify-between gap-6 overflow-hidden"
                >
                    <!-- Subtle decorative top accent bar on hover -->
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-sky-400 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true"></div>

                    <div class="space-y-5">
                        <!-- Icon & Category Tag -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20 dark:group-hover:bg-blue-600 dark:group-hover:text-white transition-all duration-300">
                                <?= icon($service['icon'], 'w-5 h-5') ?>
                            </div>
                            <span class="font-mono-code text-[11px] font-medium px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 dark:bg-navy-800 dark:text-slate-300">
                                <?= e($service['tag']) ?>
                            </span>
                        </div>

                        <!-- Title & Target Clients -->
                        <div>
                            <h3 class="text-lg sm:text-xl font-bold text-navy-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                <?= e($service['title']) ?>
                            </h3>
                            <p class="mt-2 text-xs sm:text-sm font-medium text-blue-700/90 dark:text-blue-300/90 bg-blue-50/70 dark:bg-blue-500/10 border border-blue-100/80 dark:border-blue-500/15 rounded-lg px-3 py-2 leading-snug">
                                <?= e($service['target_clients']) ?>
                            </p>
                        </div>

                        <!-- Key Features -->
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2.5">
                                Key Features
                            </span>
                            <ul class="space-y-2">
                                <?php foreach ($service['features'] as $feature): ?>
                                    <li class="flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                                        <span class="mt-0.5 text-blue-600 dark:text-blue-400 shrink-0">
                                            <?= icon('check-circle', 'w-4 h-4') ?>
                                        </span>
                                        <span><?= e($feature) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Service CTA Button -->
                    <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800">
                        <a
                            href="#contact"
                            data-service-inquiry="<?= e($service['title']) ?>"
                            class="inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-navy-900 text-white hover:bg-blue-600 dark:bg-blue-600/90 dark:hover:bg-blue-500 shadow-sm hover:shadow-blue-600/25 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        >
                            <span><?= e($services['cta_label']) ?></span>
                            <?= icon('arrow-right', 'w-4 h-4 transition-transform group-hover:translate-x-0.5') ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Custom Idea Callout Banner -->
        <div
            data-reveal
            class="mt-12 relative overflow-hidden rounded-3xl border border-blue-200/80 dark:border-blue-500/30 bg-gradient-to-br from-navy-900 via-navy-850 to-navy-800 text-white p-8 sm:p-10 shadow-xl shadow-navy-950/15 dark:shadow-black/40"
        >
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-blue-500/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -left-16 -bottom-16 h-56 w-56 rounded-full bg-sky-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/15 border border-blue-400/30 text-blue-300 text-xs font-semibold tracking-wide">
                        <?= icon('lightbulb', 'w-3.5 h-3.5') ?>
                        <span>Custom Web Solutions</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                        <?= e($customIdea['title']) ?>
                    </h3>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        <?= e($customIdea['description']) ?>
                    </p>
                </div>

                <div class="shrink-0">
                    <a
                        href="#contact"
                        data-service-inquiry="<?= e($customIdea['inquiry_label']) ?>"
                        class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl text-sm sm:text-base font-semibold bg-blue-600 text-white hover:bg-blue-500 shadow-lg shadow-blue-600/30 hover:-translate-y-0.5 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400"
                    >
                        <?= icon('mail', 'w-4 h-4') ?>
                        <span><?= e($customIdea['button_label']) ?></span>
                        <?= icon('arrow-right', 'w-4 h-4') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
