# Sablefield

Sablefield's Salon Report is the salon and wellness record: a customer, a job, a price, and the person who did the work.

![Dashboard of Sablefield](docs/screenshots/dashboard.svg)

Salon Report is the salon and wellness desk Sablefield runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sablefield
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0695`
- Three roles: owner, lead, and floor
- Sample rows that name Sablefield and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 795 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sablefield uses Salon Report to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0695`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sablefield only.

## Books

### Salon Report

Table `b0695_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Salon Report record 1 · Amina Akter Sablefield · Sablefield · 3645.00
- Salon Report record 2 · Yusuf Ali Sablefield · Sablefield · 3669.00
- Salon Report record 3 · Noor Akter Sablefield · Sablefield · 3693.00
- Salon Report record 4 · Farid Ali Sablefield · Sablefield · 3717.00

### Accounts · Salon Report

Table `b0695_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Salon Report party 1 · Hana Akter Sablefield · Sablefield · 3656.00
- Salon Report party 2 · Imran Ali Sablefield · Sablefield · 3680.00
- Salon Report party 3 · Sadia Akter Sablefield · Sablefield · 3704.00
- Salon Report party 4 · Rahim Ali Sablefield · Sablefield · 3728.00

### Money · Sablefield

Table `b0695_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Salon Report cash 1 · Lamia Akter Sablefield · Sablefield · 3667.00
- Salon Report cash 2 · Kabir Ali Sablefield · Sablefield · 3691.00
- Salon Report cash 3 · Nusrat Akter Sablefield · Sablefield · 3715.00
- Salon Report cash 4 · Tariq Ali Sablefield · Sablefield · 3739.00

### Crew · Colombo

Table `b0695_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Salon Report crew 1 · Amina Akter Sablefield · Sablefield · 3678.00
- Salon Report crew 2 · Yusuf Ali Sablefield · Sablefield · 3702.00
- Salon Report crew 3 · Noor Akter Sablefield · Sablefield · 3726.00
- Salon Report crew 4 · Farid Ali Sablefield · Sablefield · 3750.00

### Suppliers · Salon Report

Table `b0695_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Salon Report supply 1 · Hana Akter Sablefield · Sablefield · 3689.00
- Salon Report supply 2 · Imran Ali Sablefield · Sablefield · 3713.00
- Salon Report supply 3 · Sadia Akter Sablefield · Sablefield · 3737.00
- Salon Report supply 4 · Rahim Ali Sablefield · Sablefield · 3761.00

### Diary · Sablefield

Table `b0695_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Salon Report diary 1 · Lamia Akter Sablefield · Sablefield · 3700.00
- Salon Report diary 2 · Kabir Ali Sablefield · Sablefield · 3724.00
- Salon Report diary 3 · Nusrat Akter Sablefield · Sablefield · 3748.00
- Salon Report diary 4 · Tariq Ali Sablefield · Sablefield · 3772.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sablefield Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Sablefield | manager@salon-report.test | password | Money, crew, and suppliers |
| Yusuf Ali Sablefield | staff@salon-report.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Report**. The first sample already there is “Salon Report record 1 · Amina Akter Sablefield · Sablefield”.
3. The lead checks **Money · Sablefield** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Salon Report**.
5. The day closes with a line on **Diary · Sablefield**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sablefield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sablefield uses it for the desk assistant: draft a reply, summarize **Diary · Sablefield**, or turn a salon and wellness note into a customer message in the language of Sri Lanka.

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

Sablefield uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `SABL-0695`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Report stay readable in the local script. A post, a knowledge article, or a record title from **Salon Report** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sablefield in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

