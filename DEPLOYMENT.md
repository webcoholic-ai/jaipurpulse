# Hostinger deployment and private storage

## 1. Upload
Upload the repository contents (not the repository folder itself) to the domain's document root, normally `public_html/`. Keep `index.php` at the document root. Use PHP 8.1+.

## 2. Create storage outside the web root
If the document root is `/home/ACCOUNT/domains/example.com/public_html`, create:
`/home/ACCOUNT/domains/example.com/jaipurpulse-private/`

The API resolves this folder as one directory above the document root. Do not put customer records inside `public_html`. Set directory permissions to 0700 where supported; files should be 0600 or otherwise inaccessible to other hosting users.

## 3. Configure admin access
Copy `config.example.php` to `jaipurpulse-private/config.php`. Replace the placeholder with a PHP password hash. Generate one using PHP CLI:
```bash
php -r "echo password_hash('use-a-long-unique-password', PASSWORD_DEFAULT), PHP_EOL;"
```
Do not commit the real config or password to GitHub. The admin page is `/admin/`.

## 4. Admin intelligence desk
- Open `/admin/` and sign in.
- Open `/tools/planner.php` and `/tools/calculators.php` to test the public planning tools.
- Open `/localities.php`; it should show no evidence cards until you approve sourced locality facts in admin.
- Add a vendor record with discovery source and verification evidence; it starts as pending.
- Review the evidence and update its status. Do not use verified as a generic quality guarantee.
- Add rate observations with date, unit, specification, source and inclusions; they start pending.
- Review observations before any future publication. A single quotation is not a market average.
- Record a named-provider consent only after the customer has affirmatively approved the specific provider and exact fields. The record does not send data.
- Runtime data is written under `jaipurpulse-private/`: `vendors.json`, `rate-observations.json`, `locality-facts.json`, `provider-consents.json` and demand/lead files.

## 5. Test
- Open the homepage on desktop and mobile.
- Submit an anonymous requirement and verify the success reference.
- Submit an assistance request with a test number and explicit contact permission.
- Sign in to `/admin/` and verify that the anonymous demand file contains no contact details and the private leads file does.
- Delete test records after verification.

## Data and consent model
- `demand-signals.json`: requirement attributes only; no name or phone.
- `private-leads.json`: private contact details only when the user explicitly asks for follow-up and accepts the stated purpose.
- This MVP does not share details with vendors. Before a named provider introduction, show the provider identity and exact fields to be shared, and obtain separate affirmative consent. Keep a timestamped consent record.
- No public pricing claims are generated. Add only sourced, dated, specification-aware Jaipur rate observations.

## Operational hardening before public promotion
- Configure HTTPS and force HTTPS at hosting level.
- Set PHP upload/POST limits and backups in Hostinger.
- Add server-side rate limiting and monitoring appropriate to expected traffic.
- Add a retention/deletion process for private leads and publish a privacy notice, terms and contact details.
- Review applicable Indian privacy and consumer-protection obligations before collecting personal data at scale.
- The current admin uses a password hash and PHP session; restrict the admin path further at hosting level if available. Add MFA or hosting-level access protection before storing substantial lead volume.

## Evidence publication policy
See `docs/rate-evidence-policy.md`. Public locality facts are displayed only after review. Rate observations remain private and are not presented as public market averages in this release. Calculators use visitor-entered rates and assumptions only.

## Known MVP limitations
- No automatic WhatsApp verification; a submitted mobile number is user-provided.
- No vendor matching, ratings or price estimates yet.
- No automatic follow-up, email, SMS or WhatsApp messages.
- Locality list is an initial Jaipur list, not an official GIS boundary dataset.
- The JSON store is appropriate for a small pilot, not high-concurrency production. Move to a transactional database when volume and concurrent writes justify it.


## Vendor microsites
- Enable Apache `mod_rewrite` so `/p/{slug}` resolves to `vendor.php`.
- Create and verify the vendor record in `/admin/`, then complete its Vendor Studio profile. Set an explicit public WhatsApp number only with the vendor's approval.
- Review image rights, business claims, service areas and FAQs. Verify the vendor before publishing. Preview the page at `/p/{slug}`.
- Images should be compressed WebP/AVIF where possible, use stable HTTPS URLs, and have descriptive alt text. Avoid stock images that misrepresent actual work.
