# CRM System - Developer Guide

## Table of Contents
1. [Overview](#overview)
2. [Technology Stack](#technology-stack)
3. [Project Structure](#project-structure)
4. [Installation & Setup](#installation--setup)
5. [Database Schema](#database-schema)
6. [Architecture](#architecture)
7. [Routes](#routes)
8. [Controllers](#controllers)
9. [Models](#models)
10. [Views](#views)
11. [Migrations](#migrations)
12. [Seeders](#seeders)
13. [AJAX Implementation](#ajax-implementation)
14. [Merge Logic](#merge-logic)
15. [File Storage](#file-storage)
16. [Testing](#testing)

---

## Overview

This is a Laravel-based CRM (Customer Relationship Management) system that implements:
- Full CRUD operations for contacts
- Dynamic custom fields management
- Contact merging functionality
- AJAX-powered user interface
- Advanced search and filtering

The system is built using **Laravel 12** (PHP 8.2+) with a clean MVC architecture.

---

## Technology Stack

### Backend
- **Framework**: Laravel 12.0
- **PHP Version**: 8.2 or higher
- **Database**: MySQL/MariaDB (default), SQLite (for development)
- **Server**: Apache/Nginx or Laravel's built-in server

### Frontend
- **CSS Framework**: Bootstrap 5.3.0
- **Icons**: Bootstrap Icons 1.11.0
- **JavaScript**: jQuery 3.7.0
- **AJAX**: Native jQuery AJAX

### Development Tools
- **Composer**: PHP dependency manager
- **NPM**: Node package manager (for Vite/asset compilation)
- **Vite**: Build tool (optional, for asset compilation)

### Dependencies

#### PHP Dependencies (composer.json)
```json
{
  "require": {
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/tinker": "^2.10.1"
  },
  "require-dev": {
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.2",
    "laravel/pint": "^1.24",
    "laravel/sail": "^1.41",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",
    "phpunit/phpunit": "^11.5.3"
  }
}
```

#### JavaScript Dependencies (package.json)
```json
{
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",
    "axios": "^1.11.0",
    "concurrently": "^9.0.1",
    "laravel-vite-plugin": "^2.0.0",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7"
  }
}
```

---

## Project Structure

```
crm-project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── ContactController.php
│   │       └── CustomFieldController.php
│   └── Models/
│       ├── Contact.php
│       ├── CustomField.php
│       ├── ContactCustomField.php
│       └── MergedContact.php
├── database/
│   ├── migrations/
│   │   ├── 2025_11_22_054549_create_contacts_table.php
│   │   ├── 2025_11_22_054604_create_custom_fields_table.php
│   │   ├── 2025_11_22_054614_create_contact_custom_fields_table.php
│   │   └── 2025_11_22_054622_create_merged_contacts_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ContactSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── contacts/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── show.blade.php
│       │   └── partials/
│       │       ├── contact-list.blade.php
│       │       └── merge-confirmation.blade.php
│       └── custom-fields/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
├── public/
│   └── index.php
├── storage/
│   └── app/
│       └── public/
│           ├── profile_images/
│           └── additional_files/
├── config/
│   └── database.php
├── composer.json
├── package.json
└── .env
```

---

## Installation & Setup

### Prerequisites

1. **PHP 8.2+** with extensions:
   - BCMath
   - Ctype
   - cURL
   - DOM
   - Fileinfo
   - JSON
   - Mbstring
   - OpenSSL
   - PCRE
   - PDO
   - Tokenizer
   - XML

2. **Composer** (PHP package manager)
3. **Node.js & NPM** (for asset compilation, optional)
4. **Database**: MySQL/MariaDB or SQLite

### Step-by-Step Installation

1. **Clone/Navigate to Project Directory**
   ```bash
   cd crm-project
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies** (Optional)
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   # Copy environment file
   cp .env.example .env
   
   # Generate application key
   php artisan key:generate
   ```

5. **Configure Database**
   
   Edit `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crm_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```
   
   Or for SQLite (development):
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database.sqlite
   ```
   
   Create SQLite database file:
   ```bash
   touch database/database.sqlite
   ```

6. **Run Migrations**
   ```bash
   php artisan migrate
   ```
   
   This creates the following tables:
   - `contacts`
   - `custom_fields`
   - `contact_custom_fields`
   - `merged_contacts`

7. **Seed Database** (Optional - for dummy data)
   ```bash
   php artisan db:seed
   ```
   
   Or seed only contacts:
   ```bash
   php artisan db:seed --class=ContactSeeder
   ```

8. **Create Storage Link** (for file uploads)
   ```bash
   php artisan storage:link
   ```
   
   This creates a symbolic link from `public/storage` to `storage/app/public`.

9. **Set Permissions** (Linux/Mac)
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

10. **Start Development Server**
    ```bash
    php artisan serve
    ```
    
    Access the application at: `http://localhost:8000`

### Quick Setup Script

For Laragon/XAMPP/WAMP users on Windows:
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

---

## Database Schema

### Tables Overview

1. **contacts**: Main contact information
2. **custom_fields**: Custom field definitions
3. **contact_custom_fields**: Values for custom fields per contact
4. **merged_contacts**: Merge history and tracking

### Table Structures

#### contacts
```sql
- id (bigint, primary key)
- name (string, required)
- email (string, required, unique)
- phone (string, nullable)
- gender (enum: male/female/other, nullable)
- profile_image (string, nullable)
- additional_file (string, nullable)
- is_merged (boolean, default: false)
- merged_into_id (bigint, nullable, foreign key to contacts.id)
- created_at (timestamp)
- updated_at (timestamp)
```

#### custom_fields
```sql
- id (bigint, primary key)
- field_name (string, required, unique)
- field_type (string: text/email/number/date/textarea)
- field_label (text, required)
- is_required (boolean, default: false)
- created_at (timestamp)
- updated_at (timestamp)
```

#### contact_custom_fields
```sql
- id (bigint, primary key)
- contact_id (bigint, foreign key to contacts.id)
- custom_field_id (bigint, foreign key to custom_fields.id)
- field_value (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
- Unique constraint: (contact_id, custom_field_id)
```

#### merged_contacts
```sql
- id (bigint, primary key)
- master_contact_id (bigint, foreign key to contacts.id)
- secondary_contact_id (bigint, foreign key to contacts.id)
- merged_data (json, nullable) - Stores what was merged
- conflicts_resolved (json, nullable) - Stores conflict resolution
- created_at (timestamp)
- updated_at (timestamp)
```

---

## Architecture

### MVC Pattern

The application follows Laravel's MVC (Model-View-Controller) architecture:

- **Models**: Located in `app/Models/`
  - Handle database interactions
  - Define relationships
  - Business logic

- **Controllers**: Located in `app/Http/Controllers/`
  - Handle HTTP requests
  - Process form data
  - Return responses (views or JSON)

- **Views**: Located in `resources/views/`
  - Blade templates
  - User interface
  - JavaScript for AJAX

### Request Flow

1. User makes request → `routes/web.php`
2. Route matches → Controller method
3. Controller processes → Model interaction
4. Model queries → Database
5. Controller returns → View or JSON response
6. View renders → HTML to browser

---

## Routes

### Route File: `routes/web.php`

#### Contact Routes
```php
// Resource routes (CRUD)
Route::resource('contacts', ContactController::class);
// Generates:
// GET    /contacts              → index()
// GET    /contacts/create        → create()
// POST   /contacts              → store()
// GET    /contacts/{id}         → show()
// GET    /contacts/{id}/edit    → edit()
// PUT    /contacts/{id}         → update()
// DELETE /contacts/{id}         → destroy()

// Merge routes
Route::get('/contacts-merge/get-contacts', [ContactController::class, 'getContactsForMerge'])
     ->name('contacts.get-for-merge');
Route::post('/contacts-merge/confirmation', [ContactController::class, 'showMergeConfirmation'])
     ->name('contacts.merge.confirmation');
Route::post('/contacts-merge/execute', [ContactController::class, 'merge'])
     ->name('contacts.merge.execute');
```

#### Custom Field Routes
```php
Route::resource('custom-fields', CustomFieldController::class);
// Generates same CRUD routes as contacts
```

### Route Naming

All routes follow Laravel conventions:
- Resource routes: `contacts.index`, `contacts.create`, `contacts.store`, etc.
- Custom routes: `contacts.get-for-merge`, `contacts.merge.confirmation`, etc.

---

## Controllers

### ContactController

**Location**: `app/Http/Controllers/ContactController.php`

#### Methods

1. **index(Request $request)**
   - Lists all non-merged contacts
   - Handles filtering (name, email, gender)
   - Returns view or JSON (AJAX)

2. **create()**
   - Shows contact creation form
   - Loads custom fields

3. **store(Request $request)**
   - Validates input
   - Handles file uploads
   - Creates contact and custom field values
   - Returns JSON (AJAX) or redirect

4. **show(string $id)**
   - Displays contact details
   - Shows custom fields and merge history

5. **edit(string $id)**
   - Shows edit form
   - Pre-fills existing data

6. **update(Request $request, string $id)**
   - Validates input
   - Updates contact and custom fields
   - Handles file replacements
   - Returns JSON (AJAX) or redirect

7. **destroy(string $id, Request $request)**
   - Deletes contact
   - Removes associated files
   - Returns JSON (AJAX) or redirect

8. **getContactsForMerge(Request $request)**
   - Returns list of contacts for merge selection
   - Excludes already merged contacts

9. **showMergeConfirmation(Request $request)**
   - Loads master and secondary contacts
   - Returns merge preview HTML

10. **merge(Request $request)**
    - Executes merge logic
    - Merges custom fields
    - Marks secondary as merged
    - Creates merge record

### CustomFieldController

**Location**: `app/Http/Controllers/CustomFieldController.php`

#### Methods

1. **index()** - Lists all custom fields
2. **create()** - Shows creation form
3. **store(Request $request)** - Creates custom field
4. **show(string $id)** - Shows custom field details
5. **edit(string $id)** - Shows edit form
6. **update(Request $request, string $id)** - Updates custom field
7. **destroy(string $id, Request $request)** - Deletes custom field

---

## Models

### Contact Model

**Location**: `app/Models/Contact.php`

#### Fillable Fields
```php
protected $fillable = [
    'name', 'email', 'phone', 'gender',
    'profile_image', 'additional_file',
    'is_merged', 'merged_into_id'
];
```

#### Relationships
```php
// One-to-Many: Contact has many custom field values
public function customFields(): HasMany

// Belongs To: Contact merged into another contact
public function mergedInto(): BelongsTo

// Has Many: Contacts merged into this one
public function mergedFrom(): HasMany

// Has Many: Merge records where this is master
public function mergedContactsAsMaster(): HasMany

// Has Many: Merge records where this is secondary
public function mergedContactsAsSecondary(): HasMany
```

### CustomField Model

**Location**: `app/Models/CustomField.php`

#### Relationships
```php
// One-to-Many: Custom field has many contact values
public function contactCustomFields(): HasMany
```

### ContactCustomField Model

**Location**: `app/Models/ContactCustomField.php`

#### Relationships
```php
// Belongs To: Contact
public function contact(): BelongsTo

// Belongs To: Custom Field
public function customField(): BelongsTo
```

### MergedContact Model

**Location**: `app/Models/MergedContact.php`

#### Casts
```php
protected $casts = [
    'merged_data' => 'array',
    'conflicts_resolved' => 'array'
];
```

#### Relationships
```php
// Belongs To: Master contact
public function masterContact(): BelongsTo

// Belongs To: Secondary contact
public function secondaryContact(): BelongsTo
```

---

## Views

### Layout

**Location**: `resources/views/layouts/app.blade.php`

- Main layout template
- Includes Bootstrap CSS/JS
- jQuery and AJAX setup
- Navigation bar
- Alert container for AJAX messages

### Contact Views

1. **index.blade.php**: Contact list with filters
2. **create.blade.php**: Contact creation form
3. **edit.blade.php**: Contact edit form
4. **show.blade.php**: Contact details view
5. **partials/contact-list.blade.php**: Contact table (AJAX partial)
6. **partials/merge-confirmation.blade.php**: Merge preview

### Custom Field Views

1. **index.blade.php**: Custom field list
2. **create.blade.php**: Custom field creation form
3. **edit.blade.php**: Custom field edit form
4. **show.blade.php**: Custom field details

---

## Migrations

### Migration Files

**Location**: `database/migrations/`

1. **2025_11_22_054549_create_contacts_table.php**
   - Creates `contacts` table
   - Foreign key: `merged_into_id` → `contacts.id`

2. **2025_11_22_054604_create_custom_fields_table.php**
   - Creates `custom_fields` table
   - Unique constraint on `field_name`

3. **2025_11_22_054614_create_contact_custom_fields_table.php**
   - Creates `contact_custom_fields` table
   - Foreign keys: `contact_id`, `custom_field_id`
   - Unique constraint: `(contact_id, custom_field_id)`

4. **2025_11_22_054622_create_merged_contacts_table.php**
   - Creates `merged_contacts` table
   - Foreign keys: `master_contact_id`, `secondary_contact_id`
   - JSON columns: `merged_data`, `conflicts_resolved`

### Running Migrations

```bash
# Run all migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Refresh (rollback + migrate)
php artisan migrate:refresh

# Fresh (drop all + migrate)
php artisan migrate:fresh
```

---

## Seeders

### DatabaseSeeder

**Location**: `database/seeders/DatabaseSeeder.php`

- Main seeder class
- Calls `ContactSeeder`

### ContactSeeder

**Location**: `database/seeders/ContactSeeder.php`

- Creates 5 custom fields:
  - Birthday (date)
  - Company Name (text)
  - Address (textarea)
  - Website (text)
  - Notes (textarea)

- Creates 10 sample contacts with:
  - Standard fields (name, email, phone, gender)
  - Custom field values
  - Various combinations of data

### Running Seeders

```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=ContactSeeder

# Fresh migration + seed
php artisan migrate:fresh --seed
```

---

## AJAX Implementation

### CSRF Token Setup

In `resources/views/layouts/app.blade.php`:
```javascript
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
```

### AJAX Operations

#### 1. Create Contact (AJAX)
- Form submission via AJAX
- File upload using `FormData`
- Success: Show message, redirect
- Error: Display validation errors

#### 2. Update Contact (AJAX)
- Similar to create
- Handles file replacement

#### 3. Delete Contact (AJAX)
- Confirmation dialog
- AJAX DELETE request
- Refresh list on success

#### 4. Filter Contacts (AJAX)
- Real-time filtering
- Updates list without page reload
- Supports name, email, gender filters

#### 5. Merge Contacts (AJAX)
- Load contacts for selection
- Show merge preview
- Execute merge
- Refresh list

### AJAX Response Format

**Success:**
```json
{
    "success": true,
    "message": "Operation successful",
    "data": {...}
}
```

**Error:**
```json
{
    "success": false,
    "message": "Error message",
    "errors": {...}
}
```

---

## Merge Logic

### Merge Process

**Location**: `app/Http/Controllers/ContactController.php` → `merge()`

#### Steps:

1. **Validation**
   - Master and secondary IDs must be different
   - Both contacts must exist
   - Neither can be already merged

2. **Email/Phone Merging**
   - If secondary email differs → Store in `merged_data['additional_emails']`
   - If secondary phone differs → Store in `merged_data['additional_phones']`

3. **Custom Fields Merging**
   - Loop through secondary contact's custom fields
   - If master doesn't have the field → Add it
   - If both have the field with different values → Keep master's value, track conflict

4. **Mark Secondary as Merged**
   ```php
   $secondary->update([
       'is_merged' => true,
       'merged_into_id' => $master->id
   ]);
   ```

5. **Create Merge Record**
   ```php
   MergedContact::create([
       'master_contact_id' => $master->id,
       'secondary_contact_id' => $secondary->id,
       'merged_data' => $mergedData,
       'conflicts_resolved' => $conflictsResolved
   ]);
   ```

### Data Preservation

- **No data loss**: Secondary contact is marked, not deleted
- **Merge tracking**: All merge operations are recorded
- **Conflict resolution**: Conflicts are tracked in JSON format
- **Extensibility**: JSON structure allows future enhancements

---

## File Storage

### Storage Configuration

**Location**: `config/filesystems.php`

Files are stored in: `storage/app/public/`

### Directories

- `profile_images/`: Contact profile images
- `additional_files/`: Additional documents

### Storage Link

```bash
php artisan storage:link
```

Creates symbolic link: `public/storage` → `storage/app/public`

### File Upload Handling

**In Controller:**
```php
if ($request->hasFile('profile_image')) {
    $data['profile_image'] = $request->file('profile_image')
        ->store('profile_images', 'public');
}
```

**In View:**
```php
<img src="{{ Storage::url($contact->profile_image) }}">
```

### File Deletion

```php
if ($contact->profile_image) {
    Storage::disk('public')->delete($contact->profile_image);
}
```

---

## Testing

### Manual Testing Checklist

1. **Contact CRUD**
   - [ ] Create contact with all fields
   - [ ] Create contact with custom fields
   - [ ] Edit contact
   - [ ] Delete contact
   - [ ] View contact details

2. **Custom Fields**
   - [ ] Create custom field
   - [ ] Edit custom field
   - [ ] Delete custom field
   - [ ] Use custom fields in contacts

3. **Merge**
   - [ ] Merge two contacts
   - [ ] Verify data preservation
   - [ ] Check merge history
   - [ ] Verify custom field merging

4. **Search/Filter**
   - [ ] Filter by name
   - [ ] Filter by email
   - [ ] Filter by gender
   - [ ] Combine filters

5. **AJAX**
   - [ ] All operations work without page reload
   - [ ] Success/error messages appear
   - [ ] Validation errors display correctly

### Unit Testing (Optional)

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter ContactTest
```

---

## Additional Notes

### Environment Variables

Key variables in `.env`:
```env
APP_NAME="CRM System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_database
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=local
```

### Security Considerations

1. **CSRF Protection**: All forms include CSRF tokens
2. **File Validation**: File types and sizes are validated
3. **SQL Injection**: Laravel's Eloquent ORM prevents SQL injection
4. **XSS Protection**: Blade templates escape output by default

### Performance Optimization

1. **Eager Loading**: Relationships loaded with `with()`
2. **Indexes**: Database indexes on foreign keys and unique fields
3. **AJAX**: Reduces page reloads
4. **File Storage**: Files stored outside public directory

### Future Enhancements

Possible improvements:
- Pagination for large contact lists
- Export contacts to CSV/Excel
- Import contacts from CSV
- Advanced search with custom fields
- Contact groups/categories
- Activity logging
- API endpoints
- Authentication/Authorization

---

## Conclusion

This developer guide provides comprehensive documentation for the CRM system. The codebase follows Laravel best practices and is structured for maintainability and extensibility.

For user-facing documentation, refer to the **User Guide**.

---

## Support

For issues or questions:
1. Check Laravel documentation: https://laravel.com/docs
2. Review code comments
3. Check error logs: `storage/logs/laravel.log`

