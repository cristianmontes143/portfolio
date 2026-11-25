<?php
declare(strict_types=1);
?>
<section id="projects" class="py-20 sm:py-28 bg-white dark:bg-navy-900/60 border-y border-slate-200/70 dark:border-slate-800/70">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Heading & Interactive Search/Category Controls -->
        <div class="space-y-6 mb-10" data-reveal>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600 dark:text-blue-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        Portfolio
                    </span>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-navy-900 dark:text-white">
                        Featured Projects &amp; Systems
                    </h2>
                    <p class="mt-3 text-slate-600 dark:text-slate-400">
                        A curated showcase of web applications and institutional systems built for usability, structured data management, and real-world workflows.
                    </p>
                </div>

                <!-- Live Search Input -->
                <div class="w-full lg:w-72">
                    <label for="project-search" class="sr-only">Search projects or technologies</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400 dark:text-slate-500">
                            <?= icon('search', 'w-4 h-4') ?>
                        </span>
                        <input
                            type="search"
                            id="project-search"
                            placeholder="Filter by name or tech (e.g. Laravel, QR)..."
                            class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-navy-950 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                        >
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects by category">
                    <?php foreach ($projects['categories'] as $catKey => $catLabel): ?>
                        <button
                            type="button"
                            data-project-filter="<?= e($catKey) ?>"
                            aria-pressed="<?= $catKey === 'all' ? 'true' : 'false' ?>"
                            class="filter-btn <?= $catKey === 'all' ? 'is-active' : '' ?> px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:border-blue-400 hover:text-blue-600 dark:border-slate-800 dark:bg-navy-950 dark:text-slate-300 dark:hover:border-blue-500/60 dark:hover:text-blue-400 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        >
                            <?= e($catLabel) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <span id="projects-count-label" class="font-mono-code text-xs text-slate-500 dark:text-slate-400">
                    Showing <?= e((string) count($projects['items'])) ?> of <?= e((string) count($projects['items'])) ?> projects
                </span>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
            <?php foreach ($projects['items'] as $index => $project): ?>
                <?php
                $searchHaystack = strtolower(
                    $project['title'] . ' ' . $project['subtitle'] . ' ' . $project['summary'] . ' ' . implode(' ', $project['technologies'])
                );
                ?>
                <article
                    data-project-card
                    data-project-category="<?= e($project['category']) ?>"
                    data-project-search="<?= e($searchHaystack) ?>"
                    data-reveal
                    data-reveal-delay="<?= e((string) (($index % 2) * 90)) ?>"
                    class="portfolio-card spotlight-card group rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-navy-950/90 overflow-hidden flex flex-col"
                >
                    <!-- Thumbnail -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-navy-900 border-b border-slate-200/80 dark:border-slate-800">
                        <img
                            src="<?= e($project['image']) ?>"
                            alt="<?= e($project['title']) ?> interface preview"
                            class="project-thumb-img h-full w-full object-cover"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/75 via-transparent to-transparent opacity-70 group-hover:opacity-85 transition-opacity"></div>

                        <div class="absolute top-3.5 left-3.5 flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-navy-950/80 text-white backdrop-blur-md border border-white/10">
                                <?= e($project['category_label']) ?>
                            </span>
                        </div>

                        <button
                            type="button"
                            data-open-project="<?= e($project['id']) ?>"
                            class="absolute bottom-3.5 right-3.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/95 text-navy-900 hover:bg-blue-600 hover:text-white shadow-md transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        >
                            <?= icon('eye', 'w-3.5 h-3.5') ?>
                            <span>Quick Preview</span>
                        </button>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                        <div class="space-y-3">
                            <div>
                                <h3 class="text-xl font-bold text-navy-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    <?= e($project['title']) ?>
                                </h3>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400 mt-1">
                                    <?= e($project['subtitle']) ?>
                                </p>
                            </div>

                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                <?= e($project['summary']) ?>
                            </p>

                            <!-- Interactive Tech Stack Badges (click to filter) -->
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <?php foreach ($project['technologies'] as $tech): ?>
                                    <button
                                        type="button"
                                        data-tech-pill="<?= e($tech) ?>"
                                        title="Filter projects using <?= e($tech) ?>"
                                        class="font-mono-code px-2.5 py-1 text-[11px] font-medium rounded-md bg-white text-slate-700 border border-slate-200 hover:border-blue-500 hover:text-blue-600 dark:bg-navy-900 dark:text-slate-300 dark:border-slate-800 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-colors"
                                    >
                                        <?= e($tech) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800 flex flex-wrap items-center gap-2.5">
                            <?php if (!empty($project['demo_url'])): ?>
                                <a
                                    href="<?= e($project['demo_url']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700 dark:hover:bg-blue-500 transition-colors"
                                >
                                    <?= icon('external-link', 'w-3.5 h-3.5') ?>
                                    <span>Live Demo</span>
                                </a>
                            <?php else: ?>
                                <button
                                    type="button"
                                    data-open-project="<?= e($project['id']) ?>"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700 dark:hover:bg-blue-500 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                >
                                    <?= icon('eye', 'w-3.5 h-3.5') ?>
                                    <span>Live Demo / Details</span>
                                </button>
                            <?php endif; ?>

                            <a
                                href="<?= e($project['source_url'] ?: 'https://github.com/cristianmontes143') ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-slate-300 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-600 dark:border-slate-700 dark:bg-navy-900 dark:text-slate-200 dark:hover:border-blue-500 dark:hover:text-blue-400 transition-colors"
                                title="<?= !empty($project['source_is_placeholder']) ? 'Update repository link in data/projects.php' : 'View Source Code on GitHub' ?>"
                            >
                                <?= icon('github', 'w-3.5 h-3.5') ?>
                                <span>Source Code</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Empty Search State -->
        <div id="projects-empty-state" class="hidden mt-8 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50/80 dark:bg-navy-950/60 p-8 text-center space-y-3">
            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                No projects match your current filter or search query.
            </p>
            <button
                type="button"
                id="reset-project-filters"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-blue-600 text-white hover:bg-blue-500 transition-colors"
            >
                Reset Filters
            </button>
        </div>
    </div>

    <!-- Structured JSON Payload for Interactive Project Modal -->
    <script id="projects-json-data" type="application/json">
        <?= json_encode($projects['items'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>

    <!-- Project Details & Preview Modal -->
    <div
        id="project-modal"
        class="modal-backdrop fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-navy-950/75 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="modal-project-title"
    >
        <div class="modal-panel relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-900 shadow-2xl">
            <button
                type="button"
                data-close-modal
                aria-label="Close project details"
                class="absolute top-4 right-4 z-10 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-navy-950/75 text-white hover:bg-blue-600 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                <?= icon('x', 'w-4 h-4') ?>
            </button>

            <div class="aspect-[16/9] w-full overflow-hidden bg-navy-950 border-b border-slate-200 dark:border-slate-800">
                <img id="modal-project-image" src="" alt="" class="h-full w-full object-cover">
            </div>

            <div class="p-6 sm:p-8 space-y-5">
                <div>
                    <span id="modal-project-category" class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300"></span>
                    <h3 id="modal-project-title" class="mt-2 text-2xl font-bold text-navy-900 dark:text-white"></h3>
                    <p id="modal-project-subtitle" class="text-sm font-medium text-blue-600 dark:text-blue-400 mt-0.5"></p>
                </div>

                <p id="modal-project-description" class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed"></p>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-2.5">
                        Key Features &amp; Scope
                    </h4>
                    <ul id="modal-project-highlights" class="space-y-2"></ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-2.5">
                        Technologies Used
                    </h4>
                    <div id="modal-project-tech" class="flex flex-wrap gap-2"></div>
                </div>

                <p id="modal-project-note" class="hidden text-xs text-slate-500 dark:text-slate-400 rounded-xl bg-slate-50 dark:bg-navy-950 border border-slate-200 dark:border-slate-800 px-3.5 py-2.5">
                    Tip: Add your live deployment URL and exact GitHub repository link inside <code class="font-mono-code text-blue-600 dark:text-blue-400">data/projects.php</code>.
                </p>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            id="modal-project-demo"
                            href="#"
                            class="hidden inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-blue-600 text-white hover:bg-blue-500 transition-colors"
                        >
                            <?= icon('external-link', 'w-4 h-4') ?>
                            <span>Open Live Demo</span>
                        </a>
                        <a
                            id="modal-project-source"
                            href="https://github.com/cristianmontes143"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                        >
                            <?= icon('github', 'w-4 h-4') ?>
                            <span>View Source Code</span>
                        </a>
                    </div>
                    <button
                        type="button"
                        data-close-modal
                        class="px-4 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-colors"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
