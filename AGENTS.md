# Agent Development Guide

This document provides guidelines for AI coding agents working in this Laravel codebase.

## Project Overview

- **Framework**: Laravel 13.x with PHP 8.3+
- **Frontend**: Vite + TailwindCSS 3.x + AlpineJS
- **Testing**: PHPUnit 12.x with SQLite in-memory
- **Code Style**: Laravel Pint
- **Auth**: Laravel Breeze (Blade stack)

## Commands

### Running Tests

```bash
# Run all tests
composer test

# Run a single test class
./vendor/bin/phpunit tests/Feature/WordDashboardTest.php

# Run a single test method
./vendor/bin/phpunit --filter test_guests_are_redirected_from_the_dashboard

# Run tests with verbose output
./vendor/bin/phpunit --testdox
```

### Development Server

```bash
# Full dev environment (server + queue + logs + vite)
composer dev

# Start only the PHP server
php artisan serve

# Start vite dev server
npm run dev
```

### Code Quality

```bash
# Format code with Laravel Pint
./vendor/bin/pint

# Run Pint with output
./vendor/bin/pint -v

# Clear config cache
php artisan config:clear
```

### Database

```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Reset and reseed
php artisan migrate:fresh --seed
```

### Frontend Build

```bash
# Build for production
npm run build

# Dev server
npm run dev
```

## Code Style Guidelines

### PHP Conventions

- **Use PHP 8.3+ features**: Return types, named arguments, attributes
- **PHP tags**: Always use `<?php` (no closing tag)
- **Line endings**: LF (Unix)
- **Indentation**: 4 spaces (configured in phpunit.xml and pint.json)

### Naming Conventions

| Element | Convention | Example |
|---------|------------|---------|
| Classes | PascalCase | `WordController`, `WordFactory` |
| Methods | camelCase | `index()`, `store()` |
| Variables | camelCase | `$user`, `$words` |
| Database tables | snake_case | `words`, `users` |
| Test methods | snake_case | `test_users_can_delete_their_own_words` |
| Test classes | PascalCase | `WordDashboardTest` |

### PHP 8.3+ Attributes

Use PHP 8.3 attributes for Eloquent models:

```php
#[Fillable(['text', 'user_id'])]
#[Searchable]
#[SoftDeletes]
class Word extends Model
{
    //
}
```

### Import Organization

Order imports alphabetically within groups:

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWordRequest;
use App\Http\Requests\UpdateWordRequest;
use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
```

### Type Declarations

Always use return types:

```php
public function index(): View
{
    return view('dashboard', ['words' => $words]);
}

public function store(StoreWordRequest $request): RedirectResponse
{
    $request->user()->words()->create($request->validated());
    return to_route('dashboard')->with('status', 'word-created');
}
```

### Controller Structure

Follow Laravel conventions:

```php
class WordController extends Controller
{
    public function index(): View { /* ... */ }
    public function store(StoreWordRequest $request): RedirectResponse { /* ... */ }
    public function edit(Word $word): View { /* ... */ }
    public function update(UpdateWordRequest $request, Word $word): RedirectResponse { /* ... */ }
    public function destroy(Word $word): RedirectResponse { /* ... */ }
}
```

### Request Validation

Use Form Request classes for validation:

```php
class StoreWordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:255'],
        ];
    }
}
```

### Authorization

Use Laravel policies or gates for authorization:

```php
$this->authorize('update', $word);
$this->authorize('delete', $word);
```

Define policies in `app/Policies/` and register in `AuthServiceProvider`.

### Model Structure

Use attributes and traits properly:

```php
#[Fillable(['text'])]
class Word extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

### Route Definitions

Define routes in `routes/web.php`:

```php
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [WordController::class, 'index'])->name('dashboard');
    Route::post('/words', [WordController::class, 'store'])->name('words.store');
    Route::delete('/words/{word}', [WordController::class, 'destroy'])->name('words.destroy');
});
```

### Database Configuration

- Use migrations in `database/migrations/`
- Use factories in `database/factories/` for testing
- Foreign keys should use `onDelete('cascade')`

### Test Conventions

Follow these patterns:

```php
class WordDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_view_their_words(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->for($user)->create(['text' => 'test']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee($word->text);
    }
}
```

### Error Handling

- Use `try/catch` for code that may throw exceptions
- Use Laravel's built-in validation (Form Requests) for input validation
- Return appropriate HTTP status codes
- Use `abort()` or thrown exceptions for authorization failures

### Views

- Use Blade templates in `resources/views/`
- Follow Blade naming: `dashboard.blade.php`, `words/edit.blade.php`
- Use components for reusable UI

### Environment Variables

- Copy `.env.example` to `.env`
- Never commit `.env` files
- Use `config()` helper for configuration

### Git Practices

- Create feature branches for new features
- Write descriptive commit messages
- Test before committing
- Run `composer test` before pushing

## File Locations

| Component | Location |
|-----------|-----------|
| Controllers | `app/Http/Controllers/` |
| Models | `app/Models/` |
| Requests | `app/Http/Requests/` |
| Resources | `app/Http/Resources/` |
| Views | `resources/views/` |
| Routes | `routes/web.php`, `routes/api.php` |
| Migrations | `database/migrations/` |
| Factories | `database/factories/` |
| Tests | `tests/Feature/`, `tests/Unit/` |
| Config | `config/` |

## Common Issues

- Clear cache after config changes: `php artisan config:clear`
- Run migrations after pulling: `php artisan migrate`
- Reinstall dependencies if issues: `composer install`
- Rebuild frontend: `npm run build`