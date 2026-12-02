# Summitworks

Invoice Retail at Summitworks is how a Dublin shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Summitworks](docs/screenshots/dashboard.svg)

Invoice Retail is the retail desk Summitworks runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitworks
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0060`
- Three roles: owner, lead, and floor
- Sample rows that name Summitworks and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 160 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitworks uses Invoice Retail to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0060`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitworks only.

## Books

### Invoice Retail

Table `b0060_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Shelf price** (`shelf_price`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Invoice Retail record 1 · Elena Horvat Summitworks · Summitworks · 1180.00
- Invoice Retail record 2 · Jonas Silva Summitworks · Summitworks · 1204.00
- Invoice Retail record 3 · Ines Horvat Summitworks · Summitworks · 1228.00
- Invoice Retail record 4 · Hugo Silva Summitworks · Summitworks · 1252.00

### Accounts · Invoice Retail

Table `b0060_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Open balance** (`open_balance`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Invoice Retail party 1 · Greta Horvat Summitworks · Summitworks · 1191.00
- Invoice Retail party 2 · Luca Silva Summitworks · Summitworks · 1215.00
- Invoice Retail party 3 · Freya Horvat Summitworks · Summitworks · 1239.00
- Invoice Retail party 4 · Mateo Silva Summitworks · Summitworks · 1263.00

### Money · Summitworks

Table `b0060_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Invoice Retail cash 1 · Clara Horvat Summitworks · Summitworks · 1202.00
- Invoice Retail cash 2 · Soren Silva Summitworks · Summitworks · 1226.00
- Invoice Retail cash 3 · Petra Horvat Summitworks · Summitworks · 1250.00
- Invoice Retail cash 4 · Nolan Silva Summitworks · Summitworks · 1274.00

### Crew · Dublin

Table `b0060_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Invoice Retail crew 1 · Elena Horvat Summitworks · Summitworks · 1213.00
- Invoice Retail crew 2 · Jonas Silva Summitworks · Summitworks · 1237.00
- Invoice Retail crew 3 · Ines Horvat Summitworks · Summitworks · 1261.00
- Invoice Retail crew 4 · Hugo Silva Summitworks · Summitworks · 1285.00

### Suppliers · Invoice Retail

Table `b0060_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Invoice Retail supply 1 · Greta Horvat Summitworks · Summitworks · 1224.00
- Invoice Retail supply 2 · Luca Silva Summitworks · Summitworks · 1248.00
- Invoice Retail supply 3 · Freya Horvat Summitworks · Summitworks · 1272.00
- Invoice Retail supply 4 · Mateo Silva Summitworks · Summitworks · 1296.00

### Diary · Summitworks

Table `b0060_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Invoice Retail diary 1 · Clara Horvat Summitworks · Summitworks · 1235.00
- Invoice Retail diary 2 · Soren Silva Summitworks · Summitworks · 1259.00
- Invoice Retail diary 3 · Petra Horvat Summitworks · Summitworks · 1283.00
- Invoice Retail diary 4 · Nolan Silva Summitworks · Summitworks · 1307.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Summitworks | manager@invoice-retail.test | password | Money, crew, and suppliers |
| Jonas Silva Summitworks | staff@invoice-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Retail**. The first sample already there is “Invoice Retail record 1 · Elena Horvat Summitworks · Summitworks”.
3. The lead checks **Money · Summitworks** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Invoice Retail**.
5. The day closes with a line on **Diary · Summitworks**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitworks uses it for the desk assistant: draft a reply, summarize **Diary · Summitworks**, or turn a retail note into a customer message in the language of Ireland.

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

Summitworks uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `SUMM-0060`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Retail stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitworks in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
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

