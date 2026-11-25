<?php
declare(strict_types=1);

/**
 * Centralized Site Configuration
 * Update your personal details, contact info, social links, and SEO settings here.
 */
return [
    'site_name' => 'Cristian D. Montes',
    'site_tagline' => 'Computer Science Graduate • Web Developer • IT Administrator & Educator',
    'meta_description' => 'Personal portfolio of Cristian D. Montes — Bachelor of Science in Computer Science graduate from Caraga State University, Web Developer, IT Administrator, and Education Professional based in Bayugan City, Agusan del Sur, Philippines.',
    'meta_keywords' => 'Cristian D. Montes, Web Developer, IT Administrator, Computer Science, Caraga State University, Bayugan City, PHP, Laravel, WordPress, PostgreSQL, MySQL, Tailwind CSS, Portfolio',
    'base_url' => '', // Leave blank for automatic relative URLs, or set e.g. 'https://yourdomain.com'

    'profile' => [
        'full_name' => 'Cristian D. Montes',
        'short_name' => 'Cristian',
        'initials' => 'CDM',
        'headline' => 'IT Administrator, SHS Teacher & College Instructor, Web Developer',
        'roles' => [
            'Web Developer',
            'IT Administrator',
            'SHS Teacher & College Instructor',
            'Computer Science Graduate',
        ],
        'location' => 'Bayugan City, Agusan del Sur, Philippines',
        'degree' => 'Bachelor of Science in Computer Science',
        'school' => 'Caraga State University',
        'current_role' => 'IT Administrator & SHS/College Instructor (ADSCO)',
        'availability_status' => 'Open to collaborations, web projects & IT consulting',
        'photo' => 'assets/images/profile-placeholder.jpg',
        'photo_is_placeholder' => false,
        'hero_summary' => 'I design and build reliable web applications, administer institutional IT infrastructure, and empower learners through practical computing education.',
        'about_paragraphs' => [
            'I am Cristian D. Montes, a Bachelor of Science in Computer Science graduate from Caraga State University based in Bayugan City, Agusan del Sur, Philippines. My work sits at the intersection of software development, IT systems administration, and education.',
            'As a developer, I enjoy turning institutional and community workflows into fast, maintainable web applications—from booking platforms and QR-based attendance tools to academic grading systems and WordPress sites—using PHP, Laravel, modern JavaScript, Tailwind CSS, and relational databases like PostgreSQL and MySQL.',
            'In my day-to-day work as an IT Administrator and as a Senior High School Teacher and College Instructor at Agusan del Sur College, Inc. (ADSCO), I combine hands-on network and computer troubleshooting with clear technical instruction, helping organizations stay connected while guiding students toward stronger digital and programming literacy.',
        ],
        'career_goals' => [
            'Architect scalable, user-friendly web systems tailored for schools, local businesses, and organizations.',
            'Continuously refine expertise in full-stack PHP/Laravel development, modern frontend engineering, and database design.',
            'Strengthen IT infrastructure reliability, security practices, and accessible technology education in the community.',
        ],
    ],

    'contact' => [
        'email' => 'cristianmontes2301@gmail.com',
        'email_is_placeholder' => false,
        'phone' => '09514606179',
        'phone_is_placeholder' => false,
        'location' => 'Bayugan City, Agusan del Sur, Philippines',
        'response_time' => 'Typically responds within 24–48 hours',
    ],

    'socials' => [
        [
            'name' => 'GitHub',
            'handle' => '@cristianmontes143',
            'url' => 'https://github.com/cristianmontes143',
            'icon' => 'github',
            'is_placeholder' => false,
        ],
        [
            'name' => 'LinkedIn',
            'handle' => 'Cristian D. Montes',
            'url' => 'https://www.linkedin.com/',
            'icon' => 'linkedin',
            'is_placeholder' => true,
        ],
        [
            'name' => 'Facebook',
            'handle' => 'montes.cristian18',
            'url' => 'https://www.facebook.com/montes.cristian18',
            'icon' => 'facebook',
            'is_placeholder' => false,
        ],
        [
            'name' => 'Email',
            'handle' => 'cristianmontes2301@gmail.com',
            'url' => 'mailto:cristianmontes2301@gmail.com',
            'icon' => 'mail',
            'is_placeholder' => false,
        ],
    ],

    'navigation' => [
        ['id' => 'home', 'label' => 'Home'],
        ['id' => 'about', 'label' => 'About'],
        ['id' => 'skills', 'label' => 'Skills'],
        ['id' => 'projects', 'label' => 'Projects'],
        ['id' => 'services', 'label' => 'Services'],
        ['id' => 'experience', 'label' => 'Experience'],
        ['id' => 'education', 'label' => 'Education'],
        ['id' => 'contact', 'label' => 'Contact'],
    ],

    'resume' => [
        'view_url' => 'resume.php',
        'download_url' => 'resume.php?print=1',
    ],
];
