<?php
declare(strict_types=1);
?>
<section id="skills" class="py-20 sm:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading & Category Filters -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12" data-reveal>
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    Skills &amp; Technologies
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                    Technical Stack &amp; Core Capabilities
                </h2>
                <p class="mt-3 text-slate-600 dark:text-slate-400">
                    Practical experience spanning modern web application development, relational databases, computer science fundamentals, and IT systems administration.
                </p>
            </div>

            <!-- Interactive Category Filters -->
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter skills by category">
                <?php foreach ($skills['categories'] as $catKey => $catLabel): ?>
                    <button
                        type="button"
                        data-skill-filter="<?= e($catKey) ?>"
                        aria-pressed="<?= $catKey === 'all' ? 'true' : 'false' ?>"
                        class="filter-btn <?= $catKey === 'all' ? 'is-active' : '' ?> px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:border-blue-400 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-900 dark:text-slate-300 dark:hover:border-blue-500/60 dark:hover:text-blue-400 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    >
                        <?= e($catLabel) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Skill Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php foreach ($skills['items'] as $index => $skill): ?>
                <article
                    data-skill-card
                    data-skill-category="<?= e($skill['category']) ?>"
                    data-reveal
                    data-reveal-delay="<?= e((string) (($index % 4) * 60)) ?>"
                    class="portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900/90 p-6 flex flex-col justify-between gap-4"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20">
                                <?= icon($skill['icon'], 'w-5 h-5') ?>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-navy-900 dark:text-white">
                                        <?= e($skill['name']) ?>
                                    </h3>
                                    <span class="font-mono-code text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 dark:bg-navy-800 dark:text-slate-300">
                                        <?= e($skill['tag']) ?>
                                    </span>
                                </div>
                                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    <?= e($skill['description']) ?>
                                </p>
                            </div>
                        </div>
                        <span class="font-mono-code text-sm font-semibold text-blue-600 dark:text-blue-400 shrink-0">
                            <?= e((string) $skill['level']) ?>%
                        </span>
                    </div>

                    <!-- Progress Bar -->
                    <div
                        class="h-2 w-full rounded-full bg-slate-100 dark:bg-navy-800 overflow-hidden"
                        role="progressbar"
                        aria-label="<?= e($skill['name']) ?> proficiency"
                        aria-valuenow="<?= e((string) $skill['level']) ?>"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        <div
                            class="skill-bar-fill h-full rounded-full bg-gradient-to-r from-blue-600 to-sky-400"
                            data-skill-level="<?= e((string) $skill['level']) ?>"
                        ></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
