<?php
declare(strict_types=1);

/**
 * Printable / Save-as-PDF Resume & Curriculum Vitae
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

$site = load_data('config/site.php');
$skills = load_data('data/skills.php');
$projects = load_data('data/projects.php');
$experience = load_data('data/experience.php');
$education = load_data('data/education.php');

$profile = $site['profile'];
$contact = $site['contact'];
$autoPrint = isset($_GET['print']) && $_GET['print'] === '1';
$pageTitle = 'Resume / CV';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($profile['full_name']) ?> — Resume / CV</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .resume-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-8 px-4 sm:px-6">
    <!-- Action Toolbar -->
    <div class="no-print max-w-4xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-blue-500 hover:text-blue-600 transition-colors shadow-sm">
            <?= icon('arrow-left', 'w-4 h-4') ?>
            <span>Back to Portfolio</span>
        </a>

        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-sm transition-colors"
        >
            <?= icon('printer', 'w-4 h-4') ?>
            <span>Print / Save as PDF</span>
        </button>
    </div>

    <!-- Resume Sheet -->
    <main class="resume-sheet max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-xl p-8 sm:p-12 space-y-8">
        <!-- Header -->
        <header class="border-b-2 border-slate-900 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    <?= e($profile['full_name']) ?>
                </h1>
                <p class="mt-1.5 text-base font-semibold text-blue-700">
                    <?= e($profile['headline']) ?>
                </p>
            </div>
            <div class="text-xs sm:text-sm text-slate-600 sm:text-right space-y-1">
                <p><?= e($contact['location']) ?></p>
                <p><?= e($contact['email']) ?></p>
                <p><?= e($contact['phone']) ?></p>
            </div>
        </header>

        <!-- Professional Summary -->
        <section class="space-y-2">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Professional Summary</h2>
            <p class="text-sm text-slate-700 leading-relaxed">
                <?= e($profile['about_paragraphs'][0]) ?> <?= e($profile['about_paragraphs'][1]) ?>
            </p>
        </section>

        <!-- Education -->
        <section class="space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700 border-b border-slate-200 pb-1.5">Education</h2>
            <?php foreach ($education['education'] as $edu): ?>
                <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                    <div>
                        <h3 class="text-base font-bold text-slate-900"><?= e($edu['degree']) ?></h3>
                        <p class="text-sm font-medium text-slate-700"><?= e($edu['institution']) ?> &middot; <?= e($edu['location']) ?></p>
                    </div>
                    <span class="text-xs font-semibold text-slate-500"><?= e($edu['period']) ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Experience -->
        <section class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700 border-b border-slate-200 pb-1.5">Professional Experience</h2>
            <?php foreach ($experience as $exp): ?>
                <div class="space-y-1.5">
                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                        <div>
                            <h3 class="text-base font-bold text-slate-900"><?= e($exp['role']) ?></h3>
                            <p class="text-sm font-medium text-slate-600"><?= e($exp['organization']) ?> &middot; <?= e($exp['location']) ?></p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500"><?= e($exp['period']) ?></span>
                    </div>
                    <ul class="list-disc pl-5 space-y-1 text-sm text-slate-700">
                        <?php foreach ($exp['responsibilities'] as $resp): ?>
                            <li><?= e($resp) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Selected Projects -->
        <section class="space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700 border-b border-slate-200 pb-1.5">Selected Projects</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($projects['items'] as $proj): ?>
                    <div class="rounded-xl border border-slate-200 p-3.5">
                        <h3 class="text-sm font-bold text-slate-900"><?= e($proj['title']) ?></h3>
                        <p class="text-xs font-medium text-blue-700"><?= e($proj['subtitle']) ?></p>
                        <p class="mt-1 text-xs text-slate-600 leading-relaxed"><?= e($proj['summary']) ?></p>
                        <p class="mt-2 text-[11px] font-medium text-slate-500">
                            Tech: <?= e(implode(', ', $proj['technologies'])) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Technical Skills -->
        <section class="space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700 border-b border-slate-200 pb-1.5">Technical Skills</h2>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($skills['items'] as $skill): ?>
                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 text-xs font-medium">
                        <?= e($skill['name']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (!empty($education['certifications'])): ?>
            <!-- Certifications -->
            <section class="space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700 border-b border-slate-200 pb-1.5">Certifications &amp; Training</h2>
                <ul class="space-y-1.5 text-sm text-slate-700">
                    <?php foreach ($education['certifications'] as $cert): ?>
                        <li>
                            <span class="font-semibold text-slate-900"><?= e($cert['title']) ?></span>
                            &mdash; <?= e($cert['issuer']) ?> (<?= e($cert['date']) ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </main>

    <?php if ($autoPrint): ?>
        <script>
            window.addEventListener('load', function () {
                window.setTimeout(function () { window.print(); }, 300);
            });
        </script>
    <?php endif; ?>
</body>
</html>
