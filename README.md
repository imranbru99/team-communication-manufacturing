# Vividhouse

Dublin is where Vividhouse put Team Communication Manufacturing. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Vividhouse](docs/screenshots/dashboard.svg)

Team Communication Manufacturing is the manufacturing desk Vividhouse runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividhouse
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0198`
- Three roles: owner, lead, and floor
- Sample rows that name Vividhouse and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 298 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividhouse uses Team Communication Manufacturing to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0198`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividhouse only.

## Books

### Team Communication Manufacturing

Table `b0198_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Team Communication Manufacturing record 1 · Elena Lind Vividhouse · Vividhouse · 3802.00
- Team Communication Manufacturing record 2 · Jonas Keller Vividhouse · Vividhouse · 3826.00
- Team Communication Manufacturing record 3 · Ines Lind Vividhouse · Vividhouse · 3850.00
- Team Communication Manufacturing record 4 · Hugo Keller Vividhouse · Vividhouse · 3874.00

### Accounts · Team Communication Manufacturing

Table `b0198_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Team Communication Manufacturing party 1 · Greta Lind Vividhouse · Vividhouse · 3813.00
- Team Communication Manufacturing party 2 · Luca Keller Vividhouse · Vividhouse · 3837.00
- Team Communication Manufacturing party 3 · Freya Lind Vividhouse · Vividhouse · 3861.00
- Team Communication Manufacturing party 4 · Mateo Keller Vividhouse · Vividhouse · 3885.00

### Money · Vividhouse

Table `b0198_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Team Communication Manufacturing cash 1 · Clara Lind Vividhouse · Vividhouse · 3824.00
- Team Communication Manufacturing cash 2 · Soren Keller Vividhouse · Vividhouse · 3848.00
- Team Communication Manufacturing cash 3 · Petra Lind Vividhouse · Vividhouse · 3872.00
- Team Communication Manufacturing cash 4 · Nolan Keller Vividhouse · Vividhouse · 3896.00

### Crew · Dublin

Table `b0198_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Team Communication Manufacturing crew 1 · Elena Lind Vividhouse · Vividhouse · 3835.00
- Team Communication Manufacturing crew 2 · Jonas Keller Vividhouse · Vividhouse · 3859.00
- Team Communication Manufacturing crew 3 · Ines Lind Vividhouse · Vividhouse · 3883.00
- Team Communication Manufacturing crew 4 · Hugo Keller Vividhouse · Vividhouse · 3907.00

### Suppliers · Team Communication Manufacturing

Table `b0198_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Team Communication Manufacturing supply 1 · Greta Lind Vividhouse · Vividhouse · 3846.00
- Team Communication Manufacturing supply 2 · Luca Keller Vividhouse · Vividhouse · 3870.00
- Team Communication Manufacturing supply 3 · Freya Lind Vividhouse · Vividhouse · 3894.00
- Team Communication Manufacturing supply 4 · Mateo Keller Vividhouse · Vividhouse · 3918.00

### Diary · Vividhouse

Table `b0198_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Team Communication Manufacturing diary 1 · Clara Lind Vividhouse · Vividhouse · 3857.00
- Team Communication Manufacturing diary 2 · Soren Keller Vividhouse · Vividhouse · 3881.00
- Team Communication Manufacturing diary 3 · Petra Lind Vividhouse · Vividhouse · 3905.00
- Team Communication Manufacturing diary 4 · Nolan Keller Vividhouse · Vividhouse · 3929.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Vividhouse | manager@team-communication-manufacturing.test | password | Money, crew, and suppliers |
| Jonas Keller Vividhouse | staff@team-communication-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Team Communication Manufacturing**. The first sample already there is “Team Communication Manufacturing record 1 · Elena Lind Vividhouse · Vividhouse”.
3. The lead checks **Money · Vividhouse** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Team Communication Manufacturing**.
5. The day closes with a line on **Diary · Vividhouse**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividhouse uses it for the desk assistant: draft a reply, summarize **Diary · Vividhouse**, or turn a manufacturing note into a customer message in the language of Ireland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Vividhouse uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `VIVI-0198`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Team Communication Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Team Communication Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividhouse in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

