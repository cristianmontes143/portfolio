<?php
declare(strict_types=1);
$profile = $site['profile'];
?>
<section id="home" class="relative overflow-hidden pt-28 pb-20 sm:pt-36 sm:pb-28 bg-grid-pattern">
    <div class="hero-ambient-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            <!-- Left Content -->
            <div class="lg:col-span-7 space-y-7" data-reveal>
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border border-blue-200/80 bg-blue-50/90 text-blue-700 dark:border-blue-500/25 dark:bg-blue-500/10 dark:text-blue-300 text-xs font-semibold tracking-wide">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 status-dot"></span>
                    <span><?= e($profile['availability_status']) ?></span>
                </div>

                <div class="space-y-3">
                    <p class="text-sm sm:text-base font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                        Hello, I&rsquo;m
                    </p>
                    <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold tracking-tight text-navy-900 dark:text-white leading-[1.1]">
                        <?= e($profile['full_name']) ?>
                    </h1>
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-lg sm:text-xl font-semibold text-slate-700 dark:text-slate-200">
                        <span class="text-slate-500 dark:text-slate-400 font-medium">Role:</span>
                        <span class="inline-flex items-center text-blue-600 dark:text-blue-400">
                            <span
                                id="hero-role-rotator"
                                data-roles="<?= e(json_encode($profile['roles'])) ?>"
                            ><?= e($profile['roles'][0]) ?></span>
                            <span class="typewriter-caret" aria-hidden="true"></span>
                        </span>
                    </div>
                </div>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    <?= e($profile['hero_summary']) ?>
                </p>

                <!-- Quick Credentials Row -->
                <div class="flex flex-wrap gap-3 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/80 dark:bg-navy-900/80 border border-slate-200 dark:border-slate-800">
                        <?= icon('graduation-cap', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                        <span>BS Computer Science &middot; <?= e($profile['school']) ?></span>
                    </span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/80 dark:bg-navy-900/80 border border-slate-200 dark:border-slate-800">
                        <?= icon('map-pin', 'w-4 h-4 text-blue-600 dark:text-blue-400') ?>
                        <span><?= e($profile['location']) ?></span>
                    </span>
                </div>

                <!-- Primary Call-to-Action Buttons -->
                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <a
                        href="#projects"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl font-semibold text-sm sm:text-base bg-blue-600 text-white hover:bg-blue-700 dark:hover:bg-blue-500 shadow-lg shadow-blue-600/25 hover:-translate-y-0.5 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    >
                        <span>View My Projects</span>
                        <?= icon('arrow-right', 'w-4 h-4') ?>
                    </a>
                    <a
                        href="#contact"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl font-semibold text-sm sm:text-base border border-slate-300 bg-white text-slate-800 hover:border-blue-500 hover:text-blue-600 dark:border-slate-700 dark:bg-navy-900 dark:text-slate-100 dark:hover:border-blue-500 dark:hover:text-blue-400 hover:-translate-y-0.5 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    >
                        <?= icon('mail', 'w-4 h-4') ?>
                        <span>Contact Me</span>
                    </a>
                </div>

                <!-- Social Links -->
                <div class="pt-3 flex items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Follow
                    </span>
                    <span class="h-px w-8 bg-slate-300 dark:bg-slate-700" aria-hidden="true"></span>
                    <div class="flex items-center gap-2.5">
                        <?php foreach ($site['socials'] as $social): ?>
                            <?php $isExternal = str_starts_with($social['url'], 'http'); ?>
                            <a
                                href="<?= e($social['url']) ?>"
                                <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-blue-500 hover:text-blue-600 hover:-translate-y-0.5 dark:border-slate-800 dark:bg-navy-900 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-all"
                                aria-label="<?= e($social['name']) ?>"
                                title="<?= e($social['name']) ?>"
                            >
                                <?= icon($social['icon'], 'w-4 h-4') ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Profile Visual Card -->
            <div class="lg:col-span-5" data-reveal data-reveal-delay="120">
                <div class="relative mx-auto max-w-sm lg:max-w-none">
                    <!-- Subtle decorative accent layer -->
                    <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-tr from-blue-600/20 via-sky-400/10 to-transparent blur-2xl" aria-hidden="true"></div>

                    <div data-tilt-card class="spotlight-card relative rounded-3xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-navy-900 p-3 shadow-2xl shadow-navy-950/10 dark:shadow-black/40">
                        <div class="relative overflow-hidden rounded-2xl aspect-[5/6] bg-navy-900">
                            <img
                                src="<?= e($profile['photo']) ?>"
                                alt="<?= e($profile['full_name']) ?> portrait"
                                class="h-full w-full object-cover object-top"
                                loading="eager"
                            >
                        </div>

                        <!-- Bottom Floating Info Strip -->
                        <div class="mt-3 grid grid-cols-2 gap-2.5">
                            <div class="rounded-xl bg-slate-50 dark:bg-navy-850 border border-slate-200/80 dark:border-slate-800 px-3.5 py-2.5">
                                <span class="block text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Current Role
                                </span>
                                <span class="mt-0.5 block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white truncate">
                                    IT Admin &amp; Educator
                                </span>
                            </div>
                            <div class="rounded-xl bg-slate-50 dark:bg-navy-850 border border-slate-200/80 dark:border-slate-800 px-3.5 py-2.5">
                                <span class="block text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Core Stack
                                </span>
                                <span class="mt-0.5 block text-xs sm:text-sm font-semibold text-blue-600 dark:text-blue-400 truncate">
                                    PHP &middot; Laravel &middot; SQL
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
