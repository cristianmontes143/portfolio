<?php
declare(strict_types=1);
$hasCertifications = !empty($education['certifications']);
?>
<section id="education" class="py-20 sm:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading -->
        <div class="max-w-2xl mb-14" data-reveal>
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <?= $hasCertifications ? 'Education &amp; Certifications' : 'Education' ?>
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                <?= $hasCertifications ? 'Academic Foundation &amp; Professional Development' : 'Academic Background' ?>
            </h2>
        </div>

        <?php if ($hasCertifications): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Academic Degree Column -->
                <div class="lg:col-span-5 space-y-5" data-reveal>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                        <?= icon('graduation-cap', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                        <span>Academic Background</span>
                    </h3>

                    <?php foreach ($education['education'] as $edu): ?>
                        <article class="portfolio-card rounded-2xl border border-blue-200/80 dark:border-blue-500/30 bg-gradient-to-br from-blue-50/70 via-white to-white dark:from-navy-800/80 dark:via-navy-950 dark:to-navy-950 p-6 sm:p-7 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                    <?= icon('graduation-cap', 'w-6 h-6') ?>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                    <?= e($edu['status']) ?>
                                </span>
                            </div>

                            <div>
                                <h4 class="text-xl font-bold text-navy-900 dark:text-white leading-snug">
                                    <?= e($edu['degree']) ?>
                                </h4>
                                <p class="mt-1 text-base font-semibold text-blue-600 dark:text-blue-400">
                                    <?= e($edu['institution']) ?>
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="inline-flex items-center gap-1.5 font-mono-code">
                                        <?= icon('clock', 'w-3.5 h-3.5') ?>
                                        <?= e($edu['period']) ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <?= icon('map-pin', 'w-3.5 h-3.5') ?>
                                        <?= e($edu['location']) ?>
                                    </span>
                                </div>
                            </div>

                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                <?= e($edu['description']) ?>
                            </p>

                            <div class="pt-2 border-t border-slate-200/80 dark:border-slate-800">
                                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2.5">
                                    Core Study Areas
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($edu['focus_areas'] as $area): ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-white dark:bg-navy-900 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800">
                                            <?= e($area) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Certifications & Trainings Column -->
                <div class="lg:col-span-7 space-y-5" data-reveal data-reveal-delay="100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                        <?= icon('award', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                        <span>Certifications &amp; Training</span>
                    </h3>

                    <div class="grid grid-cols-1 gap-4">
                        <?php foreach ($education['certifications'] as $cert): ?>
                            <article class="portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-navy-950/70 p-5 sm:p-6">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="flex items-start gap-3.5">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-800 text-blue-600 dark:text-blue-400">
                                            <?= icon('award', 'w-5 h-5') ?>
                                        </div>
                                        <div>
                                            <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                                                <?= e($cert['category']) ?>
                                            </span>
                                            <h4 class="text-base font-bold text-navy-900 dark:text-white mt-0.5">
                                                <?= e($cert['title']) ?>
                                            </h4>
                                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">
                                                <?= e($cert['issuer']) ?>
                                            </p>
                                        </div>
                                    </div>

                                    <span class="font-mono-code text-xs font-medium px-2.5 py-1 rounded-md bg-white dark:bg-navy-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 shrink-0 self-start">
                                        <?= e($cert['date']) ?>
                                    </span>
                                </div>

                                <p class="mt-3 text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                    <?= e($cert['description']) ?>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Clean Full-Width Education Showcase (when no certifications are listed) -->
            <div class="space-y-6" data-reveal>
                <?php foreach ($education['education'] as $edu): ?>
                    <article class="portfolio-card rounded-3xl border border-blue-200/80 dark:border-blue-500/30 bg-gradient-to-br from-blue-50/70 via-white to-white dark:from-navy-800/80 dark:via-navy-950 dark:to-navy-950 p-7 sm:p-10">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                            <div class="lg:col-span-7 space-y-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                                        <?= icon('graduation-cap', 'w-6 h-6') ?>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                        <?= e($edu['status']) ?>
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-2xl sm:text-3xl font-bold text-navy-900 dark:text-white leading-snug">
                                        <?= e($edu['degree']) ?>
                                    </h3>
                                    <p class="mt-1.5 text-lg font-semibold text-blue-600 dark:text-blue-400">
                                        <?= e($edu['institution']) ?>
                                    </p>
                                    <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                        <span class="inline-flex items-center gap-1.5 font-mono-code">
                                            <?= icon('clock', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                                            <?= e($edu['period']) ?>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <?= icon('map-pin', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                                            <?= e($edu['location']) ?>
                                        </span>
                                    </div>
                                </div>

                                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed pt-1">
                                    <?= e($edu['description']) ?>
                                </p>
                            </div>

                            <div class="lg:col-span-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white/80 dark:bg-navy-900/80 p-5 sm:p-6 space-y-3.5">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                                    <?= icon('book-open', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                                    <span>Core Study Areas</span>
                                </h4>
                                <ul class="space-y-2.5">
                                    <?php foreach ($edu['focus_areas'] as $area): ?>
                                        <li class="flex items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-slate-200">
                                            <span class="text-blue-600 dark:text-blue-400 shrink-0">
                                                <?= icon('check-circle', 'w-4 h-4') ?>
                                            </span>
                                            <span><?= e($area) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
