<p align="center">
  <img src="public/images/jobify.svg" width="84" alt="Jobify career-growth logo" />
</p>

<h1 align="center">Jobify</h1>

<p align="center">
  <strong>Find your next great job — or post one in minutes.</strong><br />
  A dark, modern job board built with Laravel 13, MySQL, Blade, and Tailwind CSS.
</p>

<p align="center">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
  <img alt="License MIT" src="https://img.shields.io/badge/License-MIT-7c3aed?style=for-the-badge" />
</p>

---

## Features

- **Dark Jobify UI** — deep charcoal surfaces, violet accents, responsive layout, and a minimalistic career-growth logo on a transparent background.
- **Discover jobs** — hero search bar, featured **Top jobs** cards, tag cloud, and a **Find Jobs** list.
- **Search & tag filtering** — filter listings by title, description, tags, or a clicked tag pill.
- **Company profiles** — dedicated `companies` table and `/companies` directory with company pages, logos, industry, location, website, and open roles.
- **Company images & logos** — seeded company SVGs in `public/images/companies/` plus uploaded listing logos, with a clean initial fallback when no image exists.
- **CV applications** — authenticated users apply with a PDF/DOC/DOCX CV (stored on the `public` disk) and an optional cover letter; applications live in their own `applications` table.
- **Application status tracking** — statuses `pending`, `reviewed`, `interview`, `offered`, and `rejected` with colored badges; listing owners update status from a dedicated applicants page.
- **Application history** — a separate **My Applications** page shows every submitted application, its status, CV download, and a withdraw action.
- **Full job CRUD** — authenticated users can post, edit, and delete their own listings; creating a listing automatically links or creates its company profile.
- **Ownership protection** — only the listing owner can update or delete a listing, view its applicants, and change application statuses.
- **Session authentication** — register, log in, log out, and manage your listings.
- **Pagination** — six listings per page with a dark-themed pagination view.
- **Laravel 13 from day one** — the project starts on Laravel 13 (`laravel/framework: ^13.0`, PHP `^8.3`), configured for MySQL.

## How It Works

```mermaid
flowchart LR
    B[Browser] --> R[routes/web.php]
    R --> LC[ListingController]
    R --> CC[CompanyController]
    R --> AC[ApplicationController]
    R --> UC[UserController]
    LC --> M[Listing model]
    CC --> CM[Company model]
    AC --> AM[Application model]
    UC --> UM[User model]
    M --> DB[(MySQL)]
    CM --> DB
    AM --> DB
    UM --> DB
    LC --> V[Blade views & components]
    CC --> V
    AC --> V
    UC --> V
    V --> B
```

1. **Routing** — `routes/web.php` maps the home page to `ListingController@index`, company pages to `CompanyController`, CV application actions to `ApplicationController`, and auth/listing actions to `UserController` / `ListingController`.
2. **Querying** — `Listing::with('companyProfile')->latest()->filter(request(['tag', 'search']))->paginate(6)` returns the listings shown on the home page. The `filter` scope searches `title`, `description`, and `tags`.
3. **Rendering** — `resources/views/listings/index.blade.php` uses `$listings` to build:
   - the **Top jobs** cards (first three listings) with company links and logos,
   - the **Tags** cloud (unique tags extracted from the listings),
   - the **Find Jobs** list (`<x-listing-card>` rows with `<x-listing-tags>` pills).
4. **Layout** — every page is wrapped in `<x-layout>`, which provides the dark navigation (`Jobs`, `Companies`, and `Applications` for signed-in users), `Jobify.` wordmark, footer, and flash toast.
5. **Companies** — listing forms accept a company name; `ListingController::resolveCompany()` finds or creates the `companies` row and links it through `listings.company_id`. Company logos fall back from the listing logo to the company profile logo.
6. **Applications** — `ApplicationController@store` validates and stores the CV under `storage/app/public/cvs`, then creates a `pending` application. Applicants track progress at `/applications`; listing owners review candidates and update status at `/listings/{listing}/applications`.
7. **Authentication** — `UserController` handles registration, login, and logout with Laravel's session guard. Listing and application management routes use the `auth` middleware plus ownership checks in the controllers.
8. **Uploads** — logos are saved to `storage/app/public/logos` and CVs to `storage/app/public/cvs`; run `php artisan storage:link` so they are publicly accessible.

### Routes

