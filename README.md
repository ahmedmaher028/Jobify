<div align="center">
  <img src="public/images/jobify.svg" width="96" alt="Jobify career-growth logo">

  <h1>Jobify</h1>

  <p><strong>Find your next great job — or post one in minutes.</strong></p>

  <p><em>Discover. Apply. Grow.</em></p>

  <p>
    <a href="https://laravel.com"><img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white"></a>
    <a href="https://www.php.net"><img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white"></a>
    <img alt="MySQL or SQLite" src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white">
    <img alt="Blade and Tailwind CSS" src="https://img.shields.io/badge/UI-Blade%20%2B%20Tailwind-06B6D4?logo=tailwindcss&logoColor=white">
    <img alt="Tests: 7 passing" src="https://img.shields.io/badge/Tests-7%20passing-22C55E">
    <img alt="License: MIT" src="https://img.shields.io/badge/License-MIT-22C55E">
  </p>

  <p>
    <img src="public/images/jobify-preview.jpg" alt="Jobify homepage preview" width="720" />
  </p>

  <p>
    <a href="#why-jobify">Why Jobify</a> ·
    <a href="#the-job-seekers-journey">Job seekers</a> ·
    <a href="#companies">Companies</a> ·
    <a href="#applications">Applications</a> ·
    <a href="#employers">Employers</a> ·
    <a href="#architecture">Architecture</a> ·
    <a href="#database">Database</a> ·
    <a href="#quick-start">Quick start</a>
  </p>
</div>

---

> **Jobify** is a complete job board built end-to-end with Laravel 13. It connects
> job seekers, employers, company profiles and CV applications in one focused
> workflow: browse and filter roles, explore company profiles, apply with a CV,
> and follow every application from `pending` to `offered`.

<div align="center">

| **4** | **5** | **6** | **6** | **7** |
|:---:|:---:|:---:|:---:|:---:|
| core tables | application statuses | seeded companies | seeded listings | tests passing |

</div>

---

## Table of contents

