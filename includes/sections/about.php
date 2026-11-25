<?php
declare(strict_types=1);
$profile = $site['profile'];
?>
<section id="about" class="py-20 sm:py-28 bg-white dark:bg-navy-900/60 border-y border-slate-200/70 dark:border-slate-800/70">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading -->
        <div class="max-w-2xl mb-14" data-reveal>
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                About Me
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                Bridging Software Engineering, IT Infrastructure &amp; Education
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Narrative & Goals -->
            <div class="lg:col-span-7 space-y-6" data-reveal>
                <div class="space-y-4 text-slate-600 dark:text-slate-300 leading-relaxed text-base">
                    <?php foreach ($profile['about_paragraphs'] as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- Career Goals -->
                <div class="pt-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-navy-900 dark:text-white mb-4 flex items-center gap-2">
                        <?= icon('sparkles', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                        <span>Career Goals &amp; Focus Areas</span>
                    </h3>
                    <ul class="space-y-3">
                        <?php foreach ($profile['career_goals'] as $goal): ?>
                            <li class="flex items-start gap-3 text-sm sm:text-base text-slate-600 dark:text-slate-300">
                                <span class="mt-0.5 text-blue-600 dark:text-blue-400 shrink-0">
                                    <?= icon('check-circle', 'w-4 h-4') ?>
                                </span>
                                <span><?= e($goal) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Resume / CV Actions -->
                <div class="pt-4 flex flex-wrap items-center gap-3.5">
                    <a
                        href="<?= e($site['resume']['download_url']) ?>"
                        class="inline-flex items-center gap-2.5 px-5 py-3 rounded-xl text-sm font-semibold bg-navy-900 text-white hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-500 shadow-sm transition-all"
                    >
                        <?= icon('download', 'w-4 h-4') ?>
                        <span>Download / Print Resume</span>
                    </a>
                    <a
                        href="<?= e($site['resume']['view_url']) ?>"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold border border-slate-300 text-slate-700 hover:border-blue-500 hover:text-blue-600 dark:border-slate-700 dark:text-slate-200 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-all"
                    >
                        <?= icon('file-text', 'w-4 h-4') ?>
                        <span>View Full CV</span>
                    </a>
                </div>
            </div>

            <!-- Structured Profile Snapshot Card -->
            <div class="lg:col-span-5 space-y-5" data-reveal data-reveal-delay="100">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-navy-950/70 p-6 sm:p-7 space-y-5">
                    <h3 class="text-base font-bold text-navy-900 dark:text-white flex items-center justify-between">
                        <span>Quick Profile</span>
                        <span class="font-mono-code text-xs font-medium px-2.5 py-1 rounded-md bg-blue-100/80 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                            BSCS
                        </span>
                    </h3>

                    <dl class="divide-y divide-slate-200/80 dark:divide-slate-800 text-sm">
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Full Name</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white text-right"><?= e($profile['full_name']) ?></dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Location</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white text-right"><?= e($profile['location']) ?></dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Degree</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white text-right"><?= e($profile['degree']) ?></dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">University</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white text-right"><?= e($profile['school']) ?></dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Current Role</dt>
                            <dd class="font-semibold text-blue-600 dark:text-blue-400 text-right"><?= e($profile['current_role']) ?></dd>
                        </div>
                    </dl>
                </div>

                <!-- Three Pillars Highlight -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center">
                        <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <?= icon('code', 'w-5 h-5') ?>
                        </div>
                        <span class="block text-xs font-bold text-slate-900 dark:text-white">Web Dev</span>
                        <span class="block text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Full-Stack</span>
                    </div>
                    <div class="portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center">
                        <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <?= icon('server', 'w-5 h-5') ?>
                        </div>
                        <span class="block text-xs font-bold text-slate-900 dark:text-white">IT Admin</span>
                        <span class="block text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Systems &amp; Net</span>
                    </div>
                    <div class="portfolio-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center">
                        <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <?= icon('book-open', 'w-5 h-5') ?>
                        </div>
                        <span class="block text-xs font-bold text-slate-900 dark:text-white">Educator</span>
                        <span class="block text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">CS Instruction</span>
                    </div>
                </div>
                <!-- Interactive Portfolio Snapshot Counters (derived from live data) -->
                <div class="grid grid-cols-3 gap-3">
                    <a href="#skills" class="portfolio-card spotlight-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center hover:border-blue-500/60 transition-colors">
                        <span class="block font-display text-2xl font-extrabold text-blue-600 dark:text-blue-400" data-counter-target="<?= e((string) count($skills['items'])) ?>">0</span>
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Core Skills</span>
                    </a>
                    <a href="#projects" class="portfolio-card spotlight-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center hover:border-blue-500/60 transition-colors">
                        <span class="block font-display text-2xl font-extrabold text-blue-600 dark:text-blue-400" data-counter-target="<?= e((string) count($projects['items'])) ?>">0</span>
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Featured Projects</span>
                    </a>
                    <a href="#services" class="portfolio-card spotlight-card rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 p-4 text-center hover:border-blue-500/60 transition-colors">
                        <span class="block font-display text-2xl font-extrabold text-blue-600 dark:text-blue-400" data-counter-target="<?= e((string) count($services['items'])) ?>">0</span>
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mt-0.5">Web Solutions</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
