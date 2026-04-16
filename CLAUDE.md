# PITAHC Integrated Management System - Claude Context

## Project Overview

This is a **Laravel 9.x government administrative management system** for customer satisfaction surveys, document tracking, ICT requests, and laboratory operations.

**Key Technologies:**
- Backend: Laravel 9.x, MySQL
- Frontend: Livewire 2.x, AdminLTE 3, Bootstrap 4/5
- Build: Laravel Mix, SASS/SCSS

**Primary Color:** `#348547` (Government green)

---

## Quick Start Patterns

### When Creating New Features

1. **Livewire Components** (preferred for interactive features):
   ```bash
   php artisan make:livewire Pages/Feature/ManageFeature
   ```
   - Class: `app/Http/Livewire/Pages/Feature/ManageFeature.php`
   - View: `resources/views/livewire/pages/feature/manage-feature.blade.php`

2. **Traditional Controllers** (for API/reporting):
   ```bash
   php artisan make:controller FeatureController
   ```

3. **Models with Audit Trails**:
   ```php
   use OwenIt\Auditing\Contracts\Auditable;
   
   class Feature extends Model implements Auditable
   {
       use HasFactory, SoftDeletes;
   }
   ```

---

## Coding Conventions

### Models
- **Always implement `Auditable`** for audit trails
- Use `$fillable = [...]` (preferred over `$guarded`)
- Add `SoftDeletes` trait for data preservation
- Include `scopeSearch()` for filtering
- Relationships: Use snake_case method names

Example:
```php
public function division()
{
    return $this->belongsTo(Division::class, 'division_id')
                ->orderBy('id', 'asc');
}
```

### Livewire Components
- Use `WithPagination` trait with `bootstrap` theme
- Public properties for form data
- Use `$listeners` array for events
- Implement `mount()` for initialization
- Load relationships in `render()` method

Example:
```php
class ListDocuments extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    protected $listeners = ['documentUpdated' => 'mount'];
    
    public function render()
    {
        return view('livewire.pages.document-tracking.list-documents', [
            'documents' => Document::with('division')->paginate(10),
        ]);
    }
}
```

### Controllers
- Keep simple (3-5 methods typical)
- Apply middleware in constructor
- Return JSON for API endpoints

### Migrations
- Use descriptive names: `create_documents_table`
- Include `id()`, `timestamps()`, `softDeletes()`
- Add proper foreign key constraints

### Seeders
- Load data from JSON files in `database/data/`
- Call `truncate()` before seeding
- Preserve IDs from source data

---

## File Organization

### Key Directories
```
app/Http/Livewire/Pages/
├── Admin/           # User management
├── Css/             # Customer satisfaction surveys
├── DocumentTracking/ # Document workflows
├── IctRequest/      # ICT service requests
├── Laboratory/      # Lab operations
└── Issuance/        # Document issuance

resources/views/
├── layouts/         # Main layouts (b_app.blade.php, etc.)
├── livewire/        # Livewire component views
└── auth/            # Authentication pages
```

### Naming Conventions
- **Classes**: PascalCase (`DocumentController.php`, `ListDocuments.php`)
- **Views**: kebab-case (`list-documents.blade.php`)
- **Routes**: Group by feature with prefix
- **Models**: Singular PascalCase (`Document.php`, `IctRequest.php`)

---

## UI Theming Patterns

### Layout System
- **Admin pages**: Use `@extends('layouts.b_app')`
- **Livewire pages**: Use `@extends('livewire.app')`
- **Auth pages**: Custom layout in `resources/views/auth/`

### Theme Colors
```css
--primary-color: #348547;    /* Government green */
--secondary-color: #537b60;  /* Dark green */
--light-bg: #f0f7f2;         /* Light green */
--border-radius: 50px;       /* Highly rounded */
```

### Styling Guidelines

**Admin Pages (Document Tracking, ICT, Admin):**
- Use AdminLTE 3 components
- DataTables for data display
- Chart.js for analytics
- Color-coded status badges
- Toastr notifications

**Public Forms (CSS Survey, Public Tracking):**
- Custom CSS with green theme
- Multi-step wizards with progress indicators
- Rounded form controls (50px border-radius)
- Success-themed buttons

**Component Patterns:**
```css
/* Forms */
.form-control {
    border-radius: 50px;
    border-color: #348547;
}

/* Buttons */
.btn-success {
    background-color: #348547;
    border-radius: 50px;
}

/* Cards */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
```

