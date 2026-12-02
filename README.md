# Quietdesk

Quietdesk keeps Food Safety Checklist on one screen so a restaurant team in Warsaw can see jobs, stock, and cash together.

![Dashboard of Quietdesk](docs/screenshots/dashboard.svg)

Food Safety Checklist is the restaurant desk Quietdesk runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietdesk
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0115`
- Three roles: owner, lead, and floor
- Sample rows that name Quietdesk and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 215 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietdesk uses Food Safety Checklist to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0115`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietdesk only.

## Books

### Food Safety Checklist

Table `b0115_record`.

- **Checklist** (`checklist_name`, string)
- **Site** (`site_name`, string)
- **Checked at** (`checked_at`, datetime)
- **Hazard note** (`hazard_note`, text)
- **Fired at** (`fired_at`, datetime)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Food Safety Checklist record 1 · Elena Silva Quietdesk · Quietdesk · 2225.00
- Food Safety Checklist record 2 · Jonas Horvat Quietdesk · Quietdesk · 2249.00
- Food Safety Checklist record 3 · Ines Silva Quietdesk · Quietdesk · 2273.00
- Food Safety Checklist record 4 · Hugo Horvat Quietdesk · Quietdesk · 2297.00

### Accounts · Food Safety Checklist

Table `b0115_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Priority** (`priority_band`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Food Safety Checklist party 1 · Greta Silva Quietdesk · Quietdesk · 2236.00
- Food Safety Checklist party 2 · Luca Horvat Quietdesk · Quietdesk · 2260.00
- Food Safety Checklist party 3 · Freya Silva Quietdesk · Quietdesk · 2284.00
- Food Safety Checklist party 4 · Mateo Horvat Quietdesk · Quietdesk · 2308.00

### Money · Quietdesk

Table `b0115_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Food Safety Checklist cash 1 · Clara Silva Quietdesk · Quietdesk · 2247.00
- Food Safety Checklist cash 2 · Soren Horvat Quietdesk · Quietdesk · 2271.00
- Food Safety Checklist cash 3 · Petra Silva Quietdesk · Quietdesk · 2295.00
- Food Safety Checklist cash 4 · Nolan Horvat Quietdesk · Quietdesk · 2319.00

### Crew · Warsaw

Table `b0115_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Food Safety Checklist crew 1 · Elena Silva Quietdesk · Quietdesk · 2258.00
- Food Safety Checklist crew 2 · Jonas Horvat Quietdesk · Quietdesk · 2282.00
- Food Safety Checklist crew 3 · Ines Silva Quietdesk · Quietdesk · 2306.00
- Food Safety Checklist crew 4 · Hugo Horvat Quietdesk · Quietdesk · 2330.00

### Suppliers · Food Safety Checklist

Table `b0115_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Food Safety Checklist supply 1 · Greta Silva Quietdesk · Quietdesk · 2269.00
- Food Safety Checklist supply 2 · Luca Horvat Quietdesk · Quietdesk · 2293.00
- Food Safety Checklist supply 3 · Freya Silva Quietdesk · Quietdesk · 2317.00
- Food Safety Checklist supply 4 · Mateo Horvat Quietdesk · Quietdesk · 2341.00

### Diary · Quietdesk

Table `b0115_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Food Safety Checklist diary 1 · Clara Silva Quietdesk · Quietdesk · 2280.00
- Food Safety Checklist diary 2 · Soren Horvat Quietdesk · Quietdesk · 2304.00
- Food Safety Checklist diary 3 · Petra Silva Quietdesk · Quietdesk · 2328.00
- Food Safety Checklist diary 4 · Nolan Horvat Quietdesk · Quietdesk · 2352.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Quietdesk | manager@food-safety-checklist.test | password | Money, crew, and suppliers |
| Jonas Horvat Quietdesk | staff@food-safety-checklist.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Food Safety Checklist**. The first sample already there is “Food Safety Checklist record 1 · Elena Silva Quietdesk · Quietdesk”.
3. The lead checks **Money · Quietdesk** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Food Safety Checklist**.
5. The day closes with a line on **Diary · Quietdesk**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietdesk uses it for the desk assistant: draft a reply, summarize **Diary · Quietdesk**, or turn a restaurant note into a customer message in the language of Poland.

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

Quietdesk uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `QUIE-0115`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Food Safety Checklist stay readable in the local script. A post, a knowledge article, or a record title from **Food Safety Checklist** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietdesk in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

