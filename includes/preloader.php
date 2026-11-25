<?php
declare(strict_types=1);
?>
<div id="page-preloader" role="status" aria-label="Loading portfolio">
    <div class="flex flex-col items-center gap-4">
        <div class="relative flex items-center justify-center">
            <div class="preloader-ring"></div>
            <span class="absolute text-xs font-bold tracking-wider text-navy-900 dark:text-white font-display">
                <?= e($site['profile']['initials']) ?>
            </span>
        </div>
        <span class="text-xs font-medium tracking-widest uppercase text-slate-500 dark:text-slate-400">
            Loading Portfolio
        </span>
    </div>
</div>
