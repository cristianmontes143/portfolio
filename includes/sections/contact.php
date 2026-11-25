<?php
declare(strict_types=1);
$contact = $site['contact'];
$csrfToken = csrf_token();
?>
<section id="contact" class="py-20 sm:py-28 bg-white dark:bg-navy-900/60 border-t border-slate-200/70 dark:border-slate-800/70">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading -->
        <div class="max-w-2xl mb-14" data-reveal>
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                Contact Me
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                Let&rsquo;s Discuss Your Next Project or Opportunity
            </h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">
                Whether you&rsquo;re looking for a web developer, an IT administrator, or an education collaborator, feel free to send a message directly below.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Contact Details -->
            <div class="lg:col-span-5 space-y-5" data-reveal>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900/90 p-6 sm:p-7 space-y-5">
                    <h3 class="text-lg font-bold text-navy-900 dark:text-white">
                        Direct Contact Information
                    </h3>

                    <div class="space-y-4">
                        <div class="group flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50 dark:bg-navy-950/70 border border-slate-200/80 dark:border-slate-800 hover:border-blue-500 transition-colors">
                            <a href="mailto:<?= e($contact['email']) ?>" class="flex items-start gap-4 min-w-0 flex-1">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                    <?= icon('mail', 'w-5 h-5') ?>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Email Address
                                    </span>
                                    <span class="mt-0.5 block text-sm font-semibold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 break-all transition-colors">
                                        <?= e($contact['email']) ?>
                                    </span>
                                </div>
                            </a>
                            <button
                                type="button"
                                data-copy-text="<?= e($contact['email']) ?>"
                                data-copy-label="Email address"
                                aria-label="Copy email address"
                                title="Copy email address"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-navy-900 text-slate-500 hover:border-blue-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors"
                            >
                                <span data-copy-icon><?= icon('copy', 'w-4 h-4') ?></span>
                                <span data-copied-icon class="hidden text-emerald-500"><?= icon('check', 'w-4 h-4') ?></span>
                            </button>
                        </div>

                        <div class="group flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50 dark:bg-navy-950/70 border border-slate-200/80 dark:border-slate-800 hover:border-blue-500 transition-colors">
                            <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['phone'])) ?>" class="flex items-start gap-4 min-w-0 flex-1">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                    <?= icon('phone', 'w-5 h-5') ?>
                                </span>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Phone / Mobile
                                    </span>
                                    <span class="mt-0.5 block text-sm font-semibold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                        <?= e($contact['phone']) ?>
                                    </span>
                                </div>
                            </a>
                            <button
                                type="button"
                                data-copy-text="<?= e($contact['phone']) ?>"
                                data-copy-label="Phone number"
                                aria-label="Copy phone number"
                                title="Copy phone number"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-navy-900 text-slate-500 hover:border-blue-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors"
                            >
                                <span data-copy-icon><?= icon('copy', 'w-4 h-4') ?></span>
                                <span data-copied-icon class="hidden text-emerald-500"><?= icon('check', 'w-4 h-4') ?></span>
                            </button>
                        </div>

                        <div class="flex items-start gap-4 p-3.5 rounded-xl bg-slate-50 dark:bg-navy-950/70 border border-slate-200/80 dark:border-slate-800">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                <?= icon('map-pin', 'w-5 h-5') ?>
                            </span>
                            <div>
                                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Location
                                </span>
                                <span class="mt-0.5 block text-sm font-semibold text-slate-900 dark:text-white">
                                    <?= e($contact['location']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-3.5 rounded-xl bg-slate-50 dark:bg-navy-950/70 border border-slate-200/80 dark:border-slate-800">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                <?= icon('clock', 'w-5 h-5') ?>
                            </span>
                            <div>
                                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Response Time
                                </span>
                                <span class="mt-0.5 block text-sm font-semibold text-slate-900 dark:text-white">
                                    <?= e($contact['response_time']) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">
                            Social Profiles
                        </span>
                        <div class="flex flex-wrap gap-2.5">
                            <?php foreach ($site['socials'] as $social): ?>
                                <?php $isExternal = str_starts_with($social['url'], 'http'); ?>
                                <a
                                    href="<?= e($social['url']) ?>"
                                    <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:border-blue-500 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-950 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-colors"
                                >
                                    <?= icon($social['icon'], 'w-4 h-4') ?>
                                    <span><?= e($social['name']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Contact Form -->
            <div class="lg:col-span-7" data-reveal data-reveal-delay="100">
                <form
                    id="contact-form"
                    action="api/contact.php"
                    method="POST"
                    novalidate
                    class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900/90 p-6 sm:p-8 space-y-5 shadow-sm"
                >
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <!-- Honeypot anti-spam field -->
                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website">Leave this field blank</label>
                        <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div id="selected-service-banner" class="hidden">
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/90 px-4 py-3 text-sm text-blue-800 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="text-blue-600 dark:text-blue-400 shrink-0">
                                    <?= icon('sparkles', 'w-4 h-4') ?>
                                </span>
                                <span class="truncate">
                                    Inquiring about: <strong id="selected-service-name" class="font-semibold"></strong>
                                </span>
                            </div>
                            <button
                                type="button"
                                id="clear-selected-service"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:text-blue-900 dark:text-blue-300 dark:hover:text-white shrink-0"
                                aria-label="Clear selected service"
                            >
                                <?= icon('x', 'w-3.5 h-3.5') ?>
                                <span>Clear</span>
                            </button>
                        </div>
                    </div>

                    <div
                        id="contact-feedback"
                        role="status"
                        aria-live="polite"
                        class="hidden rounded-xl border px-4 py-3 text-sm font-medium"
                    ></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-name" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Your Name <span class="text-blue-600 dark:text-blue-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact-name"
                                name="name"
                                required
                                maxlength="100"
                                autocomplete="name"
                                placeholder="Juan Dela Cruz"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-navy-950 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-blue-500 focus:bg-white dark:focus:bg-navy-950 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition-all"
                            >
                            <p data-error-for="name" class="hidden mt-1.5 text-xs font-medium text-red-600 dark:text-red-400"></p>
                        </div>

                        <div>
                            <label for="contact-email" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Email Address <span class="text-blue-600 dark:text-blue-400">*</span>
                            </label>
                            <input
                                type="email"
                                id="contact-email"
                                name="email"
                                required
                                maxlength="150"
                                autocomplete="email"
                                placeholder="you@example.com"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-navy-950 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-blue-500 focus:bg-white dark:focus:bg-navy-950 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition-all"
                            >
                            <p data-error-for="email" class="hidden mt-1.5 text-xs font-medium text-red-600 dark:text-red-400"></p>
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                            Subject <span class="text-blue-600 dark:text-blue-400">*</span>
                        </label>
                        <input
                            type="text"
                            id="contact-subject"
                            name="subject"
                            required
                            maxlength="150"
                            placeholder="Web development inquiry, IT consultation, or collaboration"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-navy-950 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-blue-500 focus:bg-white dark:focus:bg-navy-950 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition-all"
                        >
                        <p data-error-for="subject" class="hidden mt-1.5 text-xs font-medium text-red-600 dark:text-red-400"></p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="contact-message" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                Message <span class="text-blue-600 dark:text-blue-400">*</span>
                            </label>
                            <span id="message-char-count" class="font-mono-code text-xs text-slate-400 dark:text-slate-500">
                                0 / 2000
                            </span>
                        </div>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            maxlength="2000"
                            placeholder="Tell me about your project, timeline, or how I can help..."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-navy-950 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-blue-500 focus:bg-white dark:focus:bg-navy-950 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition-all resize-y"
                        ></textarea>
                        <p data-error-for="message" class="hidden mt-1.5 text-xs font-medium text-red-600 dark:text-red-400"></p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                        <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                            <?= icon('shield-check', 'w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0') ?>
                            <span>Protected with CSRF verification and server-side sanitization.</span>
                        </p>

                        <button
                            type="submit"
                            id="contact-submit-btn"
                            class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700 dark:hover:bg-blue-500 shadow-lg shadow-blue-600/25 disabled:opacity-60 disabled:cursor-not-allowed transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 shrink-0"
                        >
                            <svg id="contact-submit-spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span id="contact-submit-label">Send Message</span>
                            <?= icon('send', 'w-4 h-4') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
