# JaipurPulse — Jaipur Demand Intelligence

A Jaipur-first local demand and decision-support platform. People anywhere can use it to understand Jaipur; local market data and the provider network remain Jaipur/Rajasthan-focused.

## Stack
PHP 8.1+, HTML, CSS, Vanilla JavaScript and JSON flat files. No framework, SQL database or paid API dependency.

## Deploy to Hostinger
1. Upload the repository contents to the domain document root (normally `public_html/`).
2. Enable PHP 8.1 or newer.
3. Create a private folder named `jaipurpulse-private` one level above the document root. It must not be web-accessible.
4. Copy `config.example.php` to `jaipurpulse-private/config.php`; set a password hash generated with PHP `password_hash('your-long-password', PASSWORD_DEFAULT)`.
5. Ensure PHP can write to the private folder. See DEPLOYMENT.md.
6. Open the homepage and submit a test requirement. Open `/admin/` to review it.

## MVP capabilities
- Six master categories, Jaipur locality selection and guided demand capture.
- Free project planner and input-driven project, solar-generation and quote-comparison calculators.
- Private vendor intelligence register with evidence notes and verification status.
- Private Jaipur rate-observation register with source, date, scope and review status.
- Evidence-reviewed locality explorer; only admin-approved sourced facts appear publicly.
- Private aggregated demand summaries by category, locality and submitted budget band.
- Named-provider consent log for recording exact approved fields; it does not send data automatically.
- Anonymous demand signals stored separately from private contact requests.
- Admin review dashboard; no automatic vendor broadcast.
- Consumer details are never sold. A provider introduction requires separate, named-provider consent, which is not automated in this MVP.

## Data integrity
No local prices are fabricated. Market rates, forecasts and vendor rankings should only be published after adding dated, sourced and validated evidence. WhatsApp click-to-chat is not treated as proof that a message was sent or as identity verification.


## Currency and business-impact editorial policy
- All user-facing budgets, estimates, rate observations and commercial examples use Indian Rupees (₹ / INR). Do not display foreign-currency totals in the JaipurPulse consumer experience; any foreign benchmark must be explicitly converted to INR with source and conversion date.
- Business Impact Intelligence is a sourced editorial briefing, not a generic news feed. Every published item must include the verified change, original source and publication date, affected sectors/geography, the business transmission mechanism, practical actions, confidence and time horizon.
- Add items through the authenticated Intelligence Desk. Items remain pending until reviewed and only verified items appear publicly. Do not fabricate updates or publish speculative impact as fact.
- Editorial cadence: review official and primary sources at least twice weekly; publish only when a material Jaipur/Rajasthan business implication is defensible. Recheck time-sensitive briefings and withdraw or label stale items.


## Vendor Studio microsites
- Verified vendors can have a personalised public one-page website at `/p/{slug}`. The same six-category taxonomy drives category-specific content labels, page narrative and conversion sections.
- Microsites are private/draft by default. An admin must save the vendor profile, verify the vendor and explicitly publish the page.
- Public profile content includes positioning, about, services, selected project imagery, factual proof points, service areas and FAQs. WhatsApp contact is shown only when the vendor's public number is explicitly entered in the profile.
- Do not fabricate reviews, ratings, credentials, client logos, awards, project results or service guarantees. Vendor-supplied media and claims must be authorised and reviewed.
- SEO foundations include unique titles/descriptions, canonical URLs, Open Graph metadata, breadcrumb and category-appropriate LocalBusiness structured data. Search visibility is not guaranteed; content quality, links, performance and real-world reputation still matter.
