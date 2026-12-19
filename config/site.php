<?php

/*
|--------------------------------------------------------------------------
| Azzure Marine Associates: site content
|--------------------------------------------------------------------------
|
| Verified content taken from https://www.azzuremarine.com/ (December 2026).
| Copy is lightly edited for spelling, punctuation and dash usage only.
|
| BACKEND INTEGRATION POINT: the "services" array mirrors the columns a
| future `services` table / Service model would hold. All reads go through
| App\Support\ServiceCatalog, so swapping to Eloquent is a single change.
|
*/

return [

    // Production indexing switch. Keep false on staging (adds noindex + blocks robots.txt).
    'indexable' => (bool) env('SEO_INDEXABLE', false),

    // Canonical origin used for canonical tags, Open Graph and the sitemap.
    'canonical_url' => rtrim(env('SITE_URL', 'https://www.azzuremarine.com'), '/'),

    'company' => [
        'name' => 'Azzure Marine Associates',
        'legal_name' => 'Azzure Marine Associates FZE',
        'descriptor' => 'Marine Surveying & Inspection',
        'tagline' => 'A leading firm in providing quality services to ship owners, ship managers, ship charterers & maritime operators.',
        'summary' => 'Azzure Marine Associates is a UAE based marine surveying company operating from Fujairah, United Arab Emirates.',
        'experience' => 'Combined marine experience spanning over three decades forms the founding roots of Azzure Marine Associates.',
        // Full size blue lockup (transparent, for light backgrounds): Organization logo in structured data.
        'logo' => 'images/azzure-blue.webp',
    ],

    /*
    | Homepage sections. Every line is drawn from verified copy elsewhere in this file
    | (tagline, Vision & Mission, policies, service descriptions, team, contact): no new claims.
    | audiences: six client groups named in the tagline, the Vision & Mission statement
    | and the service pages, each linked to the official services that name them.
    | faqs: {phone} and {mobile} are filled from 'contact' by HomeController.
    */
    'home' => [
        'audiences' => [
            ['title' => 'Ship owners', 'text' => 'Marine and technical evaluation of a proposed vessel, and damage surveys following an incident.', 'services' => ['vessel-pre-purchase-inspections', 'hull-machinery-surveys']],
            ['title' => 'Ship managers', 'text' => 'Audits of established SMS procedures, detecting areas for improvement and proposing preventive actions.', 'services' => ['ship-management-tmsa-audits']],
            ['title' => 'Ship charterers', 'text' => 'On site bunker inspection before and after transfer, and port captaincy for principals.', 'services' => ['bunker-surveys', 'cargo-inspection-port-captaincy']],
            ['title' => 'Tanker owners and operators', 'text' => 'TMSA audit preparation and training, and supervision of petroleum and chemical cargoes.', 'services' => ['ship-management-tmsa-audits', 'hydrocarbon-liquid-cargo-surveys']],
            ['title' => 'Insurers and P&I interests', 'text' => 'Reporting and investigation through to the final claims and salvage process.', 'services' => ['pi-claims-surveys', 'hull-machinery-surveys']],
            ['title' => 'Cargo and asset owners', 'text' => 'Sighting and recording of cargo and assets, and confirmation that cargo is secured for a sea voyage.', 'services' => ['cargo-inspection-port-captaincy', 'lashing-dunnage-verification']],
        ],
        'faqs' => [
            ['question' => 'Where is Azzure Marine Associates based?', 'answer' => 'Azzure Marine Associates FZE operates from Fujairah, United Arab Emirates (PO Box 51072). Our partner office, Aalto Marine Services LLC, is located in Dubai.'],
            ['question' => 'Which marine services do you provide?', 'answer' => 'Bunker surveys, P&I claims surveys, hull and machinery surveys, vessel pre purchase inspections, cargo inspection and port captaincy, hydrocarbon and liquid cargo surveys, ship management and TMSA audits, and lashing and dunnage verification.'],
            ['question' => 'Who do you work with?', 'answer' => 'We provide quality services to ship owners, ship managers, ship charterers and maritime operators, as well as insurers, cargo and asset owners.'],
            ['question' => 'What does a bunker survey cover?', 'answer' => 'We attend the principal\'s vessel to inspect bunkers before and after transfer, determine the quantity of bunkers transferred, and collate and test MARPOL samples as per laid out procedures.'],
            ['question' => 'What is included in a vessel pre purchase inspection?', 'answer' => 'A marine and technical evaluation survey of the proposed vessel, which also covers the operational aspects of actual operational costing to the owners (OPEX).'],
            ['question' => 'Do you support TMSA compliance?', 'answer' => 'Yes. We offer TMSA audit preparation, TMSA office audits, TMSA navigational audits and TMSA audit training for tanker owners and operators.'],
            ['question' => 'What experience does the team bring?', 'answer' => 'Combined marine experience spanning over three decades forms the founding roots of the company. Capt. Rohit Garg is an experienced Aframax tanker master, a class qualified Lead Auditor and Internal Auditor, and an experienced navigator and port captain.'],
            ['question' => 'How do I request an inspection?', 'answer' => 'Call the office on {phone} or mobile {mobile}, or complete the enquiry form with your vessel, port and the service you require.'],
        ],
    ],

    // About page content, from https://www.azzuremarine.com/about.html
    // Note: the live page states "established in 2026", which conflicts with the
    // homepage experience statement. The year is withheld pending client confirmation.
    'about' => [
        'intro' => [
            'Azzure Marine Associates FZE is a Fujairah based maritime services company focused on supporting shipowners and shipping companies through a coordinated range of ship management, marine engineering, vessel chartering, ship supplies and procurement, marine survey and consultancy services.',
            'Our approach is built around understanding each client\'s operational and commercial requirements, communicating clearly, and coordinating practical solutions. We aim to be a responsive point of contact for maritime support needs, helping clients connect technical requirements with dependable service delivery.',
        ],
        'focus' => 'We bring together technical and commercial service areas under one company profile. This integrated approach is intended to make it easier for clients to discuss vessel related requirements, source support and coordinate the services needed for their operations.',
        'facts' => [
            'Company' => 'Azzure Marine Associates FZE',
            'Location' => 'Fujairah, United Arab Emirates',
            'Core audience' => 'Shipowners and shipping companies',
        ],
    ],

    // Full company policies, from the live homepage.
    'policies' => [
        ['title' => 'Core Values', 'icon' => 'check', 'text' => 'Integrity, excellence in service and innovation are the core values which drive our endeavours.', 'highlights' => ['Integrity', 'Excellence in service', 'Innovation']],
        ['title' => 'Vision & Mission', 'icon' => 'compass', 'text' => 'To be the preferred choice for the marine industry, insurers, cargo and asset owners seeking quality marine services.'],
        ['title' => 'Quality Policy', 'icon' => 'shield', 'text' => 'To deliver optimum results with consistent deliverables and provide service with excellence.'],
        ['title' => 'Safety & Environmental Policy', 'icon' => 'leaf', 'text' => 'To observe safe working practices whilst carrying out assigned tasks, and to conserve environmental resources and avoid excessive usage of consumables.'],
        ['title' => 'Ethics Policy', 'icon' => 'anchor', 'text' => 'To observe ethical and honest behaviour in all company dealings, comply with applicable government laws, rules and regulations, and observe fair means in conducting business. Zero tolerance towards harassment and discrimination, including on grounds of age, race, sex, religion and national origin. To strictly abstain from giving gifts or incentives (bribes) to influence business. To protect company data and information and not to divulge the same to any third party.'],
    ],

    'team' => [
        [
            'name' => 'Capt. Rohit Garg',
            'image' => 'images/team/capt-rohit-garg',
            'image_width' => 541,
            'image_height' => 695,
            'bio' => [
                'Capt. Rohit Garg is an experienced Aframax tanker master with a diverse marine background ranging from vessel FPSO conversions, to setting up \'Safety Management\' systems for international shipping companies, and handling commercial cargo fixtures for oil tankers. He is a class qualified \'Lead Auditor & Internal Auditor\' and an experienced navigator and port captain.',
                'Rohit has worked closely with the US Coast Guard and oil majors to convert Aframax tankers into storage units combating subsea oil spills. He has played a key role in negotiating terms with oil majors relating to cargo and vessel performance claims, and has successfully taken part in several inspections and audits.',
                'As an experienced mariner, Rohit has accumulated a wealth of experience in safely carrying out ship to ship transfer operations the world over. Rohit aims to be the preferred choice for any organisation seeking quality marine services in the UAE and beyond.',
            ],
        ],
    ],

    'contact' => [
        'intro' => 'If you require any assistance with your marine surveying matter, we hope that you will get in touch with us as soon as possible. You can call us or fill out the form on this page to begin the process of hiring our services.',
        'phone' => ['label' => 'Tel', 'display' => '+971 9 228 2978', 'href' => 'tel:+97192282978', 'e164' => '+97192282978'],
        'mobile' => ['label' => 'Mob', 'display' => '+971 56 208 1499', 'href' => 'tel:+971562081499', 'e164' => '+971562081499'],
        // The live site's email link is obfuscated and decodes to a placeholder.
        // Set CONTACT_EMAIL once the client confirms the real mailbox.
        'email' => env('CONTACT_EMAIL'),
        'address' => [
            'po_box' => 'PO Box 51072',
            'locality' => 'Fujairah',
            'country' => 'United Arab Emirates',
            'country_code' => 'AE',
        ],
    ],

    // Partner office listed on https://www.azzuremarine.com/partnerships.html
    'partner' => [
        'name' => 'Aalto Marine Services LLC',
        'city' => 'Dubai',
        'url' => 'https://www.aaltomarine.com',
        'address' => 'DIP 1, Arenco Office Building 4, Office 407, PO Box 415850, Dubai, UAE',
    ],

    // Primary navigation: route names (optionally with a fragment).
    'navigation' => [
        ['label' => 'Services', 'route' => 'services.index'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Coverage', 'route' => 'home', 'fragment' => 'coverage'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],

    /*
    | Services. Keys:
    | slug, title (official short name), summary (card line), description (schema),
    | heading (original page heading), body (paragraphs), points_title, points,
    | closing (paragraphs after the list), meta_description, alt.
    */
    'services' => [
        [
            'slug' => 'bunker-surveys',
            'seo_title' => 'Bunker Quantity & Quality Surveys, Fujairah | Azzure Marine',
            'related' => ['hydrocarbon-liquid-cargo-surveys', 'cargo-inspection-port-captaincy'],
            'title' => 'Bunker Surveys',
            'summary' => 'Pre and post transfer bunker inspection, quantity and MARPOL sampling.',
            'description' => 'Attend the principal\'s vessel to carry out on site inspection of bunkers before and after bunker transfer, determine the quantity of bunkers transferred, and collate and test MARPOL samples as per laid out procedures.',
            'heading' => 'Bunker Quality & Quantity Survey (BQS)',
            'body' => [
                'We attend the principal\'s vessel to carry out on site inspection of bunkers, before and after bunker transfer, determining the quantity of bunkers transferred and collating and testing MARPOL samples as per laid out procedures.',
            ],
            'points_title' => 'Scope of survey',
            'points' => [
                'On site inspection of bunkers before and after bunker transfer',
                'Determining the quantity of bunkers transferred',
                'Collating and testing of MARPOL samples as per laid out procedures',
            ],
            'meta_description' => 'Bunker quality and quantity surveys from Fujairah, UAE: pre and post transfer bunker inspection, quantity determination and MARPOL sample testing.',
            'alt' => 'Bunker fuel tanks and pipework at a marine terminal',
        ],
        [
            'slug' => 'pi-claims-surveys',
            'seo_title' => 'P&I Claims & Cargo Insurance Surveys, UAE | Azzure Marine',
            'related' => ['hull-machinery-surveys', 'cargo-inspection-port-captaincy'],
            'title' => 'P&I Claims Surveys',
            'summary' => 'Loss and damage investigation for insurers and cargo interests.',
            'description' => 'Reporting and investigation services on behalf of insurance companies or cargo interests, through to final claims and salvage process, including P&I representation for vessel and shipper disputes.',
            'heading' => 'P&I Cargo Insurance Survey, P&I Representation and Loss & Damage Assessment',
            'body' => [
                'Reporting and investigation services on behalf of insurance companies or cargo interests, through to the final claims and salvage process.',
            ],
            'points_title' => 'Scope of survey',
            'points' => [
                'P&I cargo insurance survey',
                'P&I representation for vessel and shipper disputes',
                'Loss and damage assessment survey',
            ],
            'meta_description' => 'P&I claims surveys from Fujairah, UAE: cargo insurance surveys, P&I representation for vessel and shipper disputes, and loss and damage assessment.',
            'alt' => 'Surveyors assessing damage aboard a vessel',
        ],
        [
            'slug' => 'hull-machinery-surveys',
            'seo_title' => 'Hull & Machinery Damage Surveys, Fujairah | Azzure Marine',
            'related' => ['pi-claims-surveys', 'vessel-pre-purchase-inspections'],
            'title' => 'Hull & Machinery Surveys',
            'summary' => 'Damage extent, potential cause, repair options and costs.',
            'description' => 'Inspection of hull or machinery to ascertain the extent of damage following an incident, including details of potential cause, damage description, repair options and potential costs.',
            'heading' => 'Hull & Machinery Survey',
            'body' => [
                'Inspection of hull or machinery to ascertain the extent of damage following an incident, including details of potential cause, damage description, repair options and potential costs.',
            ],
            'points_title' => 'Survey report covers',
            'points' => [
                'Extent of damage following an incident',
                'Details of potential cause',
                'Damage description',
                'Repair options and potential costs',
            ],
            'meta_description' => 'Hull and machinery surveys from Fujairah, UAE to ascertain the extent of damage after an incident, with potential cause, repair options and costs.',
            'alt' => 'Vessel hull in dry dock for inspection',
        ],
        [
            'slug' => 'vessel-pre-purchase-inspections',
            'seo_title' => 'Vessel Pre Purchase Inspections, UAE | Azzure Marine',
            'related' => ['hull-machinery-surveys', 'ship-management-tmsa-audits'],
            'title' => 'Vessel Pre Purchase Inspections',
            'summary' => 'Marine and technical evaluation of the proposed vessel, with OPEX.',
            'description' => 'Marine and technical evaluation survey of the vessel being proposed, also covering the operational aspects of actual operational costing to the owners (OPEX).',
            'heading' => 'Pre Purchase Inspection of Vessels',
            'body' => [
                'A marine and technical evaluation survey of the vessel being proposed, also touching on the operational aspects of actual operational costing to the owners (OPEX).',
            ],
            'points_title' => 'Inspection covers',
            'points' => [
                'Marine evaluation of the proposed vessel',
                'Technical evaluation of the proposed vessel',
                'Operational aspects and actual operational costing to the owners (OPEX)',
            ],
            'meta_description' => 'Vessel pre purchase inspections: marine and technical evaluation of the proposed vessel, including operational costing to the owners (OPEX).',
            'alt' => 'Inspector examining shipboard machinery',
        ],
        [
            'slug' => 'cargo-inspection-port-captaincy',
            'seo_title' => 'Cargo Inspection & Port Captain Services | Azzure Marine',
            'related' => ['lashing-dunnage-verification', 'pi-claims-surveys'],
            'title' => 'Cargo Inspection & Port Captaincy',
            'summary' => 'Containers, bulk, grains and project cargo, plus port captaincy.',
            'description' => 'Inspection and port captain services for containers, bulk cargo and grains, and pipe and steel project cargo: to physically sight and record the presence of the commodity, asset or storage location at a pre determined location, and to provide port captaincy for principals.',
            'heading' => 'Inspection and Port Captain Services for Containers, Bulk Cargo / Grains, Pipe & Steel Project Cargo',
            'body' => [
                'To physically sight and record the presence of the commodity, asset or storage location as stated by the asset owner, seller, insurer or other interested party, at a predetermined location.',
                'We also provide port captaincy for principals.',
            ],
            'points_title' => 'Cargo types',
            'points' => [
                'Containers',
                'Bulk cargo and grains',
                'Pipe and steel project cargo',
                'Port captaincy for principals',
            ],
            'meta_description' => 'Cargo inspection and port captain services for containers, bulk cargo and grains, and pipe and steel project cargo, from Fujairah, UAE.',
            'alt' => 'Surveyor inspecting stacked containers at a port terminal',
        ],
        [
            'slug' => 'hydrocarbon-liquid-cargo-surveys',
            'seo_title' => 'Hydrocarbon & Liquid Cargo Surveys, UAE | Azzure Marine',
            'related' => ['bunker-surveys', 'ship-management-tmsa-audits'],
            'title' => 'Hydrocarbon & Liquid Cargo Surveys',
            'summary' => 'Petroleum and chemical cargo quality, quantity and shore tanks.',
            'description' => 'Survey, inspection and supervision services for all petroleum and chemical cargoes, including pre shipment inspections, quality and quantity surveys and reporting, shore tank inspections, and guidance to shipmasters to expedite vessel turnaround.',
            'heading' => 'Hydrocarbon Load & Discharge: Bulk Liquid',
            'body' => [
                'Survey, inspection and supervision services for all petroleum and chemical cargoes, including pre shipment inspections, quality and quantity surveys and reporting.',
                'Consultancy to expedite vessel turnaround by giving guidance to shipmasters, and shore tank inspections.',
            ],
            'points_title' => 'Scope of survey',
            'points' => [
                'Pre shipment inspections',
                'Quality and quantity surveys and reporting',
                'Guidance to shipmasters to expedite vessel turnaround',
                'Shore tank inspections',
            ],
            'meta_description' => 'Hydrocarbon and bulk liquid cargo surveys: petroleum and chemical cargo inspection, quality and quantity surveys, and shore tank inspections.',
            'alt' => 'Tanker deck with cargo pipelines at sea',
        ],
        [
            'slug' => 'ship-management-tmsa-audits',
            'seo_title' => 'TMSA Audits & Ship Management Audits | Azzure Marine',
            'related' => ['vessel-pre-purchase-inspections', 'hydrocarbon-liquid-cargo-surveys'],
            'title' => 'Ship Management & TMSA Audits',
            'summary' => 'TMSA audit preparation, office and navigational audits, training.',
            'description' => 'Tanker Management and Self Assessment (TMSA) audits as sponsored by OCIMF: TMSA audit preparation, TMSA office audits, TMSA navigational audits and TMSA audit training.',
            'heading' => 'Ship Management or TMSA Audits',
            'body' => [
                'Tanker Management and Self Assessment (TMSA), as sponsored by the Oil Companies International Marine Forum (OCIMF), sets standards which have become a must for all tanker owners and operators to comply with. The TMSA programme was introduced in 2004 with the intention of improving the safety management of tanker operators.',
                'TMSA is based on numerous KPIs against which operators can assess themselves and lay out a phased continuous improvement plan. TMSA is not only an auditing system: it improves the overall standards of an operator, with increased safety metrics year by year.',
                'TMSA compliance is an absolute necessity to survive in the worldwide tanker market, and it is becoming a strenuous task for small or midsize operators. We offer our years of expertise in making it a lot simpler, helping such tanker owners and operators to comply through our TMSA audit services.',
            ],
            'points_title' => 'TMSA audit services',
            'points' => [
                'TMSA audit preparation',
                'TMSA office audits',
                'TMSA navigational audits',
                'TMSA audit training',
            ],
            'closing' => [
                'Ship management or TMSA audits are carried out with the aim of assisting the client in understanding the level of implementation of the established SMS procedures, as well as detecting areas for improvement which derive from the audit results. Azzure assists in the early identification of unfolding noncompliances by proposing efficient and effective preventive actions.',
                'The established procedures are audited and evaluated against industry best practices, standards, regulations and our risk indicators, deriving from our gathered experience and technical knowledge. We ensure that the ship operator\'s departments share and exchange information, and we propose workable solutions if necessary, with the ultimate goal of achieving safe operation, continuous improvement and compliance with the set standards.',
            ],
            'meta_description' => 'Ship management and TMSA audits: audit preparation, office audits, navigational audits and TMSA audit training for tanker owners and operators.',
            'alt' => 'Ship officer reviewing charts on the bridge',
        ],
        [
            'slug' => 'lashing-dunnage-verification',
            'seo_title' => 'Cargo Lashing & Dunnage Verification | Azzure Marine',
            'related' => ['cargo-inspection-port-captaincy', 'pi-claims-surveys'],
            'title' => 'Lashing & Dunnage Verification',
            'summary' => 'Superintendent inspection of cargo lashing, securing and dunnage.',
            'description' => 'Superintendent attendance for inspection and certification of cargo lashing, securing and dunnage, enabling interested parties to confirm that their asset is secured for a sea voyage.',
            'heading' => 'Verification of Lashings & Dunnage',
            'body' => [
                'We provide superintendent attendance for inspection and certification of cargo lashing, securing and dunnage, enabling interested parties to confirm that their asset is secured for a sea voyage.',
            ],
            'points_title' => 'Verification covers',
            'points' => [
                'Superintendent attendance',
                'Inspection and certification of cargo lashing',
                'Cargo securing and dunnage',
            ],
            'meta_description' => 'Verification of cargo lashing, securing and dunnage by superintendent attendance, confirming the asset is secured for a sea voyage.',
            'alt' => 'Project cargo secured with chain lashings and timber dunnage',
        ],
    ],

];
