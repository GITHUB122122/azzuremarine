# Azzure Marine Associates

## Project Objective

Redesign azzuremarine.com into a modern, professional marine surveying and inspection website with excellent performance, SEO and responsive behaviour.

## Technology Stack

- Laravel and Blade
- HTML5
- CSS3
- Bootstrap 5
- Vanilla JavaScript

Use Vite for asset compilation where appropriate. No React, Next.js, Tailwind or unnecessary dependencies. Follow Laravel conventions for easy backend integration.

## Design Rules

- Follow the approved design reference.
- Preserve the original company logo and brand identity.
- Use navy, teal, white and light neutral backgrounds.
- Use a full width photographic hero with text overlay.
- Reduce excessive horizontal whitespace using responsive containers with a maximum width of approximately 1320px.
- Maintain spacious typography and consistent section styling.
- Use lightweight, professional animations.

## Architecture

- Create reusable Blade layouts and components.
- Separate CSS, JavaScript and image assets.
- Create reusable service detail templates.
- Keep dynamic content and backend integration points clearly identifiable.
- Do not introduce unnecessary databases, authentication or backend business logic.

## Content Rules

Use https://www.azzuremarine.com/ as the source of truth.

Preserve all eight official services:

1. Bunker Surveys
2. P&I Claims Surveys
3. Hull & Machinery Surveys
4. Vessel Pre Purchase Inspections
5. Cargo Inspection & Port Captaincy
6. Hydrocarbon & Liquid Cargo Surveys
7. Ship Management & TMSA Audits
8. Lashing & Dunnage Verification

Do not fabricate business statistics, certifications, contact details, locations or service promises.

Avoid unnecessary hyphens, em dashes and en dashes in visible website content. Preserve functional syntax and official technical terminology.

## Performance Requirements

Targets:
- Desktop Lighthouse performance: 90+
- Mobile Lighthouse performance: 95+
- Desktop loading: 1 to 1.5 seconds
- Mobile loading: 1.5 to 2.5 seconds

Proposed asset budgets:
- Desktop hero image: 250 KB
- Mobile hero image: 120 KB
- Individual service images: 60 KB
- Initial homepage transfer: under 1 MB

Use WebP or AVIF, responsive image sizes, explicit image dimensions and lazy loading below the fold.

Prioritize the primary hero image. Never lazy load the LCP image.

Avoid heavy sliders, video backgrounds, excessive animations, unnecessary JavaScript and large third party dependencies.

## SEO Requirements

- Semantic HTML and proper heading hierarchy.
- Unique page titles and meta descriptions.
- Descriptive image filenames and alt text.
- Relevant internal linking.
- Appropriate canonical tags and structured data.
- Preserve existing indexed URLs or document required redirects.
- Keep staging versions out of search indexes.
- Prepare production sitemap and robots.txt configuration.

## Backend Integration

Keep layouts, components, service data and enquiry forms easy to integrate with Laravel controllers and database models.

Do not simulate successful real enquiries or transmit customer information before backend integration.

Document integration requirements in README.md.

## Workflow

Use ECC selectively and proportionally to task complexity.

For major features, plan briefly, implement and verify. For small changes, inspect only relevant files.

Avoid redundant testing, unnecessary agents and excessive context usage.

Preserve unrelated functionality. Work only inside the existing project folder.

Never commit, push, merge or deploy without permission.

Report modified files, actual testing results and unresolved issues concisely.