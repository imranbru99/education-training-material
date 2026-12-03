# Willowroom

Willowroom's Education Training Material is the education record: a customer, a job, a price, and the person who did the work.

![Dashboard of Willowroom](docs/screenshots/dashboard.svg)

Education Training Material is the education desk Willowroom runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowroom
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0399`
- Three roles: owner, lead, and floor
- Sample rows that name Willowroom and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 499 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowroom uses Education Training Material to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0399`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowroom only.

## Books

### Education Training Material

Table `b0399_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Education Training Material record 1 · Amara Adebayo Willowroom · Willowroom · 2821.00
- Education Training Material record 2 · Chika Abebe Willowroom · Willowroom · 2845.00
- Education Training Material record 3 · Kwame Adebayo Willowroom · Willowroom · 2869.00
- Education Training Material record 4 · Amina Abebe Willowroom · Willowroom · 2893.00

### Accounts · Education Training Material

Table `b0399_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Learner note** (`learner_note`, text)
- **Customer since** (`since_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Education Training Material party 1 · Jelani Adebayo Willowroom · Willowroom · 2832.00
- Education Training Material party 2 · Zuri Abebe Willowroom · Willowroom · 2856.00
- Education Training Material party 3 · Kofi Adebayo Willowroom · Willowroom · 2880.00
- Education Training Material party 4 · Ayo Abebe Willowroom · Willowroom · 2904.00

### Money · Willowroom

Table `b0399_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Education Training Material cash 1 · Imani Adebayo Willowroom · Willowroom · 2843.00
- Education Training Material cash 2 · Thabo Abebe Willowroom · Willowroom · 2867.00
- Education Training Material cash 3 · Nia Adebayo Willowroom · Willowroom · 2891.00
- Education Training Material cash 4 · Sefu Abebe Willowroom · Willowroom · 2915.00

### Crew · Lagos

Table `b0399_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Education Training Material crew 1 · Amara Adebayo Willowroom · Willowroom · 2854.00
- Education Training Material crew 2 · Chika Abebe Willowroom · Willowroom · 2878.00
- Education Training Material crew 3 · Kwame Adebayo Willowroom · Willowroom · 2902.00
- Education Training Material crew 4 · Amina Abebe Willowroom · Willowroom · 2926.00

### Suppliers · Education Training Material

Table `b0399_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Education Training Material supply 1 · Jelani Adebayo Willowroom · Willowroom · 2865.00
- Education Training Material supply 2 · Zuri Abebe Willowroom · Willowroom · 2889.00
- Education Training Material supply 3 · Kofi Adebayo Willowroom · Willowroom · 2913.00
- Education Training Material supply 4 · Ayo Abebe Willowroom · Willowroom · 2937.00

### Diary · Willowroom

Table `b0399_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Education Training Material diary 1 · Imani Adebayo Willowroom · Willowroom · 2876.00
- Education Training Material diary 2 · Thabo Abebe Willowroom · Willowroom · 2900.00
- Education Training Material diary 3 · Nia Adebayo Willowroom · Willowroom · 2924.00
- Education Training Material diary 4 · Sefu Abebe Willowroom · Willowroom · 2948.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowroom Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Willowroom | manager@education-training-material.test | password | Money, crew, and suppliers |
| Chika Abebe Willowroom | staff@education-training-material.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Education Training Material**. The first sample already there is “Education Training Material record 1 · Amara Adebayo Willowroom · Willowroom”.
3. The lead checks **Money · Willowroom** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Education Training Material**.
5. The day closes with a line on **Diary · Willowroom**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowroom uses it for the desk assistant: draft a reply, summarize **Diary · Willowroom**, or turn a education note into a customer message in the language of Nigeria.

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

Willowroom uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `WILL-0399`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Education Training Material stay readable in the local script. A post, a knowledge article, or a record title from **Education Training Material** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowroom in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

