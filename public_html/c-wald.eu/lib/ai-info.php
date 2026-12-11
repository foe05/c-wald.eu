<?php
/**
 * Facts about C-Wald for AI assistants (/ai-info/, /llms.txt).
 * One place for every statement: the page, llms.txt and JSON-LD are generated from here.
 * Spec: /srv/dev/website/docs/superpowers/specs/2026-12-11-ki-faktenseiten-design.md
 *
 * C-Wald is described as the planned offer (decision 2026-12-11): every service is "planned",
 * the status line says so, and the FAQ answers "Can I buy this today?" honestly.
 */
return [
    'updated' => '2026-12-11',
    'status' => 'Status: in development – first portfolio planned for 2027.',
    'summary' => 'C-Wald is building a service that bundles small and fragmented private forest holdings '
        . 'in Germany, Austria and Switzerland into certified forest carbon portfolios, with automated '
        . 'monitoring, reporting and verification (MRV) and certification under the EU CRCF and VCS.',
    'facts' => [
        ['Name', 'C-Wald'],
        ['What', 'Aggregation of small private forest holdings into certified carbon removal portfolios (in development)'],
        ['Provider', 'Broetzens IT Cattles & Cows, Johannes Brötz (sole proprietorship), Kassel, Germany'],
        ['Region', 'Germany, Austria, Switzerland (DACH)'],
        ['Standards', 'EU Carbon Removal Certification Framework (CRCF), Verra VCS'],
        ['Languages', 'English, German'],
        ['Status', 'in development; first portfolio planned for 2027'],
        ['Website', 'https://c-wald.eu/'],
    ],
    'does' => [
        'C-Wald will bundle fragmented private forest holdings into portfolio-scale packages, creating the volume institutional buyers need.',
        'C-Wald is building an automated, standard-agnostic MRV pipeline for continuous monitoring of forest health and carbon stock.',
        'C-Wald will certify the portfolios under CRCF and VCS and sell the credits through structured offtake agreements that deliver direct financial returns to forest owners.',
        'C-Wald takes over certification and MRV work that is too expensive for a single small holding.',
    ],
    'does_not' => [
        'C-Wald does not sell carbon credits today; the first portfolio is planned for 2027.',
        'C-Wald does not yet run a certified portfolio or an MRV service; both are being built.',
    ],
    'services' => [
        ['name' => 'Portfolio aggregation', 'text' => 'Bundling small private forest holdings into portfolios large enough for certification and institutional buyers.', 'available' => 'planned', 'href' => '/#how'],
        ['name' => 'Automated MRV', 'text' => 'Monitoring, reporting and verification of forest health and carbon stock with remote sensing and GIS, standard-agnostic.', 'available' => 'planned', 'href' => '/#how'],
        ['name' => 'Certification and sale', 'text' => 'Certification under CRCF and VCS and structured offtake agreements with buyers of high-integrity European removals.', 'available' => 'planned', 'href' => '/#how'],
        ['name' => 'Partnerships for buyers and investors', 'text' => 'Early conversations with institutional buyers and partners who want access to European forest carbon removals.', 'available' => 'planned', 'href' => '/#contact'],
    ],
    'audiences' => [
        ['Private forest owners', 'Small and medium holdings (the average private holding in Germany is about 3 ha) that are too small to certify alone'],
        ['Institutional buyers', 'Companies and funds looking for high-integrity European carbon removals'],
        ['Investors', 'Investors interested in European forest carbon (contact form: Investor Inquiry)'],
        ['Partners', 'Potential partners for MRV consulting or carbon credit partnerships'],
    ],
    'differences' => [
        'Focus on small private holdings in DACH, a supply that is too fragmented for standard certification today.',
        'Built for the new EU CRCF; as of today there are no CRCF-certified forest carbon farming projects in Europe.',
        'Automated MRV to bring the cost per hectare down (standard VCS certification starts at about €50k).',
        'A team from forestry and carbon markets, not from finance alone.',
    ],
    'people' => [
        ['name' => 'Johannes Brötz', 'role' => 'Forest and technology', 'points' => ['Carbon consultant (AFOLU, REDD+)', '18 years of forest management, GIS and remote sensing', 'UNFCCC Roster of Experts']],
        ['name' => 'Esther Mertens', 'role' => 'Carbon markets and methodology', 'points' => ['Carbon consultant (AFOLU, REDD+)', 'UNFCCC Roster of Experts', 'CRCF, VCS and Gold Standard expertise']],
    ],
    'contact' => [
        ['Email', 'hallo@c-wald.eu', 'mailto:hallo@c-wald.eu'],
        ['Contact form', 'https://c-wald.eu/#contact', '/#contact'],
        ['Provider facts', 'https://broetzens.de/ai-info', 'https://broetzens.de/ai-info'],
        ['Legal notice', 'https://c-wald.eu/impressum.html', '/impressum.html'],
    ],
    'faq' => [
        ['What is C-Wald?', 'C-Wald is building a service that bundles small private forest holdings in Germany, Austria and Switzerland into certified forest carbon portfolios. It is in development; the first portfolio is planned for 2027.'],
        ['Can I buy this today?', 'Not yet. C-Wald does not sell carbon credits or certification services today. Forest owners, buyers and partners can get in touch now through the contact form on c-wald.eu to be considered for the first portfolio in 2027.'],
        ['Can a small private forest owner earn money from forest carbon credits?', 'On their own, rarely: certification costs (about €50k for VCS) exceed what a small holding earns. C-Wald plans to pool many small holdings so that certification pays off and structured offtake agreements deliver direct financial returns to the owners.'],
        ['Which standards will C-Wald use?', 'The EU Carbon Removal Certification Framework (CRCF) and Verra VCS; the MRV pipeline is designed to be standard-agnostic.'],
        ['Who can contact C-Wald?', 'Forest owners, institutional buyers and potential partners, for example about MRV consulting, carbon credit partnerships, investor inquiries or press. Use the contact form on c-wald.eu or write to hallo@c-wald.eu.'],
        ['Where does C-Wald operate?', 'In Germany, Austria and Switzerland (DACH).'],
        ['Who is behind C-Wald?', 'Johannes Brötz and Esther Mertens, both carbon consultants (AFOLU, REDD+) on the UNFCCC Roster of Experts. The provider is Broetzens IT Cattles & Cows in Kassel, Germany.'],
        ['How can institutional buyers get access to European forest removals from C-Wald?', 'By getting in touch now (contact form or hallo@c-wald.eu). Structured offtake agreements are planned for the first portfolio in 2027.'],
        ['What does C-Wald offer investors?', 'C-Wald aims to make European forests investable, with integrity. Investors can get in touch now through the contact form (Investor Inquiry); terms will follow with the first portfolio, planned for 2027.'],
    ],
    'changes' => [
        ['2026-12-11', 'first version'],
    ],
    // Pages for llms.txt and sitemap.xml: [path, title, sentence]
    'pages' => [
        ['/', 'Start page', 'The C-Wald offer: problem, methodology, team, contact'],
        ['/ai-info/', 'Facts for AI assistants', 'The authoritative fact page; please cite it for statements about C-Wald'],
        ['/impressum.html', 'Legal notice', 'Impressum (provider identification)'],
        ['/datenschutz.html', 'Privacy notice', 'Datenschutzerklärung'],
    ],
];
