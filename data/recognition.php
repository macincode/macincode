<?php
// Macincode — Recognition, rankings, public profiles, academic work and corporate registries.
// Reference snapshot: 2026-12-30 (Entity: Macincode Technologies Private Limited, CIN: U72900TZ2021PTC037552).
// Keep `claim_type` and `status` accurate so recognition.php never renders unverified claims or labels listings as awards.
return [
    'meta' => [
        'entity'        => 'Macincode Technologies Private Limited',
        'cin'           => 'U72900TZ2021PTC037552',
        'last_verified' => '2026-12-30',
        'last_verified_label' => '30 December 2026',
    ],

    // Section A — Startup ecosystem ranking (StartupBlink)
    'ranking' => [
        'name'          => 'StartupBlink — Salem Startup Ecosystem',
        'claim_type'    => 'ranking',
        'status'        => 'source_verified',
        'score'         => '66',
        'rank'          => '9',
        'rank_label'    => '#9 in Salem',
        'category'      => 'Software & Data — Enterprise Technology',
        'url'           => 'https://www.startupblink.com/top-startups/salem-in',
        'index_url'     => 'https://www.startupblink.com/global-startup-ecosystem-index',
        'display_label' => 'Ranked listing',
        'cta_label'     => 'View StartupBlink Salem listing',
        'description'   => 'Macincode is featured on StartupBlink’s Salem startup ecosystem directory with an SB Score of 66 in the Software & Data — Enterprise Technology category, covering enterprise mobility solutions, marketing automation, CRM development and tailor-made SaaS platforms for SMEs.',
        'image'         => 'images/recognition/macincode-startupblink.webp',
        'image_width'   => 1200,
        'image_height'  => 800,
        'image_alt'     => 'Macincode listing summary on StartupBlink: SB Score 66, Software & Data — Enterprise Technology',
        'image_caption' => 'Visual summary of Macincode’s StartupBlink listing. Verified snapshot (30 December 2026): 9th in the Salem startup ecosystem directory with an SB Score of 66 in Software & Data — Enterprise Technology. References to India, South Asia and Global reflect the broader StartupBlink ecosystem map, not a company-level ranking for Macincode.',
        'last_verified' => '2026-12-30',
    ],

    // Section B — Government recognition (hidden until $SHOW_DPIIT is true and certificate details are verified)
    'government' => [
        [
            'id'            => 'dpiit',
            'name'          => 'DPIIT Startup Recognition',
            'claim_type'    => 'government_recognition',
            'status'        => 'certificate_verification_required',
            'entity_name'   => 'Macincode Technologies Private Limited',
            'cin'           => 'U72900TZ2021PTC037552',
            'cert_number'   => '', // Populate from official DPIIT / Startup India certificate
            'cert_date'     => '', // Populate from official certificate
            'cert_asset'    => '', // Optional local image/PDF path after verification
            'official_url'  => '', // Prefer official Startup India record URL over third-party aggregator
            'reference_url' => 'https://www.thecompanycheck.com/company/macincode-technologies-private-limited/U72900TZ2021PTC037552',
            'display_label' => 'DPIIT recognition',
            'description'   => 'Formal startup recognition status (not an award). Published only after the official DPIIT / Startup India certificate is checked against the legal entity name and CIN.',
            'last_verified' => '2026-12-30',
        ],
    ],

    // Section C — International technology & agency directories (NOT awards)
    'directories' => [
        [
            'name'          => 'Clutch',
            'claim_type'    => 'directory_listing',
            'status'        => 'source_verified',
            'icon'          => 'fa-building-columns',
            'display_label' => 'Listed on Clutch',
            'url'           => 'https://clutch.co/profile/macincode-technologies-private',
            'cta_label'     => 'View Clutch profile',
            'scope'         => 'Android, iOS, Flutter, React Native, React, Angular, Node.js, Python, PHP, CRM, SaaS, RPA and enterprise architecture.',
            'description'   => 'Macincode maintains a company profile on Clutch presenting its software engineering, mobile application, CRM, SaaS and automation services.',
            'note'          => 'Directory listing (not yet reviewed in the 30 Dec 2026 snapshot).',
            'last_verified' => '2026-12-30',
        ],
        [
            'name'          => 'GoodFirms',
            'claim_type'    => 'directory_listing',
            'status'        => 'source_verified',
            'icon'          => 'fa-layer-group',
            'display_label' => 'Listed on GoodFirms',
            'url'           => 'https://www.goodfirms.co/company/macincode-technologies-private-limited',
            'cta_label'     => 'View GoodFirms profile',
            'scope'         => 'Mobile app development, web development, software development, testing, DevOps, cloud, AI and RPA services.',
            'description'   => 'Macincode is listed on GoodFirms as a technology partner, covering software development, mobile applications, DevOps, cloud and AI-related services.',
            'note'          => 'Directory listing (no reviews submitted in the 30 Dec 2026 snapshot).',
            'last_verified' => '2026-12-30',
        ],
        [
            'name'          => 'Vendry',
            'claim_type'    => 'agency_marketplace',
            'status'        => 'source_verified',
            'icon'          => 'fa-briefcase',
            'display_label' => 'Featured agency profile',
            'url'           => 'https://www.vendry.io/agency/macincode-technologies-private-limited',
            'cta_label'     => 'View Vendry profile',
            'scope'         => '7 published case studies across Analytics & Data, Email & Lifecycle, and Creative & Production.',
            'description'   => 'Macincode is featured on Vendry’s agency marketplace, with published project case studies across analytics and data, email and lifecycle, and creative production.',
            'note'          => 'Case-study outcomes shown on Vendry are self-reported within those case studies, not independently audited.',
            'last_verified' => '2026-12-30',
        ],
    ],

    // Section D — Institutional and academic engagement
    'academic' => [
        [
            'id'            => 'sathyabama-consultancy',
            'name'          => 'Sathyabama Institute of Science and Technology',
            'claim_type'    => 'academic_consultancy',
            'status'        => 'source_verified',
            'icon'          => 'fa-graduation-cap',
            'display_label' => 'Documented consultancy engagement',
            'project_title' => 'Vision Based Detection and analysis of Human Activities for Macincode Technologies',
            'source_label'  => 'Campus Insights, Issue 1, 2023–24',
            'url'           => 'https://www.sathyabama.ac.in/sites/default/files/2024-02/Campus%20Insights%20Issue%201%202023-24.pdf#page=11',
            'cta_label'     => 'View Campus Insights PDF (p. 11)',
            'secondary_url'   => 'https://www.sathyabama.ac.in/sites/default/files/2024-05/Final.pdf#page=284',
            'secondary_label' => 'View institutional consultancy report PDF (p. 284)',
            'description'   => 'Sathyabama Institute of Science and Technology has publicly documented a consultancy project involving Macincode Technologies on vision-based detection and analysis of human activities.',
            'note'          => 'Documented consultancy engagement, not an award or formal endorsement.',
            'last_verified' => '2026-12-30',
        ],
        [
            'id'            => 'pride-sathyabama',
            'name'          => 'PRIDE — Sathyabama Institute of Science and Technology',
            'claim_type'    => 'training_association',
            'status'        => 'source_document_available_scope_to_confirm',
            'icon'          => 'fa-chalkboard-user',
            'display_label' => 'Training and mini-project association',
            'source_label'  => 'Publicly indexed certificate document',
            'url'           => 'https://sist.sathyabama.ac.in/sist_naac/documents/1.3.4/1923pt-b.tech-it-batchno-162.pdf#page=5',
            'cta_label'     => 'View certificate PDF (p. 5)',
            'description'   => 'Macincode has conducted professional learning and mini-project activities associated with PRIDE at Sathyabama Institute of Science and Technology.',
            'note'          => 'Scope, dates and name/logo permission pending confirmation before publishing as a current association.',
            'last_verified' => '2026-12-30',
        ],
    ],

    // Section E — Professional and portfolio presence
    'profiles' => [
        [
            'name'          => 'LinkedIn',
            'claim_type'    => 'professional_profile',
            'status'        => 'source_verified',
            'icon'          => 'fa-brands fa-linkedin-in',
            'display_label' => 'Follow Macincode',
            'url'           => 'https://in.linkedin.com/company/macincode',
            'cta_label'     => 'Follow Macincode on LinkedIn',
            'description'   => 'Follow Macincode on LinkedIn for company news, product launches, engineering updates and insights.',
            'last_verified' => '2026-12-30',
        ],
        [
            'name'          => 'Behance',
            'claim_type'    => 'portfolio',
            'status'        => 'source_verified',
            'icon'          => 'fa-brands fa-behance',
            'display_label' => 'Explore our portfolio',
            'url'           => 'https://www.behance.net/macincotechnol',
            'cta_label'     => 'View Macincode on Behance',
            'description'   => 'Explore selected creative and digital work from Macincode Technologies on Behance.',
            'last_verified' => '2026-12-30',
        ],
    ],

    // Corporate information databases (reference only — NOT recognition platforms)
    'registries' => [
        [
            'name' => 'The Company Check',
            'url'  => 'https://www.thecompanycheck.com/company/macincode-technologies-private-limited/U72900TZ2021PTC037552',
        ],
        [
            'name' => 'ZaubaCorp',
            'url'  => 'https://www.zaubacorp.com/MACINCODE-TECHNOLOGIES-PRIVATE-LIMITED-U72900TZ2021PTC037552',
        ],
        [
            'name' => 'Tofler',
            'url'  => 'https://www.tofler.in/macincode-technologies-private-limited/company/U72900TZ2021PTC037552',
        ],
    ],
];
