# Renel Ghana Foundation website

A Laravel application for the Renel Ghana Foundation public website and its protected content, finance, and enquiries dashboard. The public site uses Blade, Tailwind CSS, Alpine.js, and Lucide icons. Content and donation records are stored in MySQL through Eloquent.

## Requirements

- PHP 8.3 or later with Laravel's required extensions, Composer, and MySQL 8.0+ or a compatible MariaDB release.
- Node.js and npm for compiling the frontend assets.
- A web server configured to serve the Laravel `public/` directory.

Laravel 13 requires PHP 8.3 or later. For cPanel, select PHP 8.3 or a newer version supported by the host.

## Local setup

1. Create a MySQL database and a database user for the application.
2. Install dependencies and prepare the environment:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, copy the environment file with `Copy-Item .env.example .env`.

3. Set `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
4. Migrate and seed reference content, then create the first administrator:

   ```sh
   php artisan migrate --seed
   php artisan foundation:admin
   ```

   The seeder creates roles, permissions, focus areas, project categories, and a story category. It does not create a pretend administrator, project, testimonial, partnership, or impact figure. The interactive admin command asks for the first administrator's name, email, and password.

5. Install and compile the frontend:

   ```sh
   npm install
   npm run build
   php artisan storage:link
   ```

6. Run the local server with `php artisan serve` and visit `/`. Sign in at `/admin/login`.

## Main routes

- Public: `/`, `/about`, `/focus-areas`, `/projects`, `/impact`, `/stories`, `/get-involved`, `/contact`, and `/donate`.
- Admin: `/admin/login` and `/admin`.
- Machine-readable: `/sitemap.xml` and `/robots.txt`.

The admin dashboard includes project, story, impact statistic, page and organization content, media, enquiries, newsletter, donation, administrator, website settings, and navigation menu management. Seeded roles are Super Administrator, Administrator, Content Editor, and Finance / Donations Manager. The first administrator receives the Super Administrator role.

## Integrations

### Brevo SMTP

The application uses Laravel's SMTP mail transport. Add the Brevo SMTP login and SMTP key to server environment variables; use a verified sender address. Example:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=your-brevo-smtp-login
MAIL_PASSWORD=your-brevo-smtp-key
MAIL_FROM_ADDRESS=verified-sender@example.org
MAIL_FROM_NAME="Renel Ghana Foundation"
FOUNDATION_NOTIFICATION_EMAIL=office@example.org
```

Contact, volunteer, and partnership submissions send branded notices. Newsletter confirmation, unsubscribe, and donor receipt flows are included. Mail credentials belong in the server environment, never in the database or source control.

### Donations

Online payments remain disabled until the selected provider is configured. Add the provider's secret in `.env`, then choose the provider under **Admin → Website settings**:

```dotenv
PAYMENT_GATEWAY=paystack
PAYSTACK_SECRET_KEY=
FLUTTERWAVE_SECRET_KEY=
FLUTTERWAVE_SECRET_HASH=
DONATION_CURRENCY=GHS
```

Configure the provider callback URL as `https://your-domain.example/donations/callback` and its webhook as `https://your-domain.example/payments/paystack/webhook` or `https://your-domain.example/payments/flutterwave/webhook`. Webhooks and browser returns both trigger server-side verification; the app checks the reference, amount, and currency before marking a donation successful. Card data is handled by the gateway and is not stored here. Monthly giving stays unavailable until a recurring-payment flow is implemented for a configured provider.

### Analytics and Search Console

Add a GA4 Measurement ID in **Admin → Website settings**. Analytics does not load until a visitor accepts the cookie prompt. The donation-complete event is emitted only for a server-verified successful donation. Paste the Search Console verification token in the same settings page.

### Branding, links, and contact information

Website settings accept logo and favicon URLs, contact details, map embed URL, and social profile URLs. **Admin → Navigation menus** edits the desktop/mobile primary navigation and footer Explore list. Use one `Label|/path` per line, or an HTTPS URL for an external destination.

## Tests and production assets

Run the feature suite with:

```sh
php artisan test
```

Compile optimized CSS and JavaScript with:

```sh
npm run build
```

## cPanel deployment

The cPanel ZIP is a ready-to-upload release: it includes production Composer dependencies and compiled frontend assets, and excludes `.env`, local databases, logs, and development files. You do not need Composer, Node.js, or terminal commands to install it. The ZIP also includes a plain-language `START-HERE.txt` guide.

1. In cPanel, create a MySQL database and user with **all privileges** on that database. Keep the database name, username, and password available for the setup form.
2. Upload and extract the ZIP outside the public web root if your host allows it. Set the domain's document root to the extracted folder's `public/` directory. The web root must not expose `.env`, application source, or `storage/`.
3. Select PHP 8.3 or newer and enable Laravel's required extensions, including Ctype, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PDO/MySQL, Session, Tokenizer, and XML. Make `storage/` and `bootstrap/cache/` writable by PHP.
4. Visit `https://your-domain.example/install.php`. Follow the checks and enter your website address, database details, and a unique administrator password of at least 12 characters. The installer generates the production key, verifies that the database is empty, creates the tables and starter content, and provisions your administrator.
5. When setup completes, sign in at `/admin/login`. Remove `public/install.php` in cPanel File Manager if it was not removed automatically. The installation lock also prevents the wizard from running again.

If setup reports an error, check `storage/logs/installer.log` or ask your hosting provider for help. The installer never overwrites a populated database. It uses file-based sessions and cache, synchronous jobs, and log-only mail by default for shared hosting. Configure SMTP and any payment integrations separately before enabling those services. If the host cannot set the domain document root to `public/`, ask the host for a secure Laravel deployment method; do not expose the whole application in `public_html`.

## Operations and content guidance

- Keep database and uploaded-media backups off the web server and test that they can be restored.
- Review `storage/logs/laravel.log` after deployment and configure log rotation through the host.
- `QUEUE_CONNECTION=database` is available for queued work. Configure a persistent queue worker before dispatching jobs to it; otherwise use synchronous mail delivery or set `QUEUE_CONNECTION=sync` on shared hosting.
- Update dependencies regularly and deploy security updates promptly.
- Add only verified organizational history, leadership, partner names, testimonials, project outcomes, and impact figures. Replace illustrative stock photography with images approved for the foundation's use and add descriptive alt text.
