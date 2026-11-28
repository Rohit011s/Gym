# GymFlow — AGENTS.md

> **Mandatory repository instructions** for AI coding agents and developers.
> **Source of truth:** `GymFlow_Final_Project_Blueprint.docx` (the approved product, architecture, and security specification). Read it before implementing features. This file adds operational guardrails; it does not replace the blueprint.
> **Product:** Premium, authentic gym business website. **Deployment:** one gym per independent installation.

## 1. Non-negotiable architecture

- **One gym = one Laravel installation + one isolated MySQL database + one isolated storage/configuration/deployment.** Reuse source code and versioned releases between clients. **Do not** add multi-tenancy, shared client data, `tenant_id` columns, or runtime cross-gym access.
- **Approved stack:** PHP 8.3+ / Laravel 13.x, Blade, Tailwind CSS 4.x, Alpine.js, Livewire 4.x only for server-dependent interactions, Filament 5.x for admin, MySQL 8.x, Vite, and Pest/PHPUnit. Confirm actual package compatibility and supported patched versions before installation. Respect the existing working version in an established repository unless an upgrade is explicitly in scope.
- Public website: **server-rendered Blade**. No React, Vue, Next.js, standalone SPA, separate frontend API, or extra framework without explicit approval.
- No public member accounts, online payments, attendance, workout tracking, subscriptions, or multi-branch logic in V1. **Admin authentication only.**
- Prefer Laravel conventions: routes and controllers for HTTP, Form Requests or Livewire validation for inputs, policies for access control, services for nontrivial workflows, Eloquent models for persistence, and shared Blade components for UI.
- The **public site must not inherit Filament's admin visual style**. Filament is for back-office users only.

## 2. Read, plan, change, verify

1. Before editing, read the attached blueprint and inspect existing routes, components, models, migrations, tests, conventions, and package versions.
2. State the smallest set of changes and files needed; reuse what exists. Implement in small, coherent increments.
3. **Do not refactor, rename, reformat, upgrade, or delete unrelated code** to complete a small task.
4. Do not introduce a dependency unless necessary; inspect maintenance, compatibility, license, and security impact first.
5. Never silently weaken a blueprint requirement or security rule. If a detail is absent, choose a secure, conventional solution consistent with the blueprint; flag any material conflict.
6. For each completed task, report files changed, behavior added, commands/tests actually run, results, and any known limitations. **Never claim code is tested or secure without evidence.**
7. Do not use destructive database operations, wipe user data, overwrite client media, or touch production environments without explicit authorization and a verified backup/recovery plan.

## 3. Security — absolute MUST / NEVER rules

### SQL injection and query safety

- **NEVER concatenate/interpolate request, session, cookie, URL, query-string, or form values into SQL.** This includes `DB::raw`, `whereRaw`, `orderByRaw`, manual PDO string concatenation, `DB::statement`, and `DB::unprepared`.
- **MUST** use Eloquent/Query Builder or prepared statements with bound **values**. If raw SQL is genuinely required, use placeholders and parameters, then have the code reviewed.
- Binding placeholders **do not protect identifiers**: column names, sort directions, and table names must be chosen from server-controlled allowlists. Never accept arbitrary `sort`, `column`, or raw SQL fragments.
- **NEVER** build login conditions from manually assembled SQL. Malicious input must be treated as data and must not alter authentication behavior.

### Authentication and sessions

- **MUST** use supported Laravel / Filament authentication and `Hash` for passwords; never plaintext, reversible encryption, MD5, SHA-1, or handwritten password comparisons.
- Admin accounts must be provisioned securely. **Disable public registration**, demo/default passwords, and publicly accessible admin-user creation.
- **MUST** require verified admin authorization (`canAccessPanel()` and policies), active-account checks, appropriately configured MFA, login throttling, session regeneration on authentication, secure logout/invalidation, and generic login errors. Do not reveal whether an email exists.
- Use secure session handling: HTTPS in production, Secure and HttpOnly cookies, appropriate SameSite setting, session expiry, session ID rotation, and protection against session fixation.
- Never use a frontend flag, hidden button, obscure URL, or JavaScript check as an authorization boundary.

### Authorization and data integrity

- **MUST** authorize each admin page, resource read, action, Livewire mutation, download, and record modification server-side. Apply the documented **Owner** and **Editor** permissions through policies.
- Validate every request **server-side** with explicit types, sizes, allowed values, and normalized data; frontend validation is user experience only.
- Explicitly control writable attributes (fillable/guarded, DTO, validated input). **NEVER** pass untrusted `$request->all()` into privileged updates or accept visitor-provided `role`, `is_admin`, `status`, or approval fields.
- Guard against IDOR: guessing IDs or altering request payloads must not expose other leads or authorize protected actions.
- Use database transactions for multi-step operations that must succeed or fail together; maintain indexes, constraints, and foreign keys.

### XSS, CSRF, HTML, and browser safety

- **MUST** escape untrusted output using Blade `{{ }}`. **NEVER** print untrusted user/editor input with `{!! !!}`, `HtmlString`, or unsafe DOM HTML injection.
- If rich text is ever necessary, use an explicit allowlist sanitizer and restrict the feature to authorized staff. Treat content entered by admins as untrusted for rendering.
- **MUST** retain Laravel CSRF protection on session-authenticated state-changing requests (`@csrf` for normal forms). Never disable middleware to make a form work.
- Use appropriate security headers (including frame, MIME sniffing, referrer controls, and a tested Content Security Policy where feasible). Avoid open redirects and unsafe external URL fetches.

### Uploads and stored content