- [Why Jobify?](#why-jobify)
- [The job seeker's journey](#the-job-seekers-journey)
- [Companies](#companies)
- [Applications](#applications)
- [Employers and listing management](#employers-and-listing-management)
- [Accounts and authentication](#accounts-and-authentication)
- [Architecture](#architecture)
- [Uploads and storage](#uploads-and-storage)
- [Tech stack](#tech-stack)
- [Quick start](#quick-start)
- [Demo accounts](#demo-accounts)
- [Troubleshooting](#troubleshooting)
- [Testing](#testing)
- [Security](#security)
- [Database](#database)
- [Application map](#application-map)
- [Project structure](#project-structure)
- [Production checklist](#production-checklist)
- [Contributing](#contributing)
- [License](#license)

---

## Why Jobify?

Many job board projects stop at "users can create listings." Jobify goes further
and models the complete hiring loop.

- **A real application lifecycle.** Job seekers upload a CV, submit an optional
  cover letter, track status history and withdraw when needed. Employers review
  candidates and move them through five clear stages.
- **Company profiles are first-class.** Every listing is linked to a company
  record with a logo, industry, location, website, description and open roles.
  New companies are created automatically when an employer posts a job.
- **Ownership-aware by design.** Only the listing owner can edit or delete a
  listing, review its applicants or change application statuses. Only the
  applicant can withdraw an application.
- **A polished dark interface.** Deep charcoal surfaces, violet accents, shared
  Blade components and a transparent career-growth logo create a consistent,
  responsive experience on mobile and desktop.
- **A believable seeded workspace.** Two demo accounts, six companies and six
  linked listings are seeded so the app feels alive on first boot.
- **Modern foundations from day one.** Laravel 13, PHP 8.3+, MySQL configuration
  and a clean Blade + Tailwind CSS front end.

---

## The job seeker's journey

### Discovery on the home page

The landing page is built for finding a role quickly:

- A hero search bar on the guest home page.
- **Top jobs** cards for the first three listings, with company links and logos.
- A **Tags** cloud built from the unique tags across the current listings.
- A **Find Jobs** list with company logos, tags, locations and posting age.
- Pagination at **six listings per page**.

Search filters across listing titles, descriptions and tags. Clicking a tag pill
or entering a search term narrows the results using the `Listing::filter` scope.

### Listing details

Each listing page presents the role, company, location, tags, full description
and contact links. A sidebar surfaces the linked company profile and adapts the
application panel to the visitor:

| Visitor | What they see |
| --- | --- |
| **Guest** | Login and registration prompts to apply |
| **Listing owner** | Application count and a link to manage candidates |
| **Applicant who already applied** | Current status and a link to application history |
| **Signed-in job seeker** | CV upload form and optional cover letter field |

### Applying with a CV

Signed-in users can apply from any listing they do not own:

- Upload a **PDF, DOC or DOCX** CV up to **5 MB**.
- Add an optional cover letter up to **2,000 characters**.
- The CV is stored on the `public` disk under `cvs/`.
- A new application starts in the `pending` status.
- Duplicate applications are prevented by both a controller check and a database
  unique constraint on `(listing_id, user_id)`.
- Listing owners cannot apply to their own jobs.

### Tracking applications

The **My Applications** page (`/applications`) is the applicant's home base. It
shows summary cards for total applications, roles in progress and offers, then
lists every application with its company, location, applied date, cover letter
preview, colored status badge, CV download link and withdraw action.

Withdrawing an application deletes both the database record and the stored CV
file.

---

## Companies

Jobify gives every employer a proper profile instead of leaving company details
as loose text on a job post.

- The **Companies** directory (`/companies`) ranks companies by open listing
  count, then alphabetically, and shows each company's logo, industry, location,
  description and number of open roles.
- Each company has a dedicated profile at `/companies/{slug}` with a profile
  header, website link, description and every open role at that company.
- Company slugs are used in public URLs through `Company::getRouteKeyName()`.
- Six seeded company logos live in `public/images/companies/`.
- Listing forms link to an existing company by name or create a new company
  profile automatically through `ListingController::resolveCompany()`.
- Logos fall back from the listing's uploaded logo to the company profile logo,
  and finally to a clean initial letter when no image exists.

---

## Applications

### Application statuses

Applications move through five employer-managed states:

```text
pending ──► reviewed ──► interview ──► offered
   │            │             │
   └────────────┴─────────────┴──────► rejected
```

| Status | Meaning |
| --- | --- |
| `pending` | Application submitted and awaiting review |
| `reviewed` | Employer has reviewed the CV |
| `interview` | Candidate has moved to the interview stage |
| `offered` | An offer has been extended |
| `rejected` | Application was not selected |

Status badges are rendered by the shared `<x-status-badge>` component with a
distinct color for each stage. Status values are validated with `Rule::in()` so
only known states can be saved.

### Employer review

Listing owners open `/listings/{listing}/applications` from their manage
dashboard to see every applicant for that role:

- Applicant name, email and application date.
- Cover letter preview and a CV download link.
- A status selector that updates the application in place.
- A count of total applicants for the listing.

Only the listing owner can view this page or update statuses. Any other signed-in
user receives a `403` response.

### CV access

CVs are private to the people involved in the application. The download route
`/applications/{application}/cv` allows only the applicant who submitted the CV
or the owner of the listing being applied to. Missing files return `404`.

---

## Employers and listing management

Signed-in users can post roles, manage their listings and review candidates from
the **Manage Jobs** dashboard (`/listings/manage`).

- **Create and edit listings** with title, company, location, contact email,
  website, comma-separated tags, description and an optional company logo.
- **Automatic company linking** keeps the `companies` table in sync with the
  company name entered on a listing.
- **Logo uploads** are stored on the `public` disk under `logos/`.
- **Ownership protection** blocks non-owners from editing, updating or deleting a
  listing with `403 Unauthorized Action`.
- **Safe cleanup** removes uploaded listing logos and all applicant CV files when
  a listing is deleted. Seeded `images/...` logos are never removed.
- **Application counts** appear beside each listing on the manage dashboard for
  quick access to candidate review.

---

## Accounts and authentication

Jobify uses Laravel's session guard and keeps authentication intentionally
straightforward:

- **Registration** at `/register` validates a name of at least three characters,
  a unique email address and a confirmed password of at least six characters.
  Passwords are hashed with `bcrypt()` and the new user is signed in immediately.
- **Login** at `/login` authenticates with email and password, regenerates the
  session and redirects home with a flash message.
- **Logout** invalidates the session and regenerates the CSRF token.
- **Navigation** adapts to auth state: guests see Login and Register, while
  signed-in users see Manage, Logout, the Applications link and their name.
- **Route protection** uses `auth` middleware on all listing and application
  management routes, plus explicit ownership checks inside controllers.

There are no separate admin roles or permission packages; ownership is tied
directly to the user who created a listing or submitted an application.

---

## Architecture

Jobify follows a compact Laravel MVC structure built around four controllers and
four Eloquent models.

```text
Request
  → Route              routes/web.php
  → Middleware         auth · guest · web (session, CSRF)
  → Controller         validation, ownership checks, orchestration
  → Eloquent model     relationships, scopes, logo URL accessors
  → Blade view         layout, cards, badges and shared components
  → Response           HTML or redirect with flash message
```

### Application layers

| Layer | Responsibility |
| --- | --- |
| **Routes** | Public job/company browsing, auth, listing CRUD and application actions |
| **Controllers** | `ListingController`, `CompanyController`, `ApplicationController`, `UserController` |
| **Models** | `User`, `Company`, `Listing`, `Application` with relationships and helpers |
| **Validation** | Inline request validation for listings, users, CVs and statuses |
| **Blade components** | Layout, card, listing card, listing tags, status badge, flash message |
| **Storage** | Public disk for uploaded logos and CVs; seeded SVGs for company logos |
| **Tests** | Feature coverage for companies and the CV application workflow |

### Key request flows

1. **Home page** — `ListingController@index` eager-loads company profiles, applies
   the search/tag filter, orders newest-first and paginates six listings.
2. **Listing creation** — validates the form, resolves or creates the company,
   stores an optional logo, assigns the authenticated user and redirects home.
3. **CV application** — blocks self-applications and duplicates, validates the CV
   and cover letter, stores the file and creates a `pending` application.
4. **Status update** — verifies listing ownership, validates the status against
   the five allowed values and updates the application.
5. **Company profile** — resolves the company by slug, loads its listing count
   and renders its open roles.

---

## Uploads and storage

Uploaded files live on Laravel's `public` disk and require the storage symlink.

```text
Employer uploads a logo
        ↓
ListingController@store / @update
  · stores file in storage/app/public/logos
        ↓
php artisan storage:link
  · public/storage → storage/app/public
        ↓
Listing::logo_url / display_logo_url
  · falls back to company logo, then initial letter
```

```text
Applicant uploads a CV
        ↓
ApplicationController@store
  · PDF, DOC or DOCX
  · maximum 5 MB
  · stores file in storage/app/public/cvs
        ↓
Authorized download route
  · applicant or listing owner only
```

Seeded company logos are stored in `public/images/companies/` and served
directly without the storage symlink. Deleting an uploaded logo or withdrawing
an application removes the associated file from disk.

---

## Tech stack

### Backend

| Layer | Choice |
| --- | --- |
| Language | PHP 8.3+ |
| Framework | Laravel 13 (`laravel/framework: ^13.0`) |
| Database | MySQL 8.x by default; SQLite supported |
| ORM | Eloquent |
| Templating | Blade |
| Authentication | Laravel session guard |
| Testing | PHPUnit 12.5 |
| Dependency manager | Composer |

### Frontend

| Layer | Choice |
| --- | --- |
| Markup | HTML5 |
| Styling | Tailwind CSS (CDN) |
| Interactivity | Alpine.js (CDN) |
| Icons | Font Awesome (CDN) |
| Typography | Inter via Google Fonts |

The default interface uses CDN-delivered Tailwind CSS, Alpine.js, Font Awesome
and Google Fonts, so no Node.js build step is required to run Jobify locally.

---

## Quick start

### Requirements

- PHP **8.3+**
- Composer 2
- MySQL **8.x** (or MariaDB 10.6+)
- A terminal and a browser
- Optional: SQLite 3 for a file-based local database or test runs

### Install

```bash
git clone https://github.com/am07369247/Jobify.git
cd Jobify

composer install
cp .env.example .env
php artisan key:generate
```

### Option A — MySQL (default)

Create the database:

```sql
CREATE DATABASE jobify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Set the connection in `.env`:

```dotenv
APP_NAME=Jobify
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobify
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

### Option B — SQLite, the fastest local path

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/Jobify/database/database.sqlite
```

```bash
touch database/database.sqlite
php artisan migrate --seed
```

### Finish setup

```bash
# Make uploaded logos and CVs publicly accessible
php artisan storage:link

# Start the development server
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

> **Demo data is for local development only.** Reset the database with
> `php artisan migrate:fresh --seed`, but understand that this permanently
> destroys existing data and uploaded files are not removed automatically.

---

## Demo accounts

Every seeded account uses the password `password`.

| Name | Role | Email | Password |
| --- | --- | --- | --- |
| John Doe | Employer (owns all seeded listings) | `john@gmail.com` | `password` |
| Jane Applicant | Job seeker / applicant | `jane@gmail.com` | `password` |

The seeder creates **6 companies** — Acme Corp, Stark Industries, Wayne
Enterprises, Skynet Systems, Wonka Industries and North IT Up — with one linked
listing each. Sign in as Jane to upload a CV and apply for a role, or sign in as
John to review applications and update their statuses.

---

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| `Unknown database 'jobify'` | Create the `jobify` database, then run `php artisan migrate --seed` |
| `Table 'jobify.listings' doesn't exist` | Run `php artisan migrate --seed` |
| Uploaded logos or CVs return `404` | Run `php artisan storage:link` and confirm `APP_URL` is correct |
| "You cannot apply to your own listing." | Sign in as Jane or register another applicant account |
| "You have already applied to this listing." | Withdraw the existing application first or use another account |
| `403 Unauthorized Action` | Sign in as the listing owner or the applicant who owns the record |
| Styles, icons or fonts look missing | Confirm access to the Tailwind, Font Awesome and Google Fonts CDNs |
| Stale configuration after editing `.env` | Run `php artisan optimize:clear` |
| Permission denied on storage | Make `storage/` and `bootstrap/cache/` writable by the web server |
| Tests cannot connect to MySQL | Run the suite against a temporary SQLite file (see [Testing](#testing)) |

---

## Testing

```bash
php artisan test
```

**Current status: 7 tests / 34 assertions passing.**

The suite covers:

- the home page response;
- company directory and profile pages;
- automatic company linking when creating a listing;
- CV application submission and application history;
- listing-owner status updates and applicant authorization;
- application withdrawal and CV file cleanup;
- the base unit smoke test.

If MySQL is not running locally, run the suite against a temporary SQLite file:

```bash
touch /tmp/jobify-test.sqlite
DB_CONNECTION=sqlite DB_DATABASE=/tmp/jobify-test.sqlite php artisan test
```

`phpunit.xml` configures the testing environment with array cache and session
drivers, synchronous queueing and array mail, so no queue worker or mail server
is needed for tests.

---

## Security

### Access control

- `auth` middleware protects listing creation, editing, deletion, management and
  every application route.
- `guest` middleware keeps signed-in users away from login and registration.
- Listing ownership is checked before update, delete, applicant review and status
  changes.
- CV downloads are limited to the applicant or the owner of the listing.
- Applicants cannot apply to their own listings, and duplicate applications are
  blocked at both the controller and database levels.

### Input and output

- Listing fields, user registration, CV uploads, cover letters and status values
  are validated before use.
- Status updates are restricted with `Rule::in()` to the five known statuses.
- CV uploads accept only `pdf`, `doc` and `docx` files up to 5 MB.
- CSRF tokens protect every state-changing form through `@csrf`.
- Blade escapes output by default and Eloquent uses parameter binding.
- Passwords are hashed with `bcrypt()` and never stored in plain text.

### Uploads and cleanup

- Uploaded logos and CVs are stored on the `public` disk and exposed through the
  `public/storage` symlink.
- Deleting a listing removes its uploaded logo (never seeded `images/` assets)
  and deletes the CV files belonging to its applications.
- Withdrawing an application removes the CV file from disk.
- `APP_DEBUG` should be `false` and the app should be served over HTTPS in
  production.

---

## Database

Jobify uses four domain tables with foreign-key integrity and Eloquent
relationships.

### Entity-relationship diagram

![Jobify database ERD](erd.png)

### Relationship summary

```text
User       ──< Listings       (listings.user_id → users.id, cascade delete)
Company    ──< Listings       (listings.company_id → companies.id, nullable, null on delete)
User       ──< Applications   (applications.user_id → users.id, cascade delete)
Listing    ──< Applications   (applications.listing_id → listings.id, cascade delete)
```

### Core tables

`users` · `companies` · `listings` · `applications`

Laravel's auth and framework scaffolding tables (`password_resets`, `failed_jobs`
and `personal_access_tokens`) are also migrated.

### Integrity rules

- `users.email` is unique.
- `companies.name` and `companies.slug` are unique; public company URLs use the
  slug.
- `listings.user_id` is required and cascades when a user is deleted.
- `listings.company_id` is nullable and becomes `null` when a company is deleted,
  keeping the listing intact with its stored company name.
- `applications` enforces a unique `(listing_id, user_id)` pair and indexes
  `status`.
- `applications.status` defaults to `pending`.
- Deleting a listing or user cascades to related applications; controllers also
  clean up uploaded CV files from storage.

---

## Application map

| Area | Method | URI | Action | Access |
| --- | --- | --- | --- | --- |
| Jobs | `GET` | `/` | `ListingController@index` | Public |
| Companies | `GET` | `/companies` | `CompanyController@index` | Public |
| Company profile | `GET` | `/companies/{company}` | `CompanyController@show` | Public |
| Listing detail | `GET` | `/listings/{listing}` | `ListingController@show` | Public |
| Post a job | `GET` | `/listings/create` | `ListingController@create` | Auth |
| Create listing | `POST` | `/listings` | `ListingController@store` | Auth |
| Edit listing | `GET` | `/listings/{listing}/edit` | `ListingController@edit` | Auth + owner |
| Update listing | `PUT` | `/listings/{listing}` | `ListingController@update` | Auth + owner |
| Delete listing | `DELETE` | `/listings/{listing}` | `ListingController@destroy` | Auth + owner |
| Manage jobs | `GET` | `/listings/manage` | `ListingController@manage` | Auth |
| Apply with CV | `POST` | `/listings/{listing}/applications` | `ApplicationController@store` | Auth |
| Review applicants | `GET` | `/listings/{listing}/applications` | `ApplicationController@manage` | Auth + owner |
| My applications | `GET` | `/applications` | `ApplicationController@index` | Auth |
| Update status | `PATCH` | `/applications/{application}/status` | `ApplicationController@updateStatus` | Auth + listing owner |
| Download CV | `GET` | `/applications/{application}/cv` | `ApplicationController@downloadCv` | Auth + applicant/owner |
| Withdraw application | `DELETE` | `/applications/{application}` | `ApplicationController@destroy` | Auth + applicant |
| Register form | `GET` | `/register` | `UserController@create` | Guest |
| Create account | `POST` | `/users` | `UserController@store` | Public |
| Login form | `GET` | `/login` | `UserController@login` | Guest |
| Authenticate | `POST` | `/users/authenticate` | `UserController@authenticate` | Public |
| Logout | `POST` | `/logout` | `UserController@logout` | Auth |

---

## Project structure

```text
Jobify/
├── app/
│   ├── Http/Controllers/
│   │   ├── ApplicationController.php  # Apply with CV, history, review, statuses, CV download
│   │   ├── CompanyController.php      # Company directory and profile pages
│   │   ├── ListingController.php      # Home, CRUD, management, uploads, company linking
│   │   └── UserController.php         # Register, login, logout
│   └── Models/
│       ├── Application.php            # Statuses, listing/user relations, CV helpers
│       ├── Company.php                # Company profile, slug routing, logo URL accessor
│       ├── Listing.php                # Search/tag scope, relations, logo fallback
│       └── User.php                   # User model, listings and applications relations
│
├── database/
│   ├── factories/                     # User and listing factories
│   ├── migrations/                    # users, companies, listings, applications, framework tables
│   └── seeders/
│       └── DatabaseSeeder.php         # Inline seed data: 2 users, 6 companies, 6 listings
│
├── public/
│   ├── images/
│   │   ├── companies/                 # Seeded company SVG logos
│   │   └── jobify.svg                 # Career-growth brand logo (transparent)
│   └── storage/                       # Symlink to storage/app/public (after storage:link)
│
├── resources/views/
│   ├── applications/                  # index (history), manage (owner review)
│   ├── companies/                     # index (directory), show (profile)
│   ├── components/                    # layout, card, listing-card, listing-tags,
│   │                                  # status-badge, flash-message
│   ├── listings/                      # index, show, create, edit, manage
│   ├── partials/                      # _hero, _search
│   ├── users/                         # login, register
│   └── vendor/pagination/             # Dark pagination templates
│
├── routes/
│   └── web.php                        # All public, auth, listing and application routes
│
├── storage/app/public/                # Uploaded logos and CVs (not committed)
├── tests/
│   ├── Feature/                       # ApplicationTest, CompanyTest, ExampleTest
│   └── Unit/                          # ExampleTest
│
├── erd.png                            # Database entity-relationship diagram
├── .env.example                       # MySQL-configured environment template
├── composer.json
└── README.md
```

---

## Production checklist

### Deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

### Environment

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=jobify
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password
```

---

## Contributing

1. Create a feature branch.
2. Keep validation and ownership checks explicit in controllers.
3. Reuse the shared Blade components for consistent UI.
4. Add or update tests for new behaviour.
5. Run `php artisan test` before opening a pull request.
6. Never commit `.env`, credentials or uploaded user files.
7. Document schema changes through migrations, not manual database edits.

This repository follows [Conventional Commits](https://www.conventionalcommits.org/):

| Prefix | Purpose | Example |
| --- | --- | --- |
| `feat:` | A new feature or UI section | `feat: add CV applications and status tracking` |
| `fix:` | A bug fix or visual polish | `fix: prevent tablet navigation overlap` |
| `chore:` | Maintenance, setup or dependencies | `chore: initialize Jobify` |
| `docs:` | Documentation only | `docs: add ERD image and finalize README` |
| `refactor:` | Code restructuring without behaviour changes | `refactor: extract listing card component` |
| `style:` | Formatting or styling-only changes | `style: format Blade templates` |
| `test:` | Adding or updating tests | `test: add application status coverage` |

---

## License

Jobify is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

<div align="center">
  <sub>Find your next great job — or post one in minutes.</sub>
</div>
