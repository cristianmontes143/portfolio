<?php
declare(strict_types=1);

/**
 * Cristian D. Montes — Personal Portfolio Website
 * Modular PHP entry point assembling reusable data and UI sections.
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

$site = load_data('config/site.php');
$skills = load_data('data/skills.php');
$projects = load_data('data/projects.php');
$services = load_data('data/services.php');
$experience = load_data('data/experience.php');
$education = load_data('data/education.php');

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/preloader.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main-content">
    <?php
    require __DIR__ . '/includes/sections/hero.php';
    require __DIR__ . '/includes/sections/about.php';
    require __DIR__ . '/includes/sections/skills.php';
    require __DIR__ . '/includes/sections/projects.php';
    require __DIR__ . '/includes/sections/services.php';
    require __DIR__ . '/includes/sections/experience.php';
    require __DIR__ . '/includes/sections/education.php';
    require __DIR__ . '/includes/sections/contact.php';
    ?>
</main>

<?php
require __DIR__ . '/includes/footer.php';
