# Kindredfield

Professional Expense at Kindredfield is how a Accra office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Kindredfield](docs/screenshots/dashboard.svg)

Professional Expense is the professional services desk Kindredfield runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredfield
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0676`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredfield and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 776 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredfield uses Professional Expense to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0676`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredfield only.

## Books

### Professional Expense

Table `b0676_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional Expense record 1 · Amara Mwangi Kindredfield · Kindredfield · 3284.00
- Professional Expense record 2 · Chika Okeke Kindredfield · Kindredfield · 3308.00
- Professional Expense record 3 · Kwame Mwangi Kindredfield · Kindredfield · 3332.00
- Professional Expense record 4 · Amina Okeke Kindredfield · Kindredfield · 3356.00

### Accounts · Professional Expense

Table `b0676_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Professional Expense party 1 · Jelani Mwangi Kindredfield · Kindredfield · 3295.00
- Professional Expense party 2 · Zuri Okeke Kindredfield · Kindredfield · 3319.00
- Professional Expense party 3 · Kofi Mwangi Kindredfield · Kindredfield · 3343.00
- Professional Expense party 4 · Ayo Okeke Kindredfield · Kindredfield · 3367.00

### Money · Kindredfield

Table `b0676_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Professional Expense cash 1 · Imani Mwangi Kindredfield · Kindredfield · 3306.00
- Professional Expense cash 2 · Thabo Okeke Kindredfield · Kindredfield · 3330.00
- Professional Expense cash 3 · Nia Mwangi Kindredfield · Kindredfield · 3354.00
- Professional Expense cash 4 · Sefu Okeke Kindredfield · Kindredfield · 3378.00

### Crew · Accra

Table `b0676_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Expense crew 1 · Amara Mwangi Kindredfield · Kindredfield · 3317.00
- Professional Expense crew 2 · Chika Okeke Kindredfield · Kindredfield · 3341.00
- Professional Expense crew 3 · Kwame Mwangi Kindredfield · Kindredfield · 3365.00
- Professional Expense crew 4 · Amina Okeke Kindredfield · Kindredfield · 3389.00

### Suppliers · Professional Expense

Table `b0676_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Expense supply 1 · Jelani Mwangi Kindredfield · Kindredfield · 3328.00
- Professional Expense supply 2 · Zuri Okeke Kindredfield · Kindredfield · 3352.00
- Professional Expense supply 3 · Kofi Mwangi Kindredfield · Kindredfield · 3376.00
- Professional Expense supply 4 · Ayo Okeke Kindredfield · Kindredfield · 3400.00

### Diary · Kindredfield

Table `b0676_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Expense diary 1 · Imani Mwangi Kindredfield · Kindredfield · 3339.00
- Professional Expense diary 2 · Thabo Okeke Kindredfield · Kindredfield · 3363.00
- Professional Expense diary 3 · Nia Mwangi Kindredfield · Kindredfield · 3387.00
- Professional Expense diary 4 · Sefu Okeke Kindredfield · Kindredfield · 3411.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredfield Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Kindredfield | manager@professional-expense.test | password | Money, crew, and suppliers |
| Chika Okeke Kindredfield | staff@professional-expense.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Expense**. The first sample already there is “Professional Expense record 1 · Amara Mwangi Kindredfield · Kindredfield”.
3. The lead checks **Money · Kindredfield** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Professional Expense**.
5. The day closes with a line on **Diary · Kindredfield**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredfield uses it for the desk assistant: draft a reply, summarize **Diary · Kindredfield**, or turn a professional services note into a customer message in the language of Ghana.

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

Kindredfield uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `KIND-0676`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Expense stay readable in the local script. A post, a knowledge article, or a record title from **Professional Expense** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredfield in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

