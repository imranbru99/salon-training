# Clearloft

Salon Training at Clearloft is how a Addis Ababa salon opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Clearloft](docs/screenshots/dashboard.svg)

Salon Training is the salon and wellness desk Clearloft runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearloft
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0724`
- Three roles: owner, lead, and floor
- Sample rows that name Clearloft and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 824 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearloft uses Salon Training to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0724`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearloft only.

## Books

### Salon Training

Table `b0724_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Salon Training record 1 · Amara Abebe Clearloft · Clearloft · 4196.00
- Salon Training record 2 · Chika Adebayo Clearloft · Clearloft · 4220.00
- Salon Training record 3 · Kwame Abebe Clearloft · Clearloft · 4244.00
- Salon Training record 4 · Amina Adebayo Clearloft · Clearloft · 4268.00

### Accounts · Salon Training

Table `b0724_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Salon Training party 1 · Jelani Abebe Clearloft · Clearloft · 4207.00
- Salon Training party 2 · Zuri Adebayo Clearloft · Clearloft · 4231.00
- Salon Training party 3 · Kofi Abebe Clearloft · Clearloft · 4255.00
- Salon Training party 4 · Ayo Adebayo Clearloft · Clearloft · 4279.00

### Money · Clearloft

Table `b0724_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Salon Training cash 1 · Imani Abebe Clearloft · Clearloft · 4218.00
- Salon Training cash 2 · Thabo Adebayo Clearloft · Clearloft · 4242.00
- Salon Training cash 3 · Nia Abebe Clearloft · Clearloft · 4266.00
- Salon Training cash 4 · Sefu Adebayo Clearloft · Clearloft · 4290.00

### Crew · Addis Ababa

Table `b0724_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Salon Training crew 1 · Amara Abebe Clearloft · Clearloft · 4229.00
- Salon Training crew 2 · Chika Adebayo Clearloft · Clearloft · 4253.00
- Salon Training crew 3 · Kwame Abebe Clearloft · Clearloft · 4277.00
- Salon Training crew 4 · Amina Adebayo Clearloft · Clearloft · 4301.00

### Suppliers · Salon Training

Table `b0724_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Salon Training supply 1 · Jelani Abebe Clearloft · Clearloft · 4240.00
- Salon Training supply 2 · Zuri Adebayo Clearloft · Clearloft · 4264.00
- Salon Training supply 3 · Kofi Abebe Clearloft · Clearloft · 4288.00
- Salon Training supply 4 · Ayo Adebayo Clearloft · Clearloft · 4312.00

### Diary · Clearloft

Table `b0724_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Salon Training diary 1 · Imani Abebe Clearloft · Clearloft · 4251.00
- Salon Training diary 2 · Thabo Adebayo Clearloft · Clearloft · 4275.00
- Salon Training diary 3 · Nia Abebe Clearloft · Clearloft · 4299.00
- Salon Training diary 4 · Sefu Adebayo Clearloft · Clearloft · 4323.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearloft Owner | admin@example.com | password | Every book, settings, and users |
| Amara Abebe Clearloft | manager@salon-training.test | password | Money, crew, and suppliers |
| Chika Adebayo Clearloft | staff@salon-training.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Training**. The first sample already there is “Salon Training record 1 · Amara Abebe Clearloft · Clearloft”.
3. The lead checks **Money · Clearloft** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Salon Training**.
5. The day closes with a line on **Diary · Clearloft**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearloft uses it for the desk assistant: draft a reply, summarize **Diary · Clearloft**, or turn a salon and wellness note into a customer message in the language of Ethiopia.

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

Clearloft uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `CLEA-0724`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Training stay readable in the local script. A post, a knowledge article, or a record title from **Salon Training** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearloft in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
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

