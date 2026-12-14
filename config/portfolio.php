<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
| Everything the site shows lives here. To add a project, skill or link,
| edit this file – no Vue code needs to change. PortfolioController passes
| it to the Home page as Inertia props.
*/

$github = 'https://github.com/its-hamzaawan';

return [

    'profile' => [
        'name' => 'Hamza Awan',
        'role' => 'Laravel & PHP developer',
        'location' => 'Shahpur Sadar, Pakistan',
        'company' => 'NBThub',
        'email' => 'itshamzaawan1@gmail.com',
        'github' => $github,
        'linkedin' => 'https://www.linkedin.com/in/hamza-awan-b5a601414/',
        'leetcode' => $github.'/leetcode-solutions',
        'photo' => '/images/hamza.jpg',
        'motto' => 'Build useful software, automate repetitive work, and keep learning.',
    ],

    'stats' => [
        ['value' => 100, 'suffix' => '+', 'label' => 'LeetCode solved'],
        ['value' => 2, 'suffix' => '', 'label' => 'Client sites shipped'],
        ['text' => 'NBThub', 'label' => 'Current role'],
    ],

    'principles' => ['Easy to understand', 'Maintainable', 'Practical', 'Scalable', 'Useful in the real world'],

    'skills' => [
        ['icon' => 'php', 'title' => 'Backend', 'items' => ['PHP', 'Laravel', 'Node.js', 'Express.js', 'JavaScript', 'REST APIs', 'Third-party APIs']],
        ['icon' => 'ui', 'title' => 'Frontend', 'items' => ['Vue.js', 'React.js', 'Tailwind CSS']],
        ['icon' => 'db', 'title' => 'Databases', 'items' => ['MySQL', 'PostgreSQL', 'SQLite']],
        ['icon' => 'bot', 'title' => 'Automation', 'items' => ['Puppeteer', 'Browser automation', 'Workflow automation', 'Carrier portal automation']],
        ['icon' => 'git', 'title' => 'Tools', 'items' => ['Git', 'GitHub', 'Postman', 'VS Code', 'Linux']],
    ],

    'experience' => [
        'company' => 'NBThub',
        'title' => 'Software developer · Laravel, Vue, Node.js',
        'points' => [
            ['icon' => 'API', 'title' => 'Multi-carrier API integrations', 'text' => 'Connecting insurance carriers and property data services to a Laravel + Vue quoting platform and handling every response they send back.'],
            ['icon' => 'bot', 'title' => 'Browser automation', 'text' => 'Puppeteer bots that fill carrier portals from an API payload and return the premium automatically.'],
            ['icon' => 'fix', 'title' => 'Real bugs, real users', 'text' => 'Validation, document handling, QA fixes and new features, shipped through pull requests and code review.'],
        ],
    ],

    // Delivered to paying clients – live links and source.
    'client_projects' => [
        ['title' => 'Khalil Optik', 'tone' => 'blue', 'text' => 'Website delivered to an optical store client.', 'tags' => ['Client project', 'Responsive'],
            'live' => 'https://khaliloptik.free.nf/', 'code' => $github.'/khalil-optik'],
        ['title' => 'Iron-X Gym', 'tone' => 'green', 'text' => 'Website delivered to a gym client.', 'tags' => ['Client project', 'Netlify'],
            'live' => 'https://iron-x.netlify.app/', 'code' => $github.'/Iron-Gym'],
    ],

    // Company work – private code, shown by name only (no links).
    'private_projects' => [
        ['title' => 'Orion180 Flood Automation Bot', 'text' => 'Automates the Orion180 flood insurance quote from an API payload and returns the premium.', 'tags' => ['Node.js', 'Puppeteer']],
        ['title' => 'Insurance Quote Platform', 'text' => 'Laravel + Vue quoting platform with multi-carrier and property data integrations.', 'tags' => ['Laravel', 'Vue.js', 'REST APIs']],
    ],

    'practice_projects' => [
        ['title' => 'University Management System', 'text' => 'Native Android app: students, departments, fees, dashboard and search.', 'repo' => $github.'/University-Management-System'],
        ['title' => 'Chopnblok', 'text' => 'Restaurant website built with Laravel.', 'repo' => $github.'/chopnblok'],
        ['title' => 'Wiggles Insurance', 'text' => 'Insurance company website.', 'repo' => $github.'/wiggles-insurance'],
        ['title' => 'Honline E-commerce Store', 'text' => 'Online store practice project.', 'repo' => $github.'/Honline-Ecommerce-Store'],
        ['title' => 'LeetCode Solutions', 'text' => '100+ problems solved, with my solutions.', 'repo' => $github.'/leetcode-solutions'],
    ],

    'hobbies' => [
        ['icon' => '▶', 'title' => 'Video editing', 'text' => 'Telling stories through visuals.'],
        ['icon' => '⚽', 'title' => 'Football', 'text' => 'Keeps me strong, sharp and disciplined.'],
        ['icon' => '↗', 'title' => 'Always learning', 'text' => 'New frameworks, AI tools and automation.'],
    ],

    'stack_marquee' => ['Laravel', 'PHP', 'Vue.js', 'Node.js', 'Puppeteer', 'Express.js', 'MySQL', 'PostgreSQL', 'Tailwind CSS', 'React', 'REST APIs', 'Git'],
];