### JavaScript Libraries
- **Livewire**: Real-time updates
- **Chart.js**: Data visualization
- **Toastr**: Toast notifications
- **DataTables**: Advanced tables
- **Select2**: Enhanced dropdowns
- **jsPDF**: PDF generation

---

## Important Files & Patterns

### Models to Study
- `app/Models/User.php` - User relationships and mutators
- `app/Models/Document.php` - Document lifecycle and status
- `app/Models/DocumentLog.php` - Audit trail pattern
- `app/Models/CssResponse.php` - Survey data structure

### Livewire Patterns to Follow
- `app/Http/Livewire/Pages/Css/CssForm.php` - Multi-step form
- `app/Http/Livewire/Pages/DocumentTracking/ListDocuments.php` - DataTables integration
- `app/Http/Livewire/Pages/IctRequest/ListIctRequests.php` - Search and filtering

### Layout Files
- `resources/views/layouts/b_app.blade.php` - Main AdminLTE layout
- `resources/views/livewire/app.blade.php` - Livewire layout
- `resources/views/layouts/b_menu.blade.php` - Dynamic menu

### CSS Files
- `public/css/login.css` - Authentication styling
- `public/css/css-form.css` - Form styling
- `public/css/landing.css` - Landing page styling

---

## Common Tasks

### Adding a New Module
1. Create migration: `php artisan make:migration create_feature_table`
2. Create model: `php artisan make:model Feature`
3. Create Livewire component: `php artisan make:livewire Pages/Feature/ManageFeature`
4. Create views in `resources/views/livewire/pages/feature/`
5. Add routes in `routes/web.php` with prefix
6. Add menu item in `resources/views/layouts/b_menu.blade.php`

### Styling New Components
- **Admin dashboards**: Use AdminLTE cards and DataTables
- **Forms**: Use rounded inputs (50px border-radius) with green theme
- **Tables**: Use DataTables with Bootstrap styling
- **Charts**: Use Chart.js with green color scheme

### Adding Status Badges
```php
// In blade view
<span class="badge badge-{{ $document->status }}">
    {{ $document->status }}
</span>

// CSS (add to custom stylesheet)
.badge-pending { background-color: #ffc107; }
.badge-ongoing { background-color: #17a2b8; }
.badge-completed { background-color: #28a745; }
.badge-cancelled { background-color: #dc3545; }
```

---

## Security & Best Practices

- **Always implement audit trails** for new models using `Auditable` interface
- **Use soft deletes** for data preservation
- **Apply middleware** for auth/verification in controllers
- **Validate input** using Livewire rules or Form Requests
- **Eager load relationships** to prevent N+1 queries
- **Use Toastr notifications** for user feedback
- **Add confirmation modals** for destructive actions

---

## Database Patterns

### Relationships
```php
// BelongsTo
public function division()
{
    return $this->belongsTo(Division::class);
}

// HasMany
public function documents()
{
    return $this->hasMany(Document::class);
}

// BelongsToMany
public function users()
{
    return $this->belongsToMany(User::class);
}
```

### Scopes
```php
// Scope for search/filtering
public function scopeSearch($query, $term)
{
    return $query->where('name', 'like', "%{$term}%");
}
```

---

## Common Pitfalls to Avoid

- **Don't forget** to add ` Auditable` interface to new models
- **Don't use** `$guarded = []` - use `$fillable` instead
- **Don't skip** eager loading relationships in views
- **Don't hardcode** the green color - use CSS variables
- **Don't forget** to add soft deletes for important data
- **Don't use** complex SQL in controllers - use scopes
- **Don't skip** validation on Livewire components

---

## Testing & Development

### Commands
```bash
# Run migrations
php artisan migrate

# Fresh start with seeding
php artisan migrate:fresh --seed

# Clear cache
php artisan optimize:clear

# Run tests
php artisan test

# Create new seeder
php artisan make:seeder FeatureTableSeeder
```

### Debugging
- Use `dd()` for debugging (Laravel dump and die)
- Check Livewire requests in browser network tab
- Enable query logging: `DB::enableQueryLog()`
- Use Laravel Telescope if installed

---

## Summary

**When working on this project:**
- Use **Livewire** for interactive features
- Apply **green theme** (#348547) consistently
- Implement **audit trails** for all new models
- Use **DataTables** for data display
- Add **Toastr notifications** for user feedback
- Follow **PascalCase** for classes, **kebab-case** for views
- Keep controllers simple, put logic in Livewire components
- Always use **soft deletes** for important data

**This is a government system** - maintain professional appearance, comprehensive audit trails, and data security at all times.