- Initially allow only approved image formats (JPEG/PNG/WebP). **Reject SVG, scripts, executables, and arbitrary HTML** uploads.
- Check actual content/MIME, file size and image dimensions on the server; use generated storage names; never trust client filenames, directory paths, or extensions.
- Keep private uploads, lead exports, credentials, and backups outside the publicly served directory. Public media must never be executable. Use safe image processing/re-encoding when appropriate.
- Don't expose private media or unrestricted file browsing from admin endpoints.

### Abuse, privacy, secrets, production

- Rate-limit admin login, contact forms, trial requests, and other abuse-prone endpoints. Add sensible spam controls; do not block legitimate visitors unnecessarily.
- Protect enquiry data. Minimize collection, restrict who can view/export it, establish retention/deletion controls, and avoid logging full personal messages, credentials, session tokens, or recovery codes.
- **NEVER** commit `.env`, application keys, API secrets, live customer data, database dumps, logs with secrets, or backups. Provide `.env.example` with placeholders only.
- Production **MUST** have `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, web document root at Laravel `/public`, least-privilege DB credentials, correct permissions, patched dependencies, access-controlled backups, and restore testing.
- Error responses must not reveal SQL, stack traces, `.env` values, internal file paths, or user data.
- Security is an ongoing verification process; do not promise the application is impossible to attack.

## 4. Website behavior and content standards

- Build the complete approved public pages: **Home, About, Programs, Membership, Trainers, Contact, Privacy Policy**; implement **Gallery** as specified and **Class Schedule** only where enabled.
- Required journeys: gym discovery, program/pricing exploration, contact, WhatsApp/call/map actions, and a **trial request** form. **Never claim a trial is confirmed** unless a real scheduling confirmation system has been implemented.
- Client-specific gym name, branding, phone, address, social links, hours, programs, trainers, facilities, plans, photos, and SEO metadata must be configurable. Hide unavailable optional modules cleanly.
- **NEVER fabricate** testimonials, trainer certifications, before/after results, ratings, member counts, discounts, pricing, business location, or other claims. Clearly label demo data and replace it with owner-approved data before release.
- Design must feel like a high-end, authentic fitness brand: considered typography, photography, whitespace, visual hierarchy, mobile-first layouts, and restrained animation. Avoid generic dashboards, template-looking hero sections, fake counters, excessive gradients, and gratuitous effects.
- Public pages should be SEO-friendly (semantic HTML, descriptive metadata, canonical URLs, sitemap, local business structured data where accurate). Accessibility target: **WCAG 2.2 AA**. Respect reduced motion and keyboard users.
- Performance targets at the 75th percentile: **LCP <= 2.5 s, INP <= 200 ms, CLS <= 0.1**; measure rather than assume. Optimize hero media and fonts; lazy-load appropriate below-fold images.

## 5. Backend and admin boundaries

- Keep controllers thin; write business rules in application services, domain methods, or appropriate Livewire action classes. Avoid SQL and sensitive logic in Blade templates.
- Blade handles regular pages; Alpine handles lightweight local UI; Livewire handles server-backed forms. **Do not use Livewire for decorative sections** or Alpine for auth/authorization.
- Admin must manage only approved content: gym settings, branding, facilities, programs, trainers, membership plans, gallery, approved testimonials, FAQs, SEO settings, and lead review/follow-up.
- Enquiries should have strict validation, spam/rate protection, safe persistence, failure feedback, and reliable notification handling. Avoid silently losing leads if an email notification fails.
- Use migrations for schema changes, seed only safe demo fixtures for development, and protect against accidentally running seed/demo account logic in production.

## 6. Required tests and release gates

Add/update tests relevant to every changed feature. **Security-sensitive changes MUST include regression tests.** At minimum verify:

- Admin login: valid credentials succeed; wrong password, invalid email, SQL-like special-character inputs, inactive users and brute-force attempts do not bypass authentication; MFA and session lifecycle behave as configured.
- Admin authorization: guests and unauthorized editors cannot view, create, edit, delete, export, or mutate protected records—even through direct URLs and Livewire calls.
- SQL/query safety: search, sorting and filters use allowlisted identifiers and bound values; malformed inputs do not alter query structure.
- Form behavior: validation, duplicate submissions, spam/rate limits, CSRF behavior, secure lead persistence, error handling, and notification failure behavior.
- XSS: text entered into names, messages, admin fields and content is escaped/sanitized when rendered.
- Uploads: reject malformed/wrong-type/oversized files and path-traversal names; safely store approved images.
- Public UX: responsive layouts, navigation, CTA targets, WhatsApp/call/map links, optional sections, privacy notice and functional trial request states.

**Run relevant checks before declaring a change complete**, where available:

```bash
php artisan test
./vendor/bin/pint --test
npm run build
composer audit
npm audit --omit=dev
```

Use targeted checks during development; run the full relevant suite before release. If a command is unavailable or fails, report the precise reason and what remains unverified—do not hide or fake a pass.

## 7. Deployment and handover

- Keep installation instructions, environment configuration, migration steps, admin provisioning, storage setup, mail/lead notifications, backup/restore, and rollback procedure documented.
- Each client's production deployment uses unique application secrets, DB credentials, media storage, domain, email destination, admin users, and backup location.
- Confirm gym owner's approval of contact details, public claims, trainer profiles, photos, fees, hours, and legal/privacy copy before launch.
- No deployment if security-critical tests fail, debug mode is enabled, admin registration is exposed, credentials are embedded in code, or enquiry data may be lost without a documented fallback.

## 8. Completion response format

For every task, give a concise, factual report:

1. **Implemented:** what changed.
2. **Files:** relevant paths.
3. **Verification:** exact tests/checks run and results.
4. **Notes:** configuration needed, limitations, and security implications.

**Never silently substitute a mockup for a functional implementation.** Follow the blueprint, protect client data, preserve working code, and make the smallest safe change that fulfills the requested task.
