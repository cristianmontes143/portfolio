<?php
declare(strict_types=1);

/**
 * Portfolio Projects Catalog
 *
 * Easily add a new project by duplicating an array entry below.
 * - Set 'demo_url' to your live URL (or leave empty to open the interactive Project Details preview).
 * - Set 'source_url' to your GitHub repository URL (or leave empty to show repository placeholder info).
 */
return [
    'categories' => [
        'all' => 'All Projects',
        'web-app' => 'Web Applications',
        'education-sys' => 'Education Systems',
        'it-tools' => 'IT & Utility Systems',
    ],
    'items' => [
        [
            'id' => 'courtbook',
            'title' => 'CourtBook',
            'subtitle' => 'Pickleball Court Booking System',
            'category' => 'web-app',
            'category_label' => 'Web Application',
            'status' => 'Featured Project',
            'image' => 'assets/images/project-courtbook.jpg',
            'summary' => 'A web-based reservation platform designed to streamline pickleball court scheduling, real-time slot availability, and booking administration.',
            'description' => 'CourtBook simplifies how players reserve pickleball courts and how facility managers oversee daily schedules. Designed to prevent double bookings and eliminate manual logbooks, it offers structured time-slot selection, instant reservation summaries, and administrative schedule management.',
            'highlights' => [
                'Real-time court availability grid with conflict-free time slot selection',
                'Streamlined booking workflow for players and schedule oversight for administrators',
                'Structured relational database for courts, bookings, and user schedules',
                'Responsive layout tailored for both desktop management and mobile bookings',
            ],
            'technologies' => ['PHP', 'Laravel', 'Tailwind CSS', 'JavaScript', 'PostgreSQL'],
            'demo_url' => 'https://courtbook-ysnb.onrender.com/',
            'source_url' => 'https://github.com/cristianmontes143', // Update with exact repo URL
            'source_is_placeholder' => true,
        ],
        [
            'id' => 'adsco-library-qr',
            'title' => 'ADSCO Library QR Attendance System',
            'subtitle' => 'QR-Based Institutional Attendance Tracker',
            'category' => 'education-sys',
            'category_label' => 'Education System',
            'status' => 'Featured Project',
            'image' => 'assets/images/project-adsco-qr.jpg',
            'summary' => 'A fast, paperless library check-in and attendance monitoring web application powered by QR code scanning and automated visitor logs.',
            'description' => 'Built to modernize library entry tracking, the ADSCO Library QR Attendance System replaces handwritten log sheets with rapid QR code scanning. Staff can monitor live visitor entries, review timestamped attendance logs, and generate organized usage summaries.',
            'highlights' => [
                'Fast QR code check-in and check-out logging with timestamp verification',
                'Real-time attendance dashboard displaying daily visitor counts and logs',
                'Searchable historical records for institutional library reporting',
                'Clean, low-friction interface optimized for front-desk terminals',
            ],
            'technologies' => ['PHP', 'JavaScript', 'HTML5 / CSS3', 'Bootstrap', 'MySQL'],
            'demo_url' => 'https://qrcode-attendance-sytem.onrender.com/',
            'source_url' => 'https://github.com/cristianmontes143',
            'source_is_placeholder' => true,
        ],
        [
            'id' => 'karaoke-queue',
            'title' => 'Karaoke Queue',
            'subtitle' => 'Live Song Request & Singer Queue Management App',
            'category' => 'web-app',
            'category_label' => 'Web Application',
            'status' => 'Featured Project',
            'image' => 'assets/images/project-karaoke-queue.jpg',
            'summary' => 'An interactive web application for managing karaoke song requests, tracking who is currently singing, and keeping the up-next lineup organized in real time.',
            'description' => 'Karaoke Queue replaces paper song slips and manual turn-tracking with a clean, mobile-friendly web queue. Singers can submit song requests quickly while hosts manage the current performer, advance the lineup smoothly, and keep events flowing without confusion.',
            'highlights' => [
                'Clear "Now Singing" spotlight paired with an organized up-next singer queue',
                'Quick song request submission form tailored for mobile and desktop devices',
                'Simple queue management controls for advancing or updating song entries',
                'Deployed live on Render for instant access at gatherings, parties, and karaoke nights',
            ],
            'technologies' => ['PHP', 'JavaScript', 'HTML5 / CSS3', 'Tailwind CSS'],
            'demo_url' => 'https://karaoke-queue-u97e.onrender.com/',
            'source_url' => 'https://github.com/cristianmontes143',
            'source_is_placeholder' => true,
        ],
        [
            'id' => 'student-grading-system',
            'title' => 'Student Grading Management System',
            'subtitle' => 'Academic Records & Grade Computation Portal',
            'category' => 'education-sys',
            'category_label' => 'Education System',
            'status' => 'Featured Project',
            'image' => 'assets/images/project-grading.jpg',
            'summary' => 'An academic management application that automates grade computation, tracks student performance metrics, and organizes term records.',
            'description' => 'The Student Grading Management System supports educators in recording assessments, computing weighted grades accurately, and maintaining well-structured student academic records. It reduces manual spreadsheet errors while giving instructors a clear view of class performance.',
            'highlights' => [
                'Automated weighted grade calculation across quizzes, exams, and term periods',
                'Organized student, subject, and class section record management',
                'Class performance overview with pass-rate indicators and printable summaries',
                'Role-aware access design with structured server-side validation',
            ],
            'technologies' => ['PHP', 'Laravel', 'PostgreSQL', 'Tailwind CSS', 'JavaScript'],
            'demo_url' => '',
            'source_url' => 'https://github.com/cristianmontes143',
            'source_is_placeholder' => true,
        ],
        [
            'id' => 'web-development-suite',
            'title' => 'Custom Web & IT Utility Projects',
            'subtitle' => 'Responsive Portals, Dashboards & Institutional Tools',
            'category' => 'it-tools',
            'category_label' => 'IT & Web Tools',
            'status' => 'Ongoing Collection',
            'image' => 'assets/images/project-web-suite.jpg',
            'summary' => 'A growing collection of modular web interfaces, internal administrative utilities, and database-backed tools built for everyday operational efficiency.',
            'description' => 'Beyond flagship applications, I continuously develop smaller web tools, responsive institutional pages, and internal IT utilities that simplify data entry, reporting, and workstation support tasks. Each project emphasizes clean code structure, speed, and usability.',
            'highlights' => [
                'Modular PHP and frontend templates built for easy maintenance and reuse',
                'Responsive UI components crafted with Tailwind CSS and Bootstrap',
                'Database-driven forms with secure input validation and sanitization',
                'Structured template ready to expand with future published repositories',
            ],
            'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'WordPress', 'Tailwind CSS', 'Git'],
            'demo_url' => '',
            'source_url' => 'https://github.com/cristianmontes143',
            'source_is_placeholder' => true,
        ],
    ],
];