| Method | URI | Action | Access |
| --- | --- | --- | --- |
| `GET` | `/` | `ListingController@index` | Public |
| `GET` | `/companies` | `CompanyController@index` | Public |
| `GET` | `/companies/{company}` | `CompanyController@show` | Public |
| `GET` | `/listings/create` | `ListingController@create` | Auth |
| `POST` | `/listings` | `ListingController@store` | Auth |
| `GET` | `/listings/{listing}` | `ListingController@show` | Public |
| `GET` | `/listings/{listing}/edit` | `ListingController@edit` | Auth + owner |
| `PUT` | `/listings/{listing}` | `ListingController@update` | Auth + owner |
| `DELETE` | `/listings/{listing}` | `ListingController@destroy` | Auth + owner |
| `GET` | `/listings/manage` | `ListingController@manage` | Auth |
| `POST` | `/listings/{listing}/applications` | `ApplicationController@store` | Auth |
| `GET` | `/listings/{listing}/applications` | `ApplicationController@manage` | Auth + owner |
| `GET` | `/applications` | `ApplicationController@index` | Auth |
| `PATCH` | `/applications/{application}/status` | `ApplicationController@updateStatus` | Auth + listing owner |
| `GET` | `/applications/{application}/cv` | `ApplicationController@downloadCv` | Auth + applicant/owner |
| `DELETE` | `/applications/{application}` | `ApplicationController@destroy` | Auth + applicant |
| `GET` | `/register` | `UserController@create` | Guest |
| `POST` | `/users` | `UserController@store` | Public |
| `GET` | `/login` | `UserController@login` | Guest |
| `POST` | `/users/authenticate` | `UserController@authenticate` | Public |
| `POST` | `/logout` | `UserController@logout` | Auth |

### Application Statuses

```text
pending -> reviewed -> interview -> offered
   |          |           |
   +----------+-----------+-----> rejected
```

| Status | Meaning |
| --- | --- |
| `pending` | Application submitted, awaiting review |
| `reviewed` | Employer has reviewed the CV |
| `interview` | Candidate moved to interview stage |
| `offered` | Offer extended |
| `rejected` | Application not selected |

### Project Structure

```text
app/
├── Http/Controllers/
│   ├── ApplicationController.php  # Apply with CV, history, manage, statuses, CV download
│   ├── CompanyController.php      # Company directory and profiles
│   ├── ListingController.php      # Home page, CRUD, management, uploads, company linking
│   └── UserController.php         # Register, login, logout
└── Models/
    ├── Application.php            # Application statuses, listing/user relations
    ├── Company.php                # Company profile + logo URL accessor
    ├── Listing.php                # Listing model, search/tag scope, logo fallback
    └── User.php                   # User model + listings and applications relations
database/
├── factories/                     # Demo users and listings
├── migrations/                    # users, listings, companies, applications, framework tables
├── seeders/DatabaseSeeder.php     # Seeds John + Jane, 6 companies, 6 linked listings
resources/views/
├── applications/                  # index (history), manage (owner status tracking)
├── companies/                     # index (directory), show (company profile)
├── components/                    # layout, card, listing-card, listing-tags, status-badge, flash-message
├── listings/                      # index, show, create, edit, manage
├── partials/                      # _hero, _search
└── users/                         # login, register
routes/web.php                     # Web routes
public/images/jobify.svg           # Career-growth brand logo (transparent background)
public/images/companies/*.svg      # Seeded company logos
```

## Database ERD

```mermaid
erDiagram
    USERS ||--o{ LISTINGS : creates
    COMPANIES ||--o{ LISTINGS : has
    USERS ||--o{ APPLICATIONS : submits
    LISTINGS ||--o{ APPLICATIONS : receives

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    COMPANIES {
        bigint id PK
        varchar name UK
        varchar slug UK
        varchar logo
        varchar website
        varchar location
        varchar industry
        text description
        timestamp created_at
        timestamp updated_at
    }

    LISTINGS {
        bigint id PK
        bigint user_id FK
        bigint company_id FK
        varchar title
        varchar logo
        varchar tags
        varchar company
        varchar location
        varchar email
        varchar website
        longtext description
        timestamp created_at
        timestamp updated_at
    }

    APPLICATIONS {
        bigint id PK
        bigint listing_id FK
        bigint user_id FK
        varchar cv_path
        text cover_letter
        varchar status
        timestamp created_at
        timestamp updated_at
    }
```

The Mermaid diagram above maps the four application tables (`users`, `companies`, `listings`, `applications`) and their relationships. The MySQL schema mirrors these tables and intentionally excludes Laravel's auto-generated framework tables.

## Getting Started

### Requirements

- PHP **8.3+**
- Composer
- MySQL **8.x** (or MariaDB 10.6+)

### Installation

```bash
# 1. Install PHP dependencies
composer install

# 2. Create your environment file
cp .env.example .env

# 3. Generate the application key
php artisan key:generate
```

### Configure MySQL

Create the database:

```sql
CREATE DATABASE jobify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update `.env` with your MySQL credentials:

```env
APP_NAME=Jobify
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobify
DB_USERNAME=root
DB_PASSWORD=
```

### Migrate, Seed & Serve

```bash
# Create the tables and seed demo data
php artisan migrate --seed

# Make uploaded logos and CVs publicly accessible
php artisan storage:link

# Start the development server
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

The seeder creates two demo accounts and six companies with linked listings:

| Name | Role | Email | Password |
| --- | --- | --- | --- |
| John Doe | Employer (listing owner) | `john@gmail.com` | `password` |
| Jane Applicant | Applicant | `jane@gmail.com` | `password` |

Sign in as Jane to upload a CV and apply for a role, or sign in as John to review applications and update their statuses.

### Running Tests

```bash
php artisan test
```
