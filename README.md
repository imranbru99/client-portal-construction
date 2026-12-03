# Driftyard

Driftyard in Kathmandu: For construction in Kathmandu, Driftyard uses Client Portal Construction instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Driftyard](docs/screenshots/dashboard.svg)

Client Portal Construction is the construction desk Driftyard runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftyard
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0280`
- Three roles: owner, lead, and floor
- Sample rows that name Driftyard and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 380 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftyard uses Client Portal Construction to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0280`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftyard only.

## Books

### Client Portal Construction

Table `b0280_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Safe to work** (`safe_to_work`, bool)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Client Portal Construction record 1 · Amina Ali Driftyard · Driftyard · 560.00
- Client Portal Construction record 2 · Yusuf Akter Driftyard · Driftyard · 584.00
- Client Portal Construction record 3 · Noor Ali Driftyard · Driftyard · 608.00
- Client Portal Construction record 4 · Farid Akter Driftyard · Driftyard · 632.00

### Accounts · Client Portal Construction

Table `b0280_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Account note** (`account_note`, text)
- **Location** (`location_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Client Portal Construction party 1 · Hana Ali Driftyard · Driftyard · 571.00
- Client Portal Construction party 2 · Imran Akter Driftyard · Driftyard · 595.00
- Client Portal Construction party 3 · Sadia Ali Driftyard · Driftyard · 619.00
- Client Portal Construction party 4 · Rahim Akter Driftyard · Driftyard · 643.00

### Money · Driftyard

Table `b0280_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Client Portal Construction cash 1 · Lamia Ali Driftyard · Driftyard · 582.00
- Client Portal Construction cash 2 · Kabir Akter Driftyard · Driftyard · 606.00
- Client Portal Construction cash 3 · Nusrat Ali Driftyard · Driftyard · 630.00
- Client Portal Construction cash 4 · Tariq Akter Driftyard · Driftyard · 654.00

### Crew · Kathmandu

Table `b0280_crew`.

- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Client Portal Construction crew 1 · Amina Ali Driftyard · Driftyard · 593.00
- Client Portal Construction crew 2 · Yusuf Akter Driftyard · Driftyard · 617.00
- Client Portal Construction crew 3 · Noor Ali Driftyard · Driftyard · 641.00
- Client Portal Construction crew 4 · Farid Akter Driftyard · Driftyard · 665.00

### Suppliers · Client Portal Construction

Table `b0280_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Client Portal Construction supply 1 · Hana Ali Driftyard · Driftyard · 604.00
- Client Portal Construction supply 2 · Imran Akter Driftyard · Driftyard · 628.00
- Client Portal Construction supply 3 · Sadia Ali Driftyard · Driftyard · 652.00
- Client Portal Construction supply 4 · Rahim Akter Driftyard · Driftyard · 676.00

### Diary · Driftyard

Table `b0280_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Client Portal Construction diary 1 · Lamia Ali Driftyard · Driftyard · 615.00
- Client Portal Construction diary 2 · Kabir Akter Driftyard · Driftyard · 639.00
- Client Portal Construction diary 3 · Nusrat Ali Driftyard · Driftyard · 663.00
- Client Portal Construction diary 4 · Tariq Akter Driftyard · Driftyard · 687.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftyard Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Driftyard | manager@client-portal-construction.test | password | Money, crew, and suppliers |
| Yusuf Akter Driftyard | staff@client-portal-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Portal Construction**. The first sample already there is “Client Portal Construction record 1 · Amina Ali Driftyard · Driftyard”.
3. The lead checks **Money · Driftyard** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Client Portal Construction**.
5. The day closes with a line on **Diary · Driftyard**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftyard uses it for the desk assistant: draft a reply, summarize **Diary · Driftyard**, or turn a construction note into a customer message in the language of Nepal.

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

Driftyard uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `DRIF-0280`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Portal Construction stay readable in the local script. A post, a knowledge article, or a record title from **Client Portal Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftyard in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

