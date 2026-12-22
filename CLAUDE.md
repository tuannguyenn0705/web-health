<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

=== project context & brand identity ===

# Halewell Health — Project & Infrastructure Context

- **Brand & Website:** **Halewell Health** (formerly Vitalis Journal) — new domain `https://halewell.net`, contact `editorial@halewell.net`; production is still live at the legacy `vitalisjournal.org` until the domain migration is completed (then the old domain should 301-redirect to `halewell.net`), an evidence-based health, longevity, supplement evidence matrix, health calculator, and lab-verified wellness commerce platform built on Laravel 13 + PHP 8.3 + Tailwind CSS v4 + Vite 8.
- **Language Policy:** Always communicate with the user in **Vietnamese**. Keep **100% of public website UI, Admin Console, editorial copy, seeded content, and legal disclosures in English** (with zero leftover legacy branding).
- **Design System & Typography:** Clinical Calm palette — `#F6FAF9` canvas, `#EDF7F4` mint surface, `#0C2B2E` deep teal ink, `#0F8B7D` brand teal (primary CTA) / `#0A6E63` hover, `#3DB5A3` light teal, `#2A6FB5` sky blue (news/info), `#2E8B57` leaf green; never use orange/terracotta as an accent. Per-topic accents live in `Category::getThemeAttribute()` (sleep indigo, nutrition green, longevity teal, metabolic heart rose, mental violet, gut olive). Fonts: `Source Serif 4` (editorial headings), `Figtree` (UI/body), `JetBrains Mono` (data badges). Brand mark = heart + pulse line (`public/favicon.svg`, Blade component `<x-brand-mark />`).
- **Important Code Conventions:**
  - In Tailwind CSS v4 (`resources/css/app.css`), `@source '../../database/seeders/*.php';` is included; when embedding rich HTML blocks inside seeded article prose (`#article-prose-body`), wrap custom cards/banners in `not-prose` so Typography plugin styles do not override them.
  - Partner review articles can trigger an automatic Promotional Spotlight Modal (`resources/views/posts/_promo-modal.blade.php`) via the nullable JSON `promo_card` column on `posts` (`PostController::show` also prioritizes matching `brand_name` deals in the article sidebar).
  - HumeHealth partner referral links point to `https://www.humehealth.com/DUC29029`, with local assets stored in `public/images/humehealth/`.

=== windows local environment & ports ===

# Local Development on Windows (Laragon)

- **Always use port `8001` for local dev server:** Run `php artisan serve --port=8001` (`http://127.0.0.1:8001`). Do **NOT** use port `8000` unless explicitly asked, because another workspace (`C:\laragon\www\web_physical`) uses port `8000`.
- **NPM in PowerShell:** If `npm` fails due to PowerShell script execution policy (`npm.ps1`), run `npm.cmd` (e.g., `npm.cmd run build`) or invoke via `cmd /c npm run build`.
- **Testing & Formatting:** Always run `php vendor/bin/pint --format agent`, `npm.cmd run build` (for UI/CSS changes), and `php artisan test --compact` after finishing code changes.

=== production vps & deployment boundaries ===

# Hetzner VPS Production Deployment (`vitalisjournal.org` → migrating to `halewell.net`)

- **SSH Access:** Configured via local Ed25519 SSH key to `root@2.29.124.47` (Ubuntu 24.04 + pure Nginx + PHP 8.3-FPM + MySQL 8, proxied behind Cloudflare with Let's Encrypt auto-renewing SSL).
- **Project Location & Isolation:**
  - App Path: `/var/www/web-health` (owned by `www-data:www-data`).
  - Database: Dedicated MySQL database `web_health`.
  - Nginx Vhost: `/etc/nginx/sites-available/vitalisjournal.org` (`client_max_body_size 20M`).
- **CRITICAL MULTI-SITE SAFETY RULE:** Two other live websites share this VPS: `aihubinsider.com` (`/var/www/aihubinsider`, DB `web_ai`) and `verdicttc.com` (`/var/www/web-physical`, DB `web_physical`). **NEVER** modify, stop, overwrite, or inspect their data or Nginx configs when updating `/var/www/web-health`. Always run `nginx -t` before reloading Nginx.
- **Standard Update Flow on VPS (only when requested by user):** Pull `origin/main` in `/var/www/web-health`, run `COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction`, `npm install --no-audit --no-fund && npm run build`, `php artisan migrate --force --no-interaction`, `php artisan optimize:clear && php artisan optimize`, and fix ownership with `chown -R www-data:www-data /var/www/web-health`. Never put secrets or passwords in Git commits.

=== user rules ===

# Quy định từ người dùng (Bắt buộc tuân thủ)

- Trước khi bắt đầu viết hoặc sửa code, LUÔN LUÔN phải chuyển qua 1 nhánh mới (feature branch) để code, TUYỆT ĐỐI KHÔNG BAO GIỜ ĐƯỢC TỰ Ý CODE THẲNG TRÊN NHÁNH `main`.
- Tuyệt đối KHÔNG ĐƯỢC tự ý commit hay tự ý đẩy code (`git push`) lên GitHub nếu không có sự cho phép rõ ràng từ người dùng. Chỉ khi nào người dùng trực tiếp yêu cầu commit hoặc push thì mới được phép thực hiện.

</laravel-boost-guidelines>
