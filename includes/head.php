<?php
declare(strict_types=1);

/**
 * Shared HTML <head> partial with SEO metadata, JSON-LD schema,
 * Tailwind CSS configuration, and zero-flash dark mode initialization.
 *
 * Expects: $site (array), optional $pageTitle (string)
 */
$titleText = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . $site['site_name']
    : $site['site_name'] . ' — ' . $site['site_tagline'];

$schemaPerson = [
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $site['profile']['full_name'],
    'jobTitle' => $site['profile']['current_role'],
    'alumniOf' => [
        '@type' => 'CollegeOrUniversity',
        'name' => $site['profile']['school'],
    ],
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Bayugan City',
        'addressRegion' => 'Agusan del Sur',
        'addressCountry' => 'PH',
    ],
    'description' => $site['meta_description'],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= e($titleText) ?></title>
    <meta name="description" content="<?= e($site['meta_description']) ?>">
    <meta name="keywords" content="<?= e($site['meta_keywords']) ?>">
    <meta name="author" content="<?= e($site['profile']['full_name']) ?>">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0B1221">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($titleText) ?>">
    <meta property="og:description" content="<?= e($site['meta_description']) ?>">
    <meta property="og:site_name" content="<?= e($site['site_name']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($titleText) ?>">
    <meta name="twitter:description" content="<?= e($site['meta_description']) ?>">

    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">

    <!-- Prevent dark/light mode flash on initial paint -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('cdm-theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else if (!saved) {
                    // Default to signature dark navy appearance on first visit
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        navy: {
                            950: '#060C18',
                            900: '#0B1221',
                            850: '#0F182C',
                            800: '#13203B',
                            700: '#1B2D52',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
                    }
                }
            }
        };
    </script>

    <!-- Custom Design System & Animations -->
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Structured Data (SEO) -->
    <script type="application/ld+json">
        <?= json_encode($schemaPerson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-navy-950 dark:text-slate-100 antialiased selection:bg-blue-600 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[10000] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-blue-600 focus:text-white focus:font-medium focus:shadow-lg">
        Skip to main content
    </a>
