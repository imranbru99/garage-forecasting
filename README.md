# Pioneerbarn

In Addis Ababa, Pioneerbarn runs Garage Forecasting as the daily book of the garage, from the first quote to the paid invoice.

![Dashboard of Pioneerbarn](docs/screenshots/dashboard.svg)

Garage Forecasting is the automotive desk Pioneerbarn runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerbarn
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0770`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerbarn and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 870 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerbarn uses Garage Forecasting to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0770`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerbarn only.

## Books

### Garage Forecasting

Table `b0770_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Garage Forecasting record 1 · Amara Boateng Pioneerbarn · Pioneerbarn · 270.00
- Garage Forecasting record 2 · Chika Osei Pioneerbarn · Pioneerbarn · 294.00
- Garage Forecasting record 3 · Kwame Boateng Pioneerbarn · Pioneerbarn · 318.00
- Garage Forecasting record 4 · Amina Osei Pioneerbarn · Pioneerbarn · 342.00

### Accounts · Garage Forecasting

Table `b0770_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Garage Forecasting party 1 · Jelani Boateng Pioneerbarn · Pioneerbarn · 281.00
- Garage Forecasting party 2 · Zuri Osei Pioneerbarn · Pioneerbarn · 305.00
- Garage Forecasting party 3 · Kofi Boateng Pioneerbarn · Pioneerbarn · 329.00
- Garage Forecasting party 4 · Ayo Osei Pioneerbarn · Pioneerbarn · 353.00

### Money · Pioneerbarn

Table `b0770_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Garage Forecasting cash 1 · Imani Boateng Pioneerbarn · Pioneerbarn · 292.00
- Garage Forecasting cash 2 · Thabo Osei Pioneerbarn · Pioneerbarn · 316.00
- Garage Forecasting cash 3 · Nia Boateng Pioneerbarn · Pioneerbarn · 340.00
- Garage Forecasting cash 4 · Sefu Osei Pioneerbarn · Pioneerbarn · 364.00

### Crew · Addis Ababa

Table `b0770_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Garage Forecasting crew 1 · Amara Boateng Pioneerbarn · Pioneerbarn · 303.00
- Garage Forecasting crew 2 · Chika Osei Pioneerbarn · Pioneerbarn · 327.00
- Garage Forecasting crew 3 · Kwame Boateng Pioneerbarn · Pioneerbarn · 351.00
- Garage Forecasting crew 4 · Amina Osei Pioneerbarn · Pioneerbarn · 375.00

### Suppliers · Garage Forecasting

Table `b0770_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Garage Forecasting supply 1 · Jelani Boateng Pioneerbarn · Pioneerbarn · 314.00
- Garage Forecasting supply 2 · Zuri Osei Pioneerbarn · Pioneerbarn · 338.00
- Garage Forecasting supply 3 · Kofi Boateng Pioneerbarn · Pioneerbarn · 362.00
- Garage Forecasting supply 4 · Ayo Osei Pioneerbarn · Pioneerbarn · 386.00

### Diary · Pioneerbarn

Table `b0770_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Forecasting diary 1 · Imani Boateng Pioneerbarn · Pioneerbarn · 325.00
- Garage Forecasting diary 2 · Thabo Osei Pioneerbarn · Pioneerbarn · 349.00
- Garage Forecasting diary 3 · Nia Boateng Pioneerbarn · Pioneerbarn · 373.00
- Garage Forecasting diary 4 · Sefu Osei Pioneerbarn · Pioneerbarn · 397.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerbarn Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Pioneerbarn | manager@garage-forecasting.test | password | Money, crew, and suppliers |
| Chika Osei Pioneerbarn | staff@garage-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Forecasting**. The first sample already there is “Garage Forecasting record 1 · Amara Boateng Pioneerbarn · Pioneerbarn”.
3. The lead checks **Money · Pioneerbarn** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Garage Forecasting**.
5. The day closes with a line on **Diary · Pioneerbarn**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerbarn uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerbarn**, or turn a automotive note into a customer message in the language of Ethiopia.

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

Pioneerbarn uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `PION-0770`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Garage Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerbarn in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

