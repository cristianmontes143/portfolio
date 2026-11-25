<?php
declare(strict_types=1);
?>
<section id="experience" class="py-20 sm:py-28 bg-white dark:bg-navy-900/60 border-y border-slate-200/70 dark:border-slate-800/70">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading -->
        <div class="max-w-2xl mb-14" data-reveal>
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                Professional Experience
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                IT Administration &amp; Education Journey
            </h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">
                Combining hands-on institutional IT operations with dedicated computing instruction and mentorship.
            </p>
        </div>

        <!-- Modern Vertical Timeline -->
        <div class="relative pl-7 sm:pl-10 space-y-8 before:content-[''] before:absolute before:left-2.5 sm:before:left-3.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-gradient-to-b before:from-blue-600 before:via-blue-400/50 before:to-slate-200 dark:before:to-slate-800">
            <?php foreach ($experience as $index => $item): ?>
                <article
                    data-reveal
                    data-reveal-delay="<?= e((string) ($index * 90)) ?>"
                    class="relative portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900/90 p-6 sm:p-8"
                >
                    <!-- Timeline Node -->
                    <span class="absolute -left-[2.15rem] sm:-left-[2.7rem] top-7 flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-white ring-4 ring-slate-50 dark:ring-navy-950 shadow-sm">
                        <?= icon($item['icon'] ?? 'briefcase', 'w-3.5 h-3.5') ?>
                    </span>

                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-slate-200/80 dark:border-slate-800">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h3 class="text-xl font-bold text-navy-900 dark:text-white">
                                    <?= e($item['role']) ?>
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100 dark:bg-blue-500/15 dark:text-blue-300 dark:border-blue-500/25">
                                    <?= e($item['type']) ?>
                                </span>
                            </div>
                            <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">
                                <?= e($item['organization']) ?>
                            </p>
                        </div>

                        <div class="sm:text-right text-xs text-slate-500 dark:text-slate-400 space-y-1 shrink-0">
                            <div class="inline-flex items-center gap-1.5 font-mono-code font-medium text-slate-700 dark:text-slate-300">
                                <?= icon('clock', 'w-3.5 h-3.5 text-blue-600 dark:text-blue-400') ?>
                                <span><?= e($item['period']) ?></span>
                            </div>
                            <div class="flex sm:justify-end items-center gap-1.5">
                                <?= icon('map-pin', 'w-3.5 h-3.5') ?>
                                <span><?= e($item['location']) ?></span>
                            </div>
                        </div>
                    </div>

                    <p class="mt-4 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        <?= e($item['summary']) ?>
                    </p>

                    <ul class="mt-4 space-y-2.5">
                        <?php foreach ($item['responsibilities'] as $point): ?>
                            <li class="flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                                <span><?= e($point) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <?php foreach ($item['skills'] as $tag): ?>
                            <span class="font-mono-code px-2.5 py-1 text-[11px] font-medium rounded-md bg-slate-100 text-slate-700 dark:bg-navy-800 dark:text-slate-300">
                                <?= e($tag) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
