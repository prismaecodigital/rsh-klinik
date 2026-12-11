# CMS Playbook: Laravel + Inertia/React admin panel with Users and Permissions

A step-by-step blueprint to replicate a proven company-profile CMS into a new website that has no CMS, then extend it with direct many-to-many user and permission management.

It was reverse-engineered from a working reference project. File paths written as `reference: path/to/file` point to that project so you can copy a file as-is. Everything brand-specific is replaced with `{{TOKENS}}` (see Appendix B).

## 0. How to use this playbook

- Work top to bottom. Every step ends with a **Done when** check.
- **Visual reference:** the admin interface follows **TailAdmin** (free React edition): fixed collapsible sidebar, sticky header, bordered `rounded-2xl` cards, soft badges, one blue-indigo accent, optional dark mode. Section 5.0 gives the exact tokens and components, ported to this playbook's Tailwind 3 stack. Read 5.0 before building any page.
- Target stack: **PHP 8.3+, Laravel 13, Inertia 2 (React 18), Tailwind 3, Vite 7**. If the new site is on an older Laravel, upgrade it first.
- The public website can be anything (Blade, a static theme, another framework). The CMS only needs Laravel, a database and the `/cms` prefix.
- Scope: Dashboard, Articles (with cover image), Categories and Tags, FAQs, a public-form Submissions inbox, and the new Users and Permissions module. Languages are fixed to English (`en`) and Indonesian (`id`), as in the reference project.
- Appendix A lists defects found in the reference project. **Do not copy them.** The code in this playbook already avoids each one.
- Commit after each numbered section so a regression can be bisected.

## 1. Architecture overview

### 1.1 Rendering split

| Surface | Rendering | Notes |
|---|---|---|
| Public website | Server-rendered (Blade in the reference) | Complete HTML for crawlers; no Node process in production |
| Admin CMS | Inertia + React, client-rendered, behind `auth` | Lives at `/cms`, no locale prefix |

There is no SSR sidecar. Set `INERTIA_SSR=false` and commit `public/build` if production has no Node toolchain.

### 1.2 Request flow

```
Browser
  -> Inertia visit (XHR) / full page load
  -> web middleware group (session, CSRF, HandleInertiaRequests)
  -> auth            (must be logged in)
  -> active          (account must be active)           [section 3]
  -> can:<slug>      (controller or route permission)   [section 3 and 4]
  -> Controller      (thin: authorize, delegate, respond)
  -> FormRequest     (validation + authorize())
  -> Service         (business logic, transactions, media)
  -> API Resource    (shape the payload)
  -> Inertia::render('Module/Page', props)
  -> React page      (layout + reusable components)
```

### 1.3 Routing standard (source of truth, preserve it)

All CMS routes live in one group in `routes/web.php`. Keep the prefix, the name prefix and the middleware order exactly:

```php
// ADMIN ROUTES (NO LOCALE)
Route::middleware(['auth', 'active'])
    ->prefix('cms')
    ->name('cms.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['destroy']);
        Route::delete('/delete-category/{category}', [CategoryController::class, 'categoryDestroy'])->name('del-category.destroy');
        Route::delete('/delete-tag/{tag}', [CategoryController::class, 'tagDestroy'])->name('del-tag.destroy');

        Route::post('articles/{article}/update', [ArticleController::class, 'update'])->name('articles.update-post');
        Route::resource('articles', ArticleController::class);

        Route::resource('faqs', FaqController::class);

        Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');

        // Users and permissions (section 4.4)
        Route::middleware('superadmin')->group(function () {
            Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::put('users/{user}/permissions', [UserController::class, 'syncPermissions'])->name('users.permissions.sync');
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
```

The reference group uses only `['auth']`. The added `active` alias is the only change to the standard.

| Convention | Rule |
|---|---|
| URL prefix | `/cms`, never localized |
| Route names | `cms.<module>.<action>` (`cms.articles.index`) |
| Resources | `Route::resource` with default parameter names |
| Multipart update | A separate `POST articles/{article}/update` (name `articles.update-post`), declared **before** the resource, because browsers cannot send files with `PATCH`/`PUT` |
| Non-resource deletes | `DELETE /delete-<thing>/{thing}` named `cms.del-<thing>.destroy`, used when one controller owns two entities (category and tag) |
| After login | `RouteServiceProvider::HOME = '/cms'` |
| Auth routes | `login`, `logout` only (see Appendix A) |

**Done when:** `php artisan route:list --path=cms` lists every route above with the `cms.` prefix.

### 1.4 Module map

| Module | Permission module key | Tables | Controller |
|---|---|---|---|
| Dashboard | `dashboard` | none | `DashboardController` |
| Articles | `articles` | `articles`, `article_tag`, `article_faqs`, `media` | `ArticleController` |
| Categories and Tags | `categories` | `categories`, `tags` | `CategoryController` |
| FAQs | `faqs` | `faqs` | `FaqController` |
| Submissions (inbox) | `submissions` | `submissions` | `SubmissionController` |
| Users and Permissions | superadmin only | `users`, `permissions`, `permission_user` | `UserController` |

### 1.5 File inventory

**Copy as-is** (no brand content; reference paths):

- `resources/js/Components/**` (forms, buttons, table, pagination, modal, notification, breadcrumb, loader)
- `resources/js/Hook/*`, `resources/js/Context/LoadingContext.jsx`, `resources/js/Utils/SubmitInertiaForm.js`, `resources/js/Utils/ConvertOptions.js`
- Do **not** copy `resources/css/base/*`, `component/*` or `layout/*`: the TailAdmin-style look replaces them with one `cms.css` (section 5.0.4)
- `app/Traits/HasAdvancedFilter.php` (replace the MySQL-only query, step 4.6)

**Copy and adapt** (contain brand or project content):

- **Replace with the TailAdmin-style versions in 5.0.5:** `Components/Sidebar/Sidebar.jsx`, `Components/Sidebar/Nav/NavLink.jsx`, `Components/Header/Header.jsx`, `Layouts/DashboardLayout.jsx`; delete `HeaderProfile.jsx`, `DropdownProfile.jsx`, `ButtonToggleSidebar.jsx`. Add `Context/SidebarContext.jsx`, `Components/Header/ThemeToggle.jsx`, `Components/Header/UserDropdown.jsx`
- `Components/Sidebar/Nav/NavMenu.jsx` (becomes data-driven and grouped, step 5.3)
- Restyle (class strings only, step 5.0.7): `TextInput`, `TextArea`, `Checkbox`, `FieldGroup`, `SelectOption`, `MyTable`, `Pagination`, `HorizontalNav`, `Breadcrumb`, `Modal`, and all button components
- New primitives (5.0.6): `Button`, `Badge`, `Switch`, `MetricCard`
- `Layouts/GuestLayout.jsx`, `Pages/Auth/Login.jsx` (restyle with the same card and input tokens)
- `Utils/BreadcrumbContent.js`, `Utils/StaticSelectOption.js` (FAQ categories come from config)
- `tailwind.config.js` and `resources/js/Utils/themeTokens.js` (TailAdmin tokens, step 5.0.3), `resources/css/cms.css` (replaces `app.css`, step 5.0.4)
- `app/Http/Middleware/HandleInertiaRequests.php`, `app/Http/Requests/Auth/LoginRequest.php`
- Seeders (content is project-specific; write your own)

### 1.6 Dependencies

**Composer**

```bash
composer require inertiajs/inertia-laravel:^2.0 \
  spatie/laravel-medialibrary:^11.23 \
  spatie/laravel-translatable:6.14.1 \
  tightenco/ziggy:^2.7
# optional, only if you expose token APIs:
composer require laravel/sanctum:^4.0
```

Use `spatie/laravel-translatable` `^6.15` if the PHP floor is 8.4 (6.14.2+ needs PHP 8.4). The reference project also ships `barryvdh/laravel-dompdf`, `artesaos/seotools`, and `guzzlehttp/guzzle` for public-site features; they are not part of the CMS.

**npm**

```bash
npm install --save-dev vite@^7 laravel-vite-plugin@^2.1 @vitejs/plugin-react@^4.2 \
  tailwindcss@^3.2 @tailwindcss/forms postcss autoprefixer axios
npm install react@^18.2 react-dom@^18.2 @inertiajs/react@2.3.29 --save-exact \
  clsx date-fns flatpickr react-flatpickr lucide-react react-quill react-select \
  react-toastify@^10 sweetalert2 sweetalert2-react-content @headlessui/react@^1
```

Keep `@inertiajs/react` on 2.x (3.x needs React 19). Pin exact versions of anything published in the last seven days.

**Configuration files**

| File | What it must contain |
|---|---|
| `vite.config.js` | `laravel({ input: ['resources/css/cms.css', 'resources/js/app.jsx'], refresh: true })`, `react()`, hashed asset names. The `@` alias to `resources/js` is provided by `laravel-vite-plugin`; mirror it in `jsconfig.json` (`"@/*": ["./resources/js/*"]`) for the editor |
| `resources/views/app.blade.php` | `@routes` (Ziggy), `@viteReactRefresh`, `@vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])`, `@inertiaHead`, `@inertia`, the CSRF meta tag |
| `config/inertia.php` | `ssr.enabled` from `INERTIA_SSR` (false) |
| `config/media-library.php` | `disk_name` = `public`, `image_driver` = `gd`, `max_file_size` 10 MB; run `php artisan storage:link` |
| `tailwind.config.js` | The TailAdmin tokens: `darkMode: 'class'`, the extended breakpoints, the `brand` ramp, `theme-*` shadows, `title-*` font sizes, the Outfit font (section 5.0.3) |
| `resources/css/cms.css` | Tailwind directives plus the `menu-item*` classes and legacy aliases (section 5.0.4) |
| `config/app.php` | `locale` = `id`, `fallback_locale` = `en` (or your default), `timezone` |
| `config/cms.php` | New file, section 3.1 |
| `.env` | `APP_URL`, `DB_*`, `INERTIA_SSR=false`, `CMS_SUPERADMIN_*` (section 3.1) |
| `public/version.json` | `{"version": "1.0.0"}`; read by `HandleInertiaRequests` so the client can detect a new deploy |

**Done when:** `composer install`, `npm install` and `npm run build` succeed and `/cms/login` renders.

## 2. Database schema and migrations

### 2.1 Entity relationships

```
users ──< permission_user >── permissions          (many-to-many, direct, no roles table)

categories ──< articles >──< article_tag >── tags  (article_tag: composite PK, cascade)
articles   >──< article_faqs >── faqs              (article_faqs: composite PK, cascade)
articles   ──< media                               (spatie polymorphic: model_type/model_id)

submissions                                        (public-form inbox, standalone)
```

| Relation | Type | Delete behaviour |
|---|---|---|
| `articles.category_id -> categories.id` | belongs to | `nullOnDelete` |
| `article_tag` | many-to-many | cascade both sides |
| `article_faqs` | many-to-many | cascade both sides |
| `media` (cover) | morph many, single-file collection | removed with `clearMediaCollection` |
| `permission_user.user_id -> users.id` | many-to-many | cascade |
| `permission_user.permission_id -> permissions.id` | many-to-many | cascade |

### 2.2 Existing CMS tables

Run `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"` for `media`. Laravel's default `jobs`, `failed_jobs`, `password_reset_tokens` and `personal_access_tokens` migrations stay as generated.

**Users** (login is by `username`; the reference has no `name` column, so do not put `name` in `$fillable`):

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('username')->unique();
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});
```

**Categories, tags** (translatable columns are `json`, one key per locale):

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->json('slug')->nullable();
    $table->json('cat_desc')->nullable();
    $table->timestamps();
});

Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->timestamps();
});
```

**Articles and pivots:**

```php
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
    $table->json('title');
    $table->json('slug');
    $table->json('excerpt');
    $table->json('content');
    $table->json('alt')->nullable();
    $table->enum('status', ['draft', 'published'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
});

Schema::create('article_tag', function (Blueprint $table) {
    $table->foreignId('article_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
    $table->primary(['article_id', 'tag_id']);
});

Schema::create('article_faqs', function (Blueprint $table) {
    $table->foreignId('article_id')->constrained()->cascadeOnDelete();
    $table->foreignId('faq_id')->constrained()->cascadeOnDelete();
    $table->primary(['article_id', 'faq_id']);
});
```

**FAQs:**

```php
Schema::create('faqs', function (Blueprint $table) {
    $table->id();
    $table->json('question');
    $table->json('answer');
    $table->string('category', 50);
    $table->timestamps();
});
```

**Submissions** (a generic inbox for a public form; the reference uses a purpose-built table with one column per question):

```php
Schema::create('submissions', function (Blueprint $table) {
    $table->id();
    $table->string('hash_id', 32)->unique();
    $table->string('name');
    $table->string('phone_number')->nullable();
    $table->string('source')->default('online');
    $table->json('payload');
    $table->timestamps();
});
```

### 2.3 New: user flags, permissions, pivot

Create three migrations (timestamps later than the users table).

```php
// 2026_01_01_000001_add_access_flags_to_users_table.php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_superadmin')->default(false)->after('password');
        $table->boolean('is_active')->default(true)->after('is_superadmin');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['is_superadmin', 'is_active']);
    });
}
```

```php
// 2026_01_01_000002_create_permissions_table.php
public function up(): void
{
    Schema::create('permissions', function (Blueprint $table) {
        $table->id();
        $table->string('slug', 100)->unique();   // e.g. articles.create
        $table->string('label');                 // human readable
        $table->string('module', 50)->index();   // grouping key, e.g. articles
        $table->timestamps();
    });
}
```

```php
// 2026_01_01_000003_create_permission_user_table.php
public function up(): void
{
    Schema::create('permission_user', function (Blueprint $table) {
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
        $table->primary(['user_id', 'permission_id']);   // composite unique key
    });
}
```

The composite primary key is the unique constraint: a user cannot hold the same permission twice, and deleting either side removes the pivot row.

**Done when:** `php artisan migrate` succeeds on a clean database and `php artisan migrate:rollback --step=3` removes only the three new migrations.

## 3. Auth and permission setup

### 3.1 Permission catalogue and superadmin config

One file is the single source of truth for permission slugs, module labels and the FAQ category list. Slugs follow `<module>.<ability>`.

```php
<?php
// config/cms.php

return [
    'superadmin' => [
        'username' => env('CMS_SUPERADMIN_USERNAME', 'superadmin'),
        'email' => env('CMS_SUPERADMIN_EMAIL'),
        'password' => env('CMS_SUPERADMIN_PASSWORD'),
    ],

    'article_faq_category' => 'Article',

    'faq_categories' => [
        'General',
        'Service',
        'Pricing',
        'Admission',
        'About',
        'Article',
    ],

    'permissions' => [
        'dashboard' => [
            'label' => 'Dashboard',
            'abilities' => ['view' => 'View dashboard'],
        ],
        'articles' => [
            'label' => 'Articles',
            'abilities' => [
                'view' => 'View articles',
                'create' => 'Create articles',
                'edit' => 'Edit articles',
                'delete' => 'Delete articles',
            ],
        ],
        'categories' => [
            'label' => 'Categories and Tags',
            'abilities' => [
                'view' => 'View categories and tags',
                'create' => 'Create categories and tags',
                'edit' => 'Edit categories and tags',
                'delete' => 'Delete categories and tags',
            ],
        ],
        'faqs' => [
            'label' => 'FAQs',
            'abilities' => [
                'view' => 'View FAQs',
                'create' => 'Create FAQs',
                'edit' => 'Edit FAQs',
                'delete' => 'Delete FAQs',
            ],
        ],
        'submissions' => [
            'label' => 'Submissions',
            'abilities' => ['view' => 'View form submissions'],
        ],
    ],
];
```

User management has no slugs: it is reserved for superadmins by the `superadmin` middleware.

`.env.example`:

```
CMS_SUPERADMIN_USERNAME=superadmin
CMS_SUPERADMIN_EMAIL={{ADMIN_EMAIL}}
CMS_SUPERADMIN_PASSWORD=
```

### 3.2 Models

```php
<?php
// app/Models/Permission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = ['slug', 'label', 'module'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
```

```php
<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['username', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_superadmin' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected ?array $permissionSlugs = null;

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function permissionSlugs(): array
    {
        return $this->permissionSlugs ??= $this->permissions()->pluck('slug')->all();
    }

    public function hasPermission(string $slug): bool
    {
        return $this->is_superadmin || in_array($slug, $this->permissionSlugs(), true);
    }

    public function flushPermissionCache(): void
    {
        $this->permissionSlugs = null;
        $this->unsetRelation('permissions');
    }
}
```

`is_superadmin` and `is_active` are deliberately **not** in `$fillable`; they are only set through `UserService` (step 4.3), so a stray `User::create($request->all())` can never grant superadmin.

If you drop `HasApiTokens` (no token API), remove the Sanctum dependency with it.

Fix the factory so tests can create users:

```php
// database/factories/UserFactory.php
public function definition(): array
{
    return [
        'username' => fake()->unique()->userName(),
        'email' => fake()->unique()->safeEmail(),
        'email_verified_at' => now(),
        'password' => 'password',
        'remember_token' => Str::random(10),
    ];
}

public function superadmin(): static
{
    return $this->state(fn () => ['is_superadmin' => true]);
}

public function inactive(): static
{
    return $this->state(fn () => ['is_active' => false]);
}

public function withPermissions(array $slugs): static
{
    return $this->afterCreating(function (User $user) use ($slugs) {
        $user->permissions()->sync(Permission::whereIn('slug', $slugs)->pluck('id'));
    });
}
```

Because the flags are not fillable, the `state()` arrays above work through `forceFill` inside factories (factories bypass mass-assignment protection).

### 3.3 Seeders

```php
<?php
// database/seeders/PermissionSeeder.php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [];

        foreach (config('cms.permissions') as $module => $definition) {
            foreach ($definition['abilities'] as $ability => $label) {
                $rows[] = [
                    'slug' => "{$module}.{$ability}",
                    'label' => $label,
                    'module' => $module,
                ];
            }
        }

        Permission::upsert($rows, ['slug'], ['label', 'module']);

        Permission::whereNotIn('slug', array_column($rows, 'slug'))->delete();
    }
}
```

It is idempotent. Re-run it (`php artisan db:seed --class=PermissionSeeder`) after adding a module to `config/cms.php`. The final line removes slugs that left the config; the pivot rows cascade.

```php
<?php
// database/seeders/SuperadminSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperadminSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('cms.superadmin');

        if (empty($config['password']) || empty($config['email'])) {
            throw new RuntimeException('Set CMS_SUPERADMIN_EMAIL and CMS_SUPERADMIN_PASSWORD before seeding.');
        }

        $user = User::firstOrNew(['username' => $config['username']]);
        $user->email = $config['email'];
        $user->password = $config['password'];
        $user->forceFill(['is_superadmin' => true, 'is_active' => true])->save();
    }
}
```

```php
// database/seeders/DatabaseSeeder.php
$this->call([
    PermissionSeeder::class,
    SuperadminSeeder::class,
]);
```

Content seeders (categories, FAQs, sample articles) are project-specific and optional; use `firstOrCreate` so they are re-runnable.

### 3.4 Authorization: one Gate hook

```php
<?php
// app/Providers/AuthServiceProvider.php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    $this->registerPolicies();

    Gate::before(function (User $user, string $ability) {
        if (! $user->is_active) {
            return false;
        }

        if ($user->is_superadmin) {
            return true;
        }

        return $user->hasPermission($ability) ? true : null;
    });
}
```

How it behaves:

| Caller | Result |
|---|---|
| Inactive user | always denied |
| Superadmin | always allowed (bypasses every check, including policies) |
| Normal user, ability is a slug they hold | allowed |
| Normal user, any other ability | `null`: Laravel falls through to normal gates and policies, so nothing is accidentally denied or granted |

This makes `can:articles.create` (route middleware), `$this->authorize('articles.create')`, `Gate::allows(...)`, `$request->user()->can(...)` and `@can`-style checks all use the same rule.

### 3.5 Middleware

```php
<?php
// app/Http/Middleware/EnsureUserIsActive.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'This account has been deactivated.']);
        }

        return $next($request);
    }
}
```

```php
<?php
// app/Http/Middleware/EnsureSuperadmin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSuperadmin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->is_superadmin, 403);

        return $next($request);
    }
}
```

Register the aliases in `app/Http/Kernel.php` (`$middlewareAliases`) and **delete the old `is_admin` alias and `IsAdmin` class**:

```php
'active' => \App\Http\Middleware\EnsureUserIsActive::class,
'superadmin' => \App\Http\Middleware\EnsureSuperadmin::class,
```

`can` is already an alias of `Illuminate\Auth\Middleware\Authorize`. Slugs with dots work as parameters: `can:articles.create`.

### 3.6 Login hardening

Reject inactive accounts with a distinct message, and never authenticate them:

```php
<?php
// app/Http/Requests/Auth/LoginRequest.php (authenticate method)

use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function authenticate(): void
{
    $this->ensureIsNotRateLimited();

    $credentials = $this->only('username', 'password');
    $account = User::where('username', $credentials['username'])->first();

    if ($account && ! $account->is_active && Hash::check($credentials['password'], $account->password)) {
        throw ValidationException::withMessages([
            'username' => 'This account has been deactivated. Contact an administrator.',
        ]);
    }

    if (! Auth::attempt($credentials + ['is_active' => true], $this->boolean('remember'))) {
        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages(['username' => trans('auth.failed')]);
    }

    RateLimiter::clear($this->throttleKey());
}
```

The rest of `LoginRequest` (rules `username` and `password`, `ensureIsNotRateLimited` with 5 attempts, `throttleKey`) is copied unchanged from the reference.

`routes/auth.php` keeps only:

```php
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
```

### 3.7 What the front end receives

`HandleInertiaRequests::share()` exposes a safe user object, not the model:

```php
public function share(Request $request): array
{
    $user = $request->user();

    return [
        ...parent::share($request),
        'auth' => [
            'user' => $user ? [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'is_superadmin' => $user->is_superadmin,
                'permissions' => $user->is_superadmin ? [] : $user->permissionSlugs(),
            ] : null,
        ],
        'flash' => [
            'toast-success' => $request->session()->get('toast-success'),
            'toast-error' => $request->session()->get('toast-error'),
        ],
        'appVersion' => $this->appVersion(),
    ];
}
```

`version()` and `appVersion()` read `public/version.json` (`json_decode(file_get_contents(...))['version']`) and fall back to `parent::version($request)`. Superadmins get an empty list; the front end treats `is_superadmin` as "can do everything".

**Done when:** seeding creates one superadmin and every slug in `config/cms.php`; `php artisan tinker --execute='dump(App\Models\Permission::count());'` matches the number of abilities; an inactive account cannot log in.

## 4. Backend implementation steps

### 4.1 Controller pattern (worked example: Articles)

Rules every CMS controller follows:

1. Controllers are thin: authorize, call a service, return a redirect or an Inertia response.
2. Permissions are declared once, on the controller, with `HasMiddleware`. That keeps `routes/web.php` identical to the routing standard.
3. Validation lives in a `FormRequest`. Use `$request->validated()`, never `$request->all()`.
4. Writes run in `DB::transaction`, flash `toast-success` on success, and return `back()->withErrors(['error' => ...])->withInput()` on failure.
5. Lists return a `JsonResource::collection($paginator)`; the page reads `.data` and `.meta`.

```php
<?php
// app/Http/Controllers/Admin/ArticleController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleDetailResource;
use App\Http\Resources\ArticleListResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller implements HasMiddleware
{
    public function __construct(private ArticleService $articles)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:articles.view', only: ['index']),
            new Middleware('can:articles.create', only: ['create', 'store']),
            new Middleware('can:articles.edit', only: ['edit', 'update']),
            new Middleware('can:articles.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();
        $status = $request->get('status', 'all');
        $categorySlug = $request->get('category', 'all');

        $articles = Article::query()
            ->when($search, fn ($q) => $q->where(function ($q) use ($search) {
                foreach (['title', 'content'] as $column) {
                    foreach (['en', 'id'] as $locale) {
                        $q->orWhere("{$column}->{$locale}", 'like', "%{$search}%");
                    }
                }
            }))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($categorySlug !== 'all', fn ($q) => $q->whereHas('category', fn ($q) => $q
                ->whereJsonContains('slug->id', $categorySlug)
                ->orWhereJsonContains('slug->en', $categorySlug)))
            ->with('category', 'media')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return Inertia::render('Article/Index', [
            'articles' => ArticleListResource::collection($articles),
            'categories' => Category::all()->map(fn ($c) => [
                'name' => $c->getTranslation('name', 'en') ?: $c->getTranslation('name', 'id'),
                'slug' => $c->getTranslation('slug', 'en') ?: $c->getTranslation('slug', 'id'),
            ]),
            'filters' => ['search' => $search, 'status' => $status, 'category' => $categorySlug],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Article/Create', [
            'categories' => Category::all(['id', 'name']),
            'tags' => Tag::all(['id', 'name']),
            'faqs' => faqOptionsFor(config('cms.article_faq_category')),
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        try {
            DB::transaction(fn () => $this->articles->createArticle($request->validated(), $request->file('cover')));

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article created successfully.');
        } catch (\Throwable $e) {
            Log::error('Article store failed', ['message' => $e->getMessage()]);

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit(Article $article): Response
    {
        $cover = $article->getFirstMedia('cover');

        return Inertia::render('Article/Edit', [
            'articleData' => new ArticleDetailResource($article),
            'article' => $article,
            'categories' => Category::all(['id', 'name']),
            'tags' => Tag::all(['id', 'name']),
            'faqs' => faqOptionsFor(config('cms.article_faq_category')),
            'coverImage' => $cover ? ['id' => $cover->id, 'url' => $cover->getUrl(), 'thumb' => $cover->getUrl('thumb')] : null,
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        try {
            DB::transaction(fn () => $this->articles->updateArticle($article, $request->validated(), $request->file('cover')));

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Article update failed', ['message' => $e->getMessage()]);

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy(Article $article): RedirectResponse
    {
        try {
            $this->articles->deleteArticle($article);

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
```

Apply the same `HasMiddleware` block to the other controllers:

| Controller | Middleware map |
|---|---|
| `DashboardController` | `can:dashboard.view` on `index` |
| `CategoryController` | `view` on `index`; `create` on `store`; `edit` on `update`; `delete` on `categoryDestroy` and `tagDestroy` (slug prefix `categories.`) |
| `FaqController` | `view` on `index`; `create` on `create`, `store`; `edit` on `edit`, `update`; `delete` on `destroy` (`faqs.`) |
| `SubmissionController` | `can:submissions.view` on `index`, `show` |

`faqOptionsFor(string $category)` is the generic form of the reference helper `getFaqArticleOption()`: it returns `[['value' => id, 'label' => question in en], ...]` for FAQs of one category. Put it in `app/Helper/Helper.php` and autoload it in `composer.json` (`autoload.files`).

### 4.2 Validation (FormRequests)

`authorize()` checks the matching permission, so a request cannot pass validation for a user who may not perform it.

```php
<?php
// app/Http/Requests/ArticleRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slug = $this->route('article') ? 'articles.edit' : 'articles.create';

        return $this->user()->can($slug);
    }

    public function rules(): array
    {
        return [
            'category' => ['required', 'integer', 'exists:categories,id'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['required', 'string', 'max:255'],
            'slug.en' => ['required', 'string', 'max:255'],
            'slug.id' => ['required', 'string', 'max:255'],
            'excerpt.en' => ['required', 'string', 'max:500'],
            'excerpt.id' => ['required', 'string', 'max:500'],
            'content.en' => ['required', 'string'],
            'content.id' => ['required', 'string'],
            'alt.en' => ['nullable', 'string', 'max:255'],
            'alt.id' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['required_if:status,published', 'nullable', 'date'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:1024'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'faqs' => ['nullable', 'array'],
            'faqs.*' => ['integer', 'exists:faqs,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max' => 'The cover image must not exceed 1MB.',
            'cover.mimes' => 'The cover image must be a file of type: jpeg, png, jpg, gif.',
        ];
    }
}
```

The other requests:

| Request | Rules |
|---|---|
| `CategoryTagRequest` | `type` in `category,tag`; `name.en`, `name.id` required strings; when `type = category`, `cat_desc.en` and `cat_desc.id` are required. Controllers call `validated()` |
| `FaqRequest` | `category` required, `Rule::in(config('cms.faq_categories'))`; `question.en/id` and `answer.en/id` required strings |

`FaqRequest` and `Faq::getValidCategories()` both read `config('cms.faq_categories')`. The front end receives the same list (step 5.7), so the list exists once.

### 4.3 Services and image upload handling

Business logic lives in `app/Services`. `ArticleService` is the reference pattern:

```php
<?php
// app/Services/ArticleService.php

namespace App\Services;

use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class ArticleService
{
    public function createArticle(array $data, ?UploadedFile $cover = null): Article
    {
        $article = Article::create($this->prepare($data));

        if ($article->status === 'published' && empty($article->published_at)) {
            $article->update(['published_at' => Carbon::now(config('app.timezone'))]);
        }

        if ($cover) {
            $this->attachCover($article, $cover);
        }

        $article->tags()->attach($data['tags'] ?? []);
        $article->faqs()->attach($data['faqs'] ?? []);

        return $article;
    }

    public function updateArticle(Article $article, array $data, ?UploadedFile $cover = null): Article
    {
        $article->update($this->prepare($data));

        if ($cover) {
            $article->clearMediaCollection('cover');
            $this->attachCover($article, $cover);
        }

        if (isset($data['tags'])) {
            $article->tags()->sync($data['tags']);
        }

        if (isset($data['faqs'])) {
            $article->faqs()->sync($data['faqs']);
        }

        return $article;
    }

    public function deleteArticle(Article $article): bool
    {
        $article->clearMediaCollection('cover');

        return $article->delete();
    }

    private function prepare(array $data): array
    {
        $publishedAt = ! empty($data['published_at'])
            ? Carbon::parse($data['published_at'])->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s')
            : null;

        $pair = fn (string $key) => ['en' => $data[$key]['en'] ?? '', 'id' => $data[$key]['id'] ?? ''];

        return [
            'category_id' => $data['category'] ?? null,
            'title' => $pair('title'),
            'slug' => $pair('slug'),
            'excerpt' => $pair('excerpt'),
            'content' => $pair('content'),
            'alt' => $pair('alt'),
            'status' => $data['status'] ?? 'draft',
            'published_at' => $publishedAt,
        ];
    }

    private function attachCover(Article $article, UploadedFile $file): void
    {
        try {
            $article->addMedia($file)->withResponsiveImages()->toMediaCollection('cover');
        } catch (FileDoesNotExist|FileIsTooBig $e) {
            throw new \RuntimeException('Failed to upload cover image: '.$e->getMessage());
        }
    }
}
```

**The Article model** (translatable JSON columns plus media):

```php
class Article extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    protected $fillable = ['category_id', 'title', 'slug', 'excerpt', 'content', 'alt', 'status', 'published_at'];
    public $translatable = ['title', 'slug', 'excerpt', 'content', 'alt'];
    protected $casts = ['published_at' => 'datetime'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        foreach (['thumb' => [480, 270], 'medium' => [800, 450], 'large' => [1200, 675], 'mobile' => [640, 360], 'desktop' => [1600, 900]] as $name => [$w, $h]) {
            $this->addMediaConversion($name)->width($w)->height($h)->sharpen(10)->optimize()->performOnCollections('cover');
        }
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class, 'article_tag'); }
    public function faqs(): BelongsToMany { return $this->belongsToMany(Faq::class, 'article_faqs'); }
}
```

`Category` and `Tag` use `HasTranslations` with `$translatable = ['name', 'slug', 'cat_desc']` and `['name']`. `Faq` uses `HasTranslations` with `['question', 'answer']`.

**Image upload checklist**

| Concern | Rule |
|---|---|
| Storage | `public` disk, `php artisan storage:link` once per environment |
| Collection | `cover`, `singleFile()`: uploading again replaces the old file |
| Validation | `image`, `mimes:jpeg,png,jpg,gif`, `max:1024` (KB) |
| Conversions | `thumb`, `medium`, `large`, `mobile`, `desktop`, 16:9, generated on upload |
| Responsive images | `->withResponsiveImages()` on upload |
| Updates with a file | Browsers cannot send multipart over `PATCH`/`PUT`. The form posts to `cms.articles.update-post`, which maps to the same `update` action |
| Delete | `clearMediaCollection('cover')` before `delete()` so files do not leak |
| PHP limits | `upload_max_filesize` and `post_max_size` above the 1 MB rule |

### 4.4 Users and Permissions module

**Service** (all rules in one place so controllers and tests share them):

```php
<?php
// app/Services/UserService.php

namespace App\Services;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = new User(['username' => $data['username'], 'email' => $data['email']]);
            $user->password = $data['password'];
            $user->forceFill([
                'is_superadmin' => (bool) ($data['is_superadmin'] ?? false),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ])->save();

            $this->syncPermissions($user, $data['permissions'] ?? []);

            return $user;
        });
    }

    public function update(User $user, array $data, User $actor): User
    {
        $isSuperadmin = (bool) ($data['is_superadmin'] ?? $user->is_superadmin);
        $isActive = (bool) ($data['is_active'] ?? $user->is_active);

        if ($user->is_superadmin && (! $isSuperadmin || ! $isActive)) {
            $this->assertNotLastSuperadmin($user, 'demote or deactivate');
        }

        if ($user->is($actor) && ! $isActive) {
            $this->fail('You cannot deactivate your own account.');
        }

        return DB::transaction(function () use ($user, $data, $isSuperadmin, $isActive) {
            $user->fill(['username' => $data['username'], 'email' => $data['email']]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->forceFill(['is_superadmin' => $isSuperadmin, 'is_active' => $isActive])->save();

            if (array_key_exists('permissions', $data)) {
                $this->syncPermissions($user, $data['permissions'] ?? []);
            }

            return $user;
        });
    }

    public function toggleActive(User $user, User $actor): User
    {
        if ($user->is_active) {
            if ($user->is($actor)) {
                $this->fail('You cannot deactivate your own account.');
            }

            if ($user->is_superadmin) {
                $this->assertNotLastSuperadmin($user, 'deactivate');
            }
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return $user;
    }

    public function delete(User $user, User $actor): void
    {
        if ($user->is($actor)) {
            $this->fail('You cannot delete your own account.');
        }

        if ($user->is_superadmin) {
            $this->assertNotLastSuperadmin($user, 'delete');
        }

        $user->delete();
    }

    public function syncPermissions(User $user, array $permissionIds): void
    {
        $valid = Permission::whereIn('id', $permissionIds)->pluck('id')->all();

        DB::transaction(fn () => $user->permissions()->sync($valid));

        $user->flushPermissionCache();
    }

    private function assertNotLastSuperadmin(User $user, string $action): void
    {
        $others = User::where('is_superadmin', true)->where('is_active', true)->whereKeyNot($user->getKey())->exists();

        if (! $others) {
            $this->fail("You cannot {$action} the last active superadmin.");
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['error' => $message]);
    }
}
```

`sync()` is the clean way to assign or revoke in one call: it inserts the new ids, deletes the missing ones, and leaves unchanged rows alone. Filtering through `Permission::whereIn(...)` first discards ids that do not exist. The password is hashed by the model's `hashed` cast, so the service never calls `Hash::make`.

**Requests**

```php
<?php
// app/Http/Requests/StoreUserRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_superadmin;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_superadmin' => ['boolean'],
            'is_active' => ['boolean'],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }
}
```

`UpdateUserRequest` is the same with `unique:users,username,{id}` / `unique:users,email,{id}` using `Rule::unique(...)->ignore($this->route('user'))` and `'password' => ['nullable', 'string', 'min:8', 'confirmed']`. `SyncPermissionsRequest` has `authorize()` = superadmin and the two `permissions` rules.

**Controller**

```php
<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\SyncPermissionsRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserDetailResource;
use App\Http\Resources\UserListResource;
use App\Models\User;
use App\Services\PermissionService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private UserService $users, private PermissionService $permissions)
    {
    }

    public function index(Request $request): Response
    {
        $users = User::query()
            ->withCount('permissions')
            ->when($request->string('search')->toString(), fn ($q, $s) => $q
                ->where(fn ($q) => $q->where('username', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->when($request->get('status', 'all') !== 'all', fn ($q) => $q->where('is_active', $request->get('status') === 'active'))
            ->orderBy('username')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('User/Index', [
            'users' => UserListResource::collection($users),
            'filters' => ['search' => $request->get('search', ''), 'status' => $request->get('status', 'all')],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('User/Create', ['permissionGroups' => $this->permissions->grouped()]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->users->create($request->validated());

        return redirect()->route('cms.users.index')->with('toast-success', 'User created successfully.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('User/Edit', [
            'userData' => new UserDetailResource($user->load('permissions')),
            'permissionGroups' => $this->permissions->grouped(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->users->update($user, $request->validated(), $request->user());

        return redirect()->route('cms.users.index')->with('toast-success', 'User updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->users->delete($user, $request->user());

        return redirect()->route('cms.users.index')->with('toast-success', 'User deleted successfully.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        $user = $this->users->toggleActive($user, $request->user());

        return back()->with('toast-success', $user->is_active ? 'User activated.' : 'User deactivated.');
    }

    public function syncPermissions(SyncPermissionsRequest $request, User $user): RedirectResponse
    {
        $this->users->syncPermissions($user, $request->validated('permissions', []));

        return back()->with('toast-success', 'Permissions updated.');
    }
}
```

`ValidationException` from the service renders as a normal Inertia error bag (`errors.error`), which the form shows as a toast.

**Permission grouping for the matrix**

```php
<?php
// app/Services/PermissionService.php

namespace App\Services;

use App\Models\Permission;

class PermissionService
{
    public function grouped(): array
    {
        $labels = collect(config('cms.permissions'))->map(fn ($m) => $m['label']);

        return Permission::orderBy('module')->orderBy('id')->get()
            ->groupBy('module')
            ->map(fn ($items, $module) => [
                'module' => $module,
                'label' => $labels[$module] ?? ucfirst($module),
                'permissions' => $items->map(fn ($p) => ['id' => $p->id, 'slug' => $p->slug, 'label' => $p->label])->values(),
            ])
            ->values()
            ->all();
    }
}
```

**Resources**

```php
// UserListResource::toArray (UserDetailResource returns the same keys plus
// 'permissions' => $this->permissions->pluck('id')->all())
return [
    'id' => $this->id,
    'username' => $this->username,
    'email' => $this->email,
    'is_superadmin' => $this->is_superadmin,
    'is_active' => $this->is_active,
    'permissions_count' => $this->permissions_count ?? $this->permissions()->count(),
    'created_at' => $this->created_at?->format('M, d Y'),
];
```

### 4.5 Where permission checks live

| Layer | Mechanism | Purpose |
|---|---|---|
| Route group | `auth`, `active` | Must be logged in and active |
| Route group | `superadmin` | User management |
| Controller | `HasMiddleware` with `can:<slug>` | Per-action permission (authoritative) |
| FormRequest | `authorize()` | Same rule, defence in depth for writes |
| Service | `assertNotLastSuperadmin`, self-protection | Business invariants |
| API endpoints | `auth:sanctum` plus `can:<slug>` | Any token endpoint must also check permissions |
| Inertia props | `auth.user.permissions` | UI hints only; never the security boundary |

### 4.6 Search filter portability

The reference `HasAdvancedFilter` trait uses `JSON_EXTRACT`, which exists only in MySQL. Replace it with the JSON path syntax that works on MySQL and SQLite:

```php
foreach ($this->filterable as $column) {
    if (in_array($column, $this->translatable ?? [], true)) {
        foreach (['en', 'id'] as $locale) {
            $query->orWhere("{$column}->{$locale}", 'like', "%{$searchValue}%");
        }
    } elseif (str_contains($column, '.')) {
        [$relation, $field] = explode('.', $column, 2);
        $query->orWhereHas($relation, fn ($q) => $q->where($field, 'like', "%{$searchValue}%"));
    } else {
        $query->orWhere($column, 'like', "%{$searchValue}%");
    }
}
```

Keep it wrapped in `where(function ($query) { ... })` so the `orWhere` chain never leaks into other filters.

### 4.7 Forbidden responses

For GET requests render an Inertia forbidden page; for writes send the user back with a toast. Add to `app/Exceptions/Handler.php` `register()`:

```php
use Illuminate\Auth\Access\AuthorizationException;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

$this->renderable(function (\Throwable $e, $request) {
    $forbidden = $e instanceof AuthorizationException
        || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 403);

    if (! $forbidden || ! $request->is('cms', 'cms/*')) {
        return null;
    }

    if ($request->isMethod('GET')) {
        return Inertia::render('Errors/Forbidden')->toResponse($request)->setStatusCode(403);
    }

    return back()->with('toast-error', 'You do not have permission to do that.');
});
```

**Done when:** every `cms.*` route returns 403 for a user lacking its slug, 200 for a user who has it, and 200 for a superadmin.

## 5. Frontend / admin panel implementation steps

### 5.0 Visual system (TailAdmin reference)

The admin panel looks like **TailAdmin** (free React edition, MIT licence, `github.com/TailAdmin/free-react-tailwind-admin-dashboard`; its public demo is linked from the repository README). Use it as the visual reference when reviewing screenshots.

TailAdmin free is built on Tailwind 4, React 19, TypeScript and `@base-ui/react`. This playbook's stack is Tailwind 3, React 18 and plain JSX, so this section **ports the look, not the code**: the tokens and class strings below were read from the TailAdmin source and translated to Tailwind 3 syntax (5.0.9). Only the free edition's look is reproduced; do not copy assets from the paid PRO edition, and keep TailAdmin's licence notice if you copy any of its files verbatim.

**Apply this section before the rest of section 5.** The layouts, sidebar, header, buttons, form controls and tables in 5.2 to 5.8 are then built with these tokens.

#### 5.0.1 What the interface looks like

| Area | Specification |
|---|---|
| Page | Background `gray-50`, font Outfit, body text `gray-700`; dark mode `gray-900` |
| Shell | Fixed left sidebar plus a content column; content padding `p-4 md:p-6`, max width `screen-2xl`, centred |
| Sidebar | White, right border `gray-200`. Width **290px** expanded, **90px** collapsed (icon rail). On a collapsed desktop sidebar, hovering expands it temporarily. Below `xl` (1280px) it is an off-canvas drawer with a dark overlay. Collapse state is remembered |
| Sidebar header | Logo block `px-5 pt-5 pb-8`; full logo when expanded, icon only when collapsed |
| Sidebar menu | Items grouped under small uppercase labels (`text-xs uppercase text-gray-400`, for example MENU). An item is `rounded-lg px-3 py-2 text-sm font-medium` with a 24px icon. Active: `brand-50` background with `brand-500` text and icon. Inactive: `gray-700` text, `gray-100` hover. Collapsed groups show a "more" (three dots) icon instead of the label |
| Header | Sticky, white, bottom border from `xl` up. Left: sidebar toggle (outlined square button, 40/44px). Right: theme toggle, then the user dropdown (44px rounded-lg avatar, name, chevron). The reference template also has a global search with a Cmd+K badge and a notification bell; this CMS omits both unless you build them |
| Cards | `rounded-2xl border border-gray-200 bg-white p-5 md:p-6` (dark: `border-gray-800 bg-white/[0.03]`). No heavy shadows: the look is flat and bordered |
| Metric card | A 48px `rounded-xl` icon tile (`gray-100`), a small grey label, a bold `title-sm` value, and a light-success or light-error badge with an arrow on the right |
| Page title | `text-xl font-semibold text-gray-800`, with the breadcrumb on the same row (right side on desktop) |
| Table | Inside a card. Header row `border-y border-gray-100`, header cells `py-3 text-xs font-medium text-gray-500`, rows separated with `divide-y divide-gray-100`, cells `text-sm text-gray-500`, primary cell `text-gray-800` |
| Buttons | Height 40px (default), `rounded-[10px]`, `text-sm font-medium`. Primary is solid `brand-500`; outline is bordered white with `gray-700` text; destructive is `red-500` |
| Inputs | Height 44px, `rounded-[10px]`, `border-gray-300`, `shadow-theme-xs`, focus border `brand-300` plus a 3px `brand-500/20` ring; error state red |
| Badges | `rounded-lg`, `text-sm font-medium`, soft tinted background (`green-50`/`red-50`/`amber-50`/`sky-50`/`brand-50`/`gray-100`) with a darker text of the same hue |
| Switch | 52x24px pill, `gray-200` off, `brand-500` on, white thumb |
| Colour | One accent: `brand` (indigo-blue, `#465fff` at 500). Status colours use Tailwind's `green`, `red`, `amber`, `sky`. Greys are Tailwind's default `gray` |
| Radius | Cards `2xl` (16px), inputs and buttons `10px`, badges and menu items `lg` (8px), icon tiles `xl` |
| Dark mode | Class-based (`dark`), toggled from the header and remembered. Surfaces `gray-900`, cards `white/[0.03]`, borders `gray-800` |

#### 5.0.2 Fonts

Add to `resources/views/app.blade.php` (replace any other font links), and an inline script that applies the saved theme before first paint so dark mode does not flash:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
<script>
    if (localStorage.getItem('{{STORAGE_PREFIX}}.theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }
</script>
```

#### 5.0.3 Tokens (single source)

One JS module holds the brand ramp so Tailwind **and** `react-select` read the same values (this removes the hardcoded hex in `SelectOption`):

```js
// resources/js/Utils/themeTokens.js
export const brand = {
  50: '#ecf3ff',
  100: '#dde9ff',
  200: '#c2d6ff',
  300: '#9cb9ff',
  400: '#7592ff',
  500: '#465fff',
  600: '#3641f5',
  700: '#2a31d8',
  800: '#252dae',
  900: '#262e89',
  950: '#161950',
};
```

```js
// tailwind.config.js  (Tailwind 3; the project is "type": "module")
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import { brand } from './resources/js/Utils/themeTokens.js';

/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: ['./resources/views/**/*.blade.php', './resources/js/**/*.{js,jsx}'],
  theme: {
    screens: {
      '2xsm': '375px',
      xsm: '425px',
      sm: '640px',
      md: '768px',
      lg: '1024px',
      xl: '1280px',
      '2xl': '1536px',
      '3xl': '2000px',
    },
    extend: {
      fontFamily: { outfit: ['Outfit', ...defaultTheme.fontFamily.sans] },
      colors: { brand, black: '#101828' },
      fontSize: {
        'title-lg': ['20px', '30px'],
        'title-sm': ['18px', '28px'],
        'heading-six': ['24px', '32px'],
        'heading-five': ['32px', '40px'],
      },
      boxShadow: {
        'theme-xs': '0px 1px 2px 0px rgba(16, 24, 40, 0.05)',
        'theme-sm': '0px 1px 3px 0px rgba(16, 24, 40, 0.1), 0px 1px 2px 0px rgba(16, 24, 40, 0.06)',
        'theme-md': '0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06)',
        'theme-lg': '0px 12px 16px -4px rgba(16, 24, 40, 0.08), 0px 4px 6px -2px rgba(16, 24, 40, 0.03)',
        'theme-xl': '0px 20px 24px -4px rgba(16, 24, 40, 0.08), 0px 8px 8px -4px rgba(16, 24, 40, 0.03)',
        'focus-ring': '0px 0px 0px 4px rgba(70, 95, 255, 0.12)',
      },
      zIndex: { 1: '1', 9: '9', 99: '99', 999: '999', 9999: '9999', 99999: '99999' },
    },
  },
  plugins: [forms],
};
```

Setting `screens` at the top level of `theme` replaces Tailwind's defaults, so every breakpoint must be listed in ascending order, as above. `max-w-screen-2xl` is derived from it.

#### 5.0.4 Stylesheet

`resources/css/cms.css` replaces the reference project's `resources/css/base`, `component` and `layout` partials. **Do not copy those partials.** Import it from `app.jsx` instead of `../css/app.css`.

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  body {
    @apply relative z-1 bg-gray-50 font-outfit font-normal text-gray-700 dark:bg-gray-900;
  }

  button:not(:disabled),
  [role='button']:not(:disabled) {
    cursor: pointer;
  }
}

@layer components {
  .menu-item {
    @apply relative flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium;
  }
  .menu-item-active {
    @apply bg-brand-50 text-brand-500 dark:bg-brand-500/[0.12] dark:text-brand-400;
  }
  .menu-item-inactive {
    @apply text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5;
  }
  .menu-item-icon-active {
    @apply text-brand-500 dark:text-brand-400;
  }
  .menu-item-icon-inactive {
    @apply text-gray-500 group-hover:text-gray-700 dark:text-gray-400 dark:group-hover:text-gray-300;
  }

  /* Aliases so copied reference components keep working (5.0.8) */
  .content-box {
    @apply rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/[0.03];
  }
  .btn {
    @apply inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg px-4 py-2.5 text-sm font-medium transition;
  }
  .btn--sm {
    @apply px-3 py-2 text-xs;
  }
  .gradient--primary {
    @apply bg-brand-500 text-white shadow-theme-xs hover:bg-brand-600;
  }
  .gradient--red {
    @apply bg-red-500 text-white shadow-theme-xs hover:bg-red-600;
  }
  .gradient--orange {
    @apply bg-amber-500 text-white shadow-theme-xs hover:bg-amber-600;
  }
  .gradient--gray {
    @apply bg-gray-500 text-white shadow-theme-xs hover:bg-gray-600;
  }
  .btn--loader {
    @apply inline-flex h-11 items-center justify-center rounded-[10px] bg-brand-500 px-5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 disabled:bg-brand-300;
  }
  .cms--title {
    @apply text-xl font-semibold text-gray-800 dark:text-white/90;
  }
  .cms--sub-heading {
    @apply text-lg font-semibold text-gray-800 dark:text-white/90;
  }
}

@layer utilities {
  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
}

/* Third-party overrides kept from the reference: react-quill, react-toastify */
.ql-toolbar .ql-stroke { @apply stroke-gray-600; }
.ql-toolbar .ql-fill { @apply fill-gray-600; }
.Toastify__toast { @apply rounded-lg; }
```

#### 5.0.5 Shell: layout, sidebar, header

These five files **replace** the reference versions (`DashboardLayout`, `Sidebar`, `NavLink`, `Header`, `HeaderProfile`/`DropdownProfile`). The BEM classes (`app__sidebar`, `cms-nav__link`, ...) disappear.

```jsx
// resources/js/Context/SidebarContext.jsx
import React, { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { router } from '@inertiajs/react';

const KEY = '{{STORAGE_PREFIX}}.sidebar';
const SidebarContext = createContext(null);

export const useSidebar = () => useContext(SidebarContext);

export function SidebarProvider({ children }) {
  const [expanded, setExpanded] = useState(() => localStorage.getItem(KEY) !== 'collapsed');
  const [hovered, setHovered] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);

  const toggle = () => {
    if (window.innerWidth < 1280) {
      setMobileOpen((open) => !open);
      return;
    }

    setExpanded((value) => {
      localStorage.setItem(KEY, value ? 'collapsed' : 'expanded');
      return !value;
    });
  };

  useEffect(() => {
    const offNavigate = router.on('navigate', () => setMobileOpen(false));

    const onKey = (event) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'b') {
        event.preventDefault();
        toggle();
      }
    };

    document.addEventListener('keydown', onKey);

    return () => {
      offNavigate();
      document.removeEventListener('keydown', onKey);
    };
  }, []);

  const value = useMemo(
    () => ({
      expanded,
      mobileOpen,
      setHovered,
      toggle,
      closeMobile: () => setMobileOpen(false),
      showContent: expanded || hovered || mobileOpen,
    }),
    [expanded, hovered, mobileOpen],
  );

  return <SidebarContext.Provider value={value}>{children}</SidebarContext.Provider>;
}
```

```jsx
// resources/js/Layouts/DashboardLayout.jsx
import React, { useEffect } from 'react';
import clsx from 'clsx';
import { Head, usePage } from '@inertiajs/react';
import Header from '@/Components/Header/Header';
import Sidebar from '@/Components/Sidebar/Sidebar';
import LoaderScreen from '@/Components/Loader/LoaderScreen';
import { ToastContent, ToastWrapper } from '@/Components/Notification/Toast';
import { useLoading } from '@/Context/LoadingContext';
import { SidebarProvider, useSidebar } from '@/Context/SidebarContext';

function Shell({ title, children }) {
  const { loading } = useLoading();
  const { flash } = usePage().props;
  const { expanded } = useSidebar();

  useEffect(() => {
    if (flash['toast-success']) ToastContent.success(flash['toast-success']);
    if (flash['toast-error']) ToastContent.error(flash['toast-error']);
  }, [flash]);

  return (
    <div className="min-h-screen bg-gray-50 font-outfit dark:bg-gray-900">
      <Head title={title} />
      <ToastWrapper />
      {loading && <LoaderScreen />}

      <Sidebar />

      <div className={clsx('min-w-0 transition-[margin] duration-300 ease-in-out', expanded ? 'xl:ml-[290px]' : 'xl:ml-[90px]')}>
        <Header />
        <main className="mx-auto w-full max-w-screen-2xl p-4 md:p-6">{children}</main>
      </div>
    </div>
  );
}

export default function DashboardLayout({ title, children }) {
  return (
    <SidebarProvider>
      <Shell title={title}>{children}</Shell>
    </SidebarProvider>
  );
}
```

```jsx
// resources/js/Components/Sidebar/Sidebar.jsx
import React from 'react';
import clsx from 'clsx';
import { Link } from '@inertiajs/react';
import NavMenu from './Nav/NavMenu';
import { useSidebar } from '@/Context/SidebarContext';
import logo from '../../../assets/logo.svg';
import logoIcon from '../../../assets/logo-icon.svg';

export default function Sidebar() {
  const { expanded, mobileOpen, showContent, setHovered, closeMobile } = useSidebar();

  return (
    <>
      {mobileOpen && <div className="fixed inset-0 z-40 bg-gray-900/50 xl:hidden" onClick={closeMobile} />}

      <aside
        onMouseEnter={() => !expanded && setHovered(true)}
        onMouseLeave={() => setHovered(false)}
        className={clsx(
          'fixed inset-y-0 left-0 z-50 flex h-screen flex-col border-r border-gray-200 bg-white text-gray-900 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900',
          showContent ? 'w-[290px]' : 'w-[90px]',
          mobileOpen ? 'translate-x-0' : '-translate-x-full xl:translate-x-0',
        )}
      >
        <div className={clsx('flex px-5 pb-8 pt-5', showContent ? 'justify-start' : 'justify-center')}>
          <Link href={route('cms.dashboard')} aria-label="{{APP_NAME}}">
            {showContent ? (
              <img src={logo} alt="{{APP_NAME}}" className="h-10 w-[150px] object-contain object-left" />
            ) : (
              <img src={logoIcon} alt="{{BRAND_SHORT}}" className="size-8" />
            )}
          </Link>
        </div>

        <div className="no-scrollbar flex flex-1 flex-col overflow-y-auto px-5">
          <NavMenu show={showContent} />
        </div>
      </aside>
    </>
  );
}
```

`NavMenu` becomes grouped (replace the 5.3 snippet with the one in 5.3 below), and `NavLink` becomes:

```jsx
// resources/js/Components/Sidebar/Nav/NavLink.jsx
import clsx from 'clsx';
import { Link } from '@inertiajs/react';

export default function NavLink({ link, icon, text, active = false, show = true }) {
  return (
    <li>
      <Link
        href={link}
        title={show ? undefined : text}
        className={clsx('group menu-item', active ? 'menu-item-active' : 'menu-item-inactive', !show && 'xl:justify-center')}
      >
        <span className={active ? 'menu-item-icon-active' : 'menu-item-icon-inactive'}>{icon}</span>
        {show && <span>{text}</span>}
      </Link>
    </li>
  );
}
```

```jsx
// resources/js/Components/Header/Header.jsx
import React from 'react';
import { Menu, X } from 'lucide-react';
import ThemeToggle from './ThemeToggle';
import UserDropdown from './UserDropdown';
import { useSidebar } from '@/Context/SidebarContext';

export default function Header() {
  const { toggle, mobileOpen } = useSidebar();

  return (
    <header className="sticky top-0 z-40 flex w-full border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900">
      <div className="flex grow items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 xl:border-b-0 xl:px-6 xl:py-4 dark:border-gray-800">
        <button
          type="button"
          onClick={toggle}
          aria-label="Toggle sidebar"
          className="inline-flex size-10 items-center justify-center rounded-lg border border-gray-300 bg-transparent text-gray-500 shadow-theme-xs hover:bg-gray-50 lg:size-11 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800"
        >
          {mobileOpen ? <X className="size-6" /> : <Menu className="size-6" />}
        </button>

        <div className="flex items-center gap-2 2xsm:gap-3">
          <ThemeToggle />
          <UserDropdown />
        </div>
      </div>
    </header>
  );
}
```

```jsx
// resources/js/Components/Header/ThemeToggle.jsx
import React, { useState } from 'react';
import { Moon, Sun } from 'lucide-react';

const KEY = '{{STORAGE_PREFIX}}.theme';

export default function ThemeToggle() {
  const [dark, setDark] = useState(() => document.documentElement.classList.contains('dark'));

  const toggle = () => {
    const next = !dark;
    document.documentElement.classList.toggle('dark', next);
    localStorage.setItem(KEY, next ? 'dark' : 'light');
    setDark(next);
  };

  return (
    <button
      type="button"
      onClick={toggle}
      aria-label="Toggle theme"
      className="inline-flex size-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800"
    >
      {dark ? <Sun className="size-5" /> : <Moon className="size-5" />}
    </button>
  );
}
```

```jsx
// resources/js/Components/Header/UserDropdown.jsx
import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { ChevronDown, LogOut } from 'lucide-react';
import ClickOutside from '@/Components/ClickOutside';
import Badge from '@/Components/Badge';

export default function UserDropdown() {
  const user = usePage().props.auth.user;
  const [open, setOpen] = useState(false);

  return (
    <ClickOutside onClick={() => setOpen(false)} className="relative">
      <button type="button" onClick={() => setOpen(!open)} className="flex items-center text-gray-700 dark:text-gray-400">
        <span className="me-3 flex size-11 items-center justify-center rounded-lg bg-brand-50 text-sm font-semibold uppercase text-brand-500 dark:bg-brand-500/15">
          {user.username.slice(0, 2)}
        </span>
        <span className="me-1 hidden text-sm font-medium sm:block">{user.username}</span>
        <ChevronDown className={`size-5 transition-transform ${open ? 'rotate-180' : ''}`} />
      </button>

      {open && (
        <div className="absolute right-0 z-50 mt-3 w-[260px] rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
          <div className="px-3 py-2">
            <span className="block text-sm font-medium text-gray-700 dark:text-gray-400">{user.username}</span>
            <span className="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{user.email}</span>
            <Badge color={user.is_superadmin ? 'primary' : 'gray'} className="mt-2">
              {user.is_superadmin ? 'Superadmin' : 'Staff'}
            </Badge>
          </div>

          <Link
            href={route('logout')}
            method="post"
            as="button"
            className="mt-2 flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5"
          >
            <LogOut className="size-5" /> Log out
          </Link>
        </div>
      )}
    </ClickOutside>
  );
}
```

Delete the reference's `HeaderProfile.jsx`, `DropdownProfile.jsx` and `ButtonToggleSidebar.jsx`. Put your logo at `resources/assets/logo.svg` (about 150x40) and a square `logo-icon.svg`.

#### 5.0.6 UI primitives

Add these small components under `resources/js/Components/`. They are the Tailwind 3 equivalents of TailAdmin's `Button`, `Badge`, `Card` and `Switch`.

```jsx
// Components/Button.jsx
import React from 'react';
import clsx from 'clsx';

const base =
  'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-[10px] text-sm font-medium transition focus:outline-none disabled:cursor-not-allowed [&_svg]:shrink-0';

const variants = {
  primary: 'bg-brand-500 text-white shadow-theme-xs hover:bg-brand-600 focus:ring-[3px] focus:ring-brand-500/20 disabled:bg-brand-200',
  outline:
    'border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 focus:ring-[3px] focus:ring-gray-300/50 disabled:text-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50',
  ghost: 'bg-transparent text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700/50',
  danger: 'bg-red-500 text-white shadow-theme-xs hover:bg-red-600 focus:ring-[3px] focus:ring-red-500/20 disabled:bg-red-200',
};

const sizes = {
  sm: 'h-9 rounded-lg px-4 py-2',
  md: 'h-10 px-4 py-2.5',
  lg: 'h-11 px-5 py-3',
  icon: 'size-10',
  'icon-sm': 'size-9 rounded-lg',
};

export default function Button({ as: Tag = 'button', variant = 'primary', size = 'md', className, ...props }) {
  return <Tag className={clsx(base, variants[variant], sizes[size], className)} {...props} />;
}
```

Use it with Inertia links through `as`: `<Button as={Link} href={route('cms.articles.create')}>Create</Button>`.

```jsx
// Components/Badge.jsx
import React from 'react';
import clsx from 'clsx';

const colors = {
  primary: 'bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400',
  success: 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
  error: 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
  warning: 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400',
  info: 'bg-sky-50 text-sky-500 dark:bg-sky-500/15 dark:text-sky-500',
  gray: 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-white/80',
};

export default function Badge({ color = 'primary', className, children }) {
  return (
    <span className={clsx('inline-flex h-6 w-fit items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-0.5 text-sm font-medium', colors[color], className)}>
      {children}
    </span>
  );
}
```

```jsx
// Components/Switch.jsx
import React from 'react';
import clsx from 'clsx';

export default function Switch({ checked, onChange, disabled = false, label }) {
  return (
    <button
      type="button"
      role="switch"
      aria-checked={checked}
      aria-label={label}
      disabled={disabled}
      onClick={() => onChange(!checked)}
      className={clsx(
        'relative inline-flex h-6 w-[52px] shrink-0 items-center rounded-full p-0.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/20 disabled:cursor-not-allowed disabled:opacity-60',
        checked ? 'bg-brand-500 hover:bg-brand-600' : 'bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600',
      )}
    >
      <span
        className={clsx(
          'pointer-events-none block h-5 w-[30px] rounded-full bg-white shadow-theme-sm transition-transform duration-150 ease-linear',
          checked ? 'translate-x-[18px]' : 'translate-x-0',
        )}
      />
    </button>
  );
}
```

Cards use the `content-box` class (5.0.4). Metric cards:

```jsx
// Components/MetricCard.jsx
import React from 'react';
import { ArrowDown, ArrowUp } from 'lucide-react';
import Badge from './Badge';

export default function MetricCard({ icon, title, value, change, direction = 'up' }) {
  return (
    <div className="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <div className="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90 [&>svg]:size-6">
        {icon}
      </div>

      <div className="mt-5 flex items-end justify-between">
        <div>
          <span className="text-sm text-gray-500 dark:text-gray-400">{title}</span>
          <h4 className="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{value}</h4>
        </div>

        {change && (
          <Badge color={direction === 'down' ? 'error' : 'success'}>
            {direction === 'down' ? <ArrowDown className="size-3.5" /> : <ArrowUp className="size-3.5" />}
            {change}
          </Badge>
        )}
      </div>
    </div>
  );
}
```

#### 5.0.7 Form controls, table, breadcrumb, modal

Edit the copied reference components so they use the same tokens. Each change is a class string; the props and behaviour stay identical.

| Component | Replace with |
|---|---|
| `TextInput` (enabled) | `h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-[3px] focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40` |
| `TextInput` (disabled) | add `cursor-not-allowed bg-gray-100/50 text-gray-400 shadow-none` |
| `TextInput` (error) | add `border-red-500 focus:border-red-500 focus:ring-red-500/20` when `FieldGroup` has an `error` |
| `TextArea` | the same string without `h-11`, with `min-h-[120px] py-3` |
| `Checkbox` | `size-5 rounded-md border-gray-300 text-brand-500 focus:ring-[3px] focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900` |
| `FieldGroup` label | `mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400`; error text `mt-1.5 text-xs text-red-500` |
| `SelectOption` | `import { brand } from '@/Utils/themeTokens'`; control `minHeight: 44`, `borderRadius: 10`, border `#d0d5dd`, focus border `brand[300]` with `boxShadow: '0 0 0 3px rgba(70,95,255,0.2)'`; selected option background `brand[500]`; delete the hardcoded `#ff7713` constants |
| `MyTable` | wrap in a card; `<thead>` rows `border-y border-gray-100 dark:border-gray-800`; `<th>` `py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400`; `<tbody>` `divide-y divide-gray-100 dark:divide-gray-800`; `<td>` `py-3 text-sm text-gray-500 dark:text-gray-400`; drop the zebra stripes and the red hover tint (use `hover:bg-gray-50`) |
| `Pagination` buttons | `inline-flex h-9 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300` |
| `HorizontalNav` | pill links `rounded-lg px-4 py-2 text-sm font-medium`; active `bg-brand-50 text-brand-500 dark:bg-brand-500/[0.12]`, inactive `text-gray-500 hover:bg-gray-100`; remove the inline `<style>` scrollbar block and use `no-scrollbar` |
| `Breadcrumb` | title `text-xl font-semibold text-gray-800 dark:text-white/90` and, in a `flex flex-wrap items-center justify-between gap-3` row with `mb-6`, an `ol` of links `text-sm text-gray-500 hover:text-gray-700` separated by a `ChevronRight` (`size-4`), ending in a `text-gray-800` current page |
| `Modal` | panel `rounded-3xl bg-white shadow-theme-xl dark:bg-gray-900`, overlay `bg-gray-400/50 backdrop-blur-sm`, `z-99999`. This is an approximation of TailAdmin's modal |
| `Toast` | keep `react-toastify`; use `theme: 'light'` unless dark mode is on |
| Buttons | `CreateButton` -> `<Button as={Link} href=...>`; `DeleteButton` -> `<Button variant="danger" size="icon-sm">`; `CancelButton` -> `<Button variant="outline">`; `LoadingButton` -> `<Button size="lg">` with the existing spinner; edit actions -> `<Button as={Link} variant="outline" size="icon-sm">` |

The Breadcrumb and Modal rows follow TailAdmin's conventions but were not copied from its source; compare them with the demo.

#### 5.0.8 Legacy class mapping

If you copy reference components unchanged, the aliases in `cms.css` keep them working. Find every legacy class in use and migrate them to utilities over time:

```bash
grep -rnoE "content-box|gradient--[a-z]+|btn--[a-z-]+|cms--[a-z-]+|cms-[a-z_-]+|app__[a-z]+|dropdown__[a-z-]+|breadcrumb__[a-z]+|table--[a-z]+" resources/js | sort | uniq -c | sort -rn
```

| Legacy class (reference) | TailAdmin equivalent |
|---|---|
| `content-box` | card: `rounded-2xl border border-gray-200 bg-white p-5 md:p-6` |
| `btn gradient--primary` | `<Button>` primary |
| `btn gradient--red` | `<Button variant="danger">` |
| `btn gradient--orange` (edit) | `<Button variant="outline">` with a pencil icon |
| `btn gradient--gray` (cancel) | `<Button variant="outline">` |
| `btn--loader` | `<Button size="lg">` |
| `cms--title`, `cms--sub-heading` | `text-xl font-semibold`, `text-lg font-semibold` |
| `app`, `app__sidebar`, `app__content`, `app__header`, `cms-sidebar__*`, `cms-nav__*`, `cms-header__*` | removed: the shell in 5.0.5 uses utilities |
| `dropdown__wrapper`, `dropdown__log-out` | `UserDropdown` markup |
| `breadcrumb__list`, `breadcrumb__link` | `Breadcrumb` row |
| `table` | table classes in 5.0.7 |

#### 5.0.9 Tailwind 4 to Tailwind 3 translation

TailAdmin's source is Tailwind 4. When you copy a class string from it (or from a newer TailAdmin release), translate it:

| TailAdmin (Tailwind 4) | This playbook (Tailwind 3) |
|---|---|
| `bg-white/3`, `bg-brand-500/12` | `bg-white/[0.03]`, `bg-brand-500/[0.12]` |
| `ring-3` | `ring-[3px]` |
| `h-5.5`, `w-37.5`, `w-65` | `h-[22px]`, `w-[150px]`, `w-[260px]` |
| `w-(--sidebar-width)` | `w-[290px]` (or `w-[90px]` collapsed) |
| `max-w-(--breakpoint-2xl)` | `max-w-screen-2xl` |
| `inset-s-0`, `inset-e-10` | `start-0`, `end-10` |
| `outline-hidden` | `focus:outline-none` |
| `p-0!` (important suffix) | `!p-0` |
| `shadow-theme-xs`, `text-title-sm` | the same, defined in `tailwind.config.js` (5.0.3) |
| `@theme { ... }` | `theme.extend` in `tailwind.config.js` |
| `@utility menu-item { ... }` | `.menu-item { ... }` inside `@layer components` |
| `@custom-variant dark (&:is(.dark *))` | `darkMode: 'class'` |
| `@import "tailwindcss"` | the three `@tailwind` directives |

If the new site is later moved to Tailwind 4 (React 19 and Vite 8 follow separately), the TailAdmin class strings can be pasted unchanged and `tailwind.config.js` becomes the `@theme` block from TailAdmin's `index.css`.

#### 5.0.10 Dashboard page

TailAdmin's dashboard is a 12-column grid of metric cards followed by cards with a table. The reference CMS dashboard is an empty welcome screen, so give it real content. Counts are shown only for modules the user may view.

```php
// app/Http/Controllers/Admin/DashboardController.php
public function index(Request $request): Response
{
    $user = $request->user();

    return Inertia::render('Dashboard', [
        'stats' => [
            'articles' => $user->can('articles.view') ? [
                'total' => Article::count(),
                'published' => Article::where('status', 'published')->count(),
                'draft' => Article::where('status', 'draft')->count(),
            ] : null,
            'faqs' => $user->can('faqs.view') ? Faq::count() : null,
            'submissions' => $user->can('submissions.view') ? Submission::count() : null,
        ],
        'recentArticles' => $user->can('articles.view')
            ? ArticleListResource::collection(Article::with('category', 'media')->latest()->limit(5)->get())
            : [],
    ]);
}
```

```jsx
// resources/js/Pages/Dashboard.jsx
import React from 'react';
import { Link } from '@inertiajs/react';
import { ClipboardList, FileText, MessagesSquare } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import MetricCard from '@/Components/MetricCard';
import Badge from '@/Components/Badge';
import Button from '@/Components/Button';

function Dashboard({ stats, recentArticles }) {
  const rows = recentArticles.data ?? recentArticles;

  return (
    <>
      <Breadcrumb title="Dashboard" pageName="Dashboard" />

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-3">
        {stats.articles && <MetricCard icon={<FileText />} title="Articles" value={stats.articles.total} change={`${stats.articles.published} published`} />}
        {stats.faqs !== null && <MetricCard icon={<MessagesSquare />} title="FAQs" value={stats.faqs} />}
        {stats.submissions !== null && <MetricCard icon={<ClipboardList />} title="Submissions" value={stats.submissions} />}
      </div>

      {rows.length > 0 && (
        <div className="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pb-3 pt-4 sm:px-6 md:mt-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <div className="mb-4 flex items-center justify-between">
            <h3 className="text-lg font-semibold text-gray-800 dark:text-white/90">Recent articles</h3>
            <Button as={Link} href={route('cms.articles.index')} variant="outline" size="sm">See all</Button>
          </div>

          <div className="max-w-full overflow-x-auto">
            <table className="min-w-full">
              <thead className="border-y border-gray-100 dark:border-gray-800">
                <tr>
                  {['Title', 'Category', 'Status'].map((h) => (
                    <th key={h} className="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">{h}</th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                {rows.map((a) => (
                  <tr key={a.id}>
                    <td className="py-3 text-sm font-medium text-gray-800 dark:text-white/90">{a.title.en}</td>
                    <td className="py-3 text-sm text-gray-500 dark:text-gray-400">{a.category ?? '-'}</td>
                    <td className="py-3">
                      <Badge color={a.status === 'published' ? 'success' : 'warning'}>{a.status}</Badge>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </>
  );
}

Dashboard.layout = (page) => <DashboardLayout title="Dashboard" children={page} />;

export default Dashboard;
```

(`ArticleListResource` returns `title` as the `{en, id}` array and `category` as a plain string in the current locale. Import `Article`, `Faq`, `Submission`, `ArticleListResource` and `Request` in the controller.)

**Done when:** the dashboard, an article list and the users list are visually consistent with the TailAdmin demo: same sidebar width and active colour, same card radius and borders, the same table header treatment, and the collapse, hover-expand, mobile drawer and dark mode all work.

### 5.1 Bootstrap

`resources/js/app.jsx` (Inertia 2 API: `router.on` returns an unsubscribe function; there is no `router.off`):

```jsx
import './bootstrap';
import '../css/cms.css';

import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { LoadingProvider } from './Context/LoadingContext';

const appName = import.meta.env.VITE_APP_NAME || '{{APP_NAME}}';

createInertiaApp({
  title: (title) => `CMS - ${title} | ${appName}`,
  resolve: (name) => resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
  setup({ el, App, props }) {
    const Root = () => {
      const [isLoading, setIsLoading] = useState(false);

      useEffect(() => {
        const offStart = router.on('start', () => setIsLoading(true));
        const offFinish = router.on('finish', () => setIsLoading(false));

        return () => {
          offStart();
          offFinish();
        };
      }, []);

      return (
        <LoadingProvider value={{ loading: isLoading, setLoading: setIsLoading }}>
          <App {...props} />
        </LoadingProvider>
      );
    };

    createRoot(el).render(<Root />);
  },
  progress: false,
});
```

The reference also stores `appVersion` in `localStorage` and shows a "new version" dialog when it differs (`Components/VersionMissmatch.jsx`). Copy it if you deploy often; use a project-specific storage key (`{{STORAGE_PREFIX}}.appVersion`).

`resources/js/bootstrap.js` sets `window.axios` with `X-Requested-With`. `resources/css/cms.css` (section 5.0.4) holds the Tailwind directives and the TailAdmin component classes; import it at the top of `app.jsx` (`import '../css/cms.css';`) and list it in the `vite.config.js` `input`.

### 5.2 Layouts

- `Layouts/DashboardLayout.jsx` (full code in 5.0.5): `SidebarProvider` wraps a shell with `<Head title>`, `ToastWrapper`, a `LoaderScreen` while `loading`, the fixed `Sidebar`, and a content column (`xl:ml-[290px]` expanded, `xl:ml-[90px]` collapsed) holding the sticky `Header` and a `max-w-screen-2xl p-4 md:p-6` main area. It turns `flash['toast-success']` / `flash['toast-error']` into toasts in a `useEffect([flash])`.
- `Layouts/GuestLayout.jsx`: centred card with a heading, description and a back-to-website link; used by login.
- Pages attach their layout with the static pattern: `Page.layout = (page) => <DashboardLayout title="Articles" children={page} />;`.

### 5.3 Data-driven sidebar with permission filtering

Replace the hardcoded `NavMenu` with a list, so access control is one filter.

```jsx
// resources/js/Components/Sidebar/Nav/NavMenu.jsx
import { usePage } from '@inertiajs/react';
import { ClipboardList, LayoutDashboard, MessagesSquare, MoreHorizontal, Newspaper, Tags, Users } from 'lucide-react';
import NavLink from './NavLink';
import usePermission from '@/Hook/usePermission';

const items = [
  { text: 'Dashboard', name: 'dashboard', route: 'cms.dashboard', icon: LayoutDashboard, permission: 'dashboard.view', segment: null },
  { text: 'Article', name: 'article', route: 'cms.articles.index', icon: Newspaper, permission: 'articles.view', segment: 'articles' },
  { text: 'Category & Tags', name: 'category', route: 'cms.categories.index', icon: Tags, permission: 'categories.view', segment: 'categories' },
  { text: 'FAQ', name: 'faq', route: 'cms.faqs.index', params: { category: 'all' }, icon: MessagesSquare, permission: 'faqs.view', segment: 'faqs' },
  { text: 'Submissions', name: 'submission', route: 'cms.submissions.index', icon: ClipboardList, permission: 'submissions.view', segment: 'submissions' },
  { text: 'Users', name: 'user', route: 'cms.users.index', icon: Users, superadminOnly: true, segment: 'users' },
];

const groups = [
  { label: 'Menu', names: ['dashboard', 'article', 'category', 'faq', 'submission'] },
  { label: 'Admin', names: ['user'] },
];

export default function NavMenu({ show = true }) {
  const { url } = usePage();
  const { can, isSuperadmin } = usePermission();
  const parts = url.split('?')[0].split('/');

  const visible = items.filter((i) => (i.superadminOnly ? isSuperadmin : can(i.permission)));

  return (
    <nav className="mb-6">
      <div className="flex flex-col gap-4">
        {groups.map((group) => {
          const entries = visible.filter((i) => group.names.includes(i.name));

          if (entries.length === 0) {
            return null;
          }

          return (
            <div key={group.label}>
              <h2 className={`mb-4 flex text-xs uppercase leading-5 text-gray-400 ${show ? 'justify-start' : 'xl:justify-center'}`}>
                {show ? group.label : <MoreHorizontal className="size-5" />}
              </h2>

              <ul className="flex flex-col gap-1">
                {entries.map(({ text, name, route: r, params, icon: Icon, segment }) => (
                  <NavLink
                    key={name}
                    link={route(r, params)}
                    icon={<Icon className="size-6" />}
                    text={text}
                    show={show}
                    active={segment === null ? parts[1] === 'cms' && parts.length === 2 : parts[2] === segment}
                  />
                ))}
              </ul>
            </div>
          );
        })}
      </div>
    </nav>
  );
}
```

Add `MoreHorizontal` to the `lucide-react` import. A group with no visible items is not rendered, so a non-superadmin never sees an empty "Admin" heading. `NavLink`, `Sidebar` and `Header` are the TailAdmin-style versions from 5.0.5 (the reference's `NavGroup`, `HeaderProfile` and `DropdownProfile` are deleted). Remove the reference's hardcoded "report a bug" link, or point it at `{{SUPPORT_URL}}`.

### 5.4 Permission helpers

```jsx
// resources/js/Hook/usePermission.js
import { usePage } from '@inertiajs/react';

export default function usePermission() {
  const user = usePage().props.auth.user;

  const isSuperadmin = Boolean(user?.is_superadmin);
  const can = (slug) => isSuperadmin || Boolean(user?.permissions?.includes(slug));

  return { can, isSuperadmin };
}
```

```jsx
// resources/js/Components/Can.jsx
import usePermission from '@/Hook/usePermission';

export default function Can({ permission, superadmin = false, fallback = null, children }) {
  const { can, isSuperadmin } = usePermission();
  const allowed = superadmin ? isSuperadmin : can(permission);

  return allowed ? children : fallback;
}
```

Wrap every action button that has a matching permission:

```jsx
<Can permission="articles.create"><CreateButton routeName="cms.articles.create" /></Can>

<Can permission="articles.edit"><Button as={Link} href={route('cms.articles.edit', id)} variant="outline" size="icon-sm"><Pencil className="size-4" /></Button></Can>
<Can permission="articles.delete"><DeleteButton id={id} name={title} routeName="cms.articles.destroy" /></Can>
```

This hides controls only. The server still returns 403 if someone crafts the request.

Add `Pages/Errors/Forbidden.jsx`: inside `DashboardLayout`, a centred `content-box` (`py-16 text-center`) with a `ShieldOff` icon in a 48px `rounded-xl bg-gray-100` tile, a `text-title-lg font-bold` heading "No access", the line "You do not have permission to view this page", and `<Button as={Link} href={route('cms.dashboard')}>Back to dashboard</Button>`.

### 5.5 Core reusable components (copy, then restyle with 5.0.7)

The behaviour and props below are copied unchanged from the reference. Only their class strings change to the TailAdmin tokens (5.0.7), and the buttons are rebuilt on the new `Button` primitive (5.0.6).

| Component | Role | Key props |
|---|---|---|
| `Breadcrumb` | Page title plus trail | `title`, `pageName`, `prevPage=[{link,text}]` |
| `HorizontalNav` | Pill tabs driven by a query param | `navItems=[{name,route,icon}]`, `currentView` |
| `SearchInput` | Controlled search box | `value`, `onChange`, `widthSearch` |
| `SelectOption` | `react-select` wrapper with theme colours | all `react-select` props; read colours from theme tokens, not hex literals |
| `FieldGroup` | Label, error, optional character counter | `label`, `name`, `error`, `isPrimary`, `maxLength`, `valueLength` |
| `TextInput`, `TextArea`, `Checkbox`, `FileInput`, `DateTimePicker` | Form controls | standard input props |
| `RichTextEditor` | `react-quill` with a "view HTML" toggle | `label`, `name`, `value`, `onChange`, `error` |
| `MyTable` | Column-config table | `data`, `columns=[{key,label,render,classHead,classBody,sortable}]`, `from` |
| `Pagination` | Server pagination footer | `total`, `firstIndex`, `lastIndex`, `currentPage`, `lastPage`, `onPageChange` |
| `Modal` (+`ModalHeader/Body/Footer`) | Dialog shell | `show`, `onClose`, `maxWidth` |
| `CreateButton`, `ActionButton`, `LoadingButton`, `CancelButton`, `DeleteButton` | Buttons; `DeleteButton` confirms with `ConfirmDelete`, then `router.delete(route(routeName, id))` | see source |
| `ConfirmDelete` | `sweetalert2` confirm, resolves to a boolean | `name` |
| `Toast` | `ToastContent.success/error`, `ToastWrapper` | message |
| `ExpandableSection` | Collapsible card | `title` |

### 5.6 Hooks and utils

`useIndexFilter` keeps list filters in the URL, which makes every list page shareable and refresh-safe:

```js
const { filters, search, handleSearchChange, handlePageChange, setFilters } = useIndexFilter({
  routeName: 'cms.articles.index',
  defaultFilters: { category: 'all', status: 'all' },
});
```

It parses `window.location.search`, drops empty values and `page=1`, and calls `router.get(route(routeName), filters, { replace: true, preserveScroll: true, preserveState: true })`. `useSelectChange(data, setData)` returns `handleSelectChange(field, option, extra, isMulti)` that sets `field` to the value and `fieldSelected` to the option object (used to prefill `react-select`). `SubmitInertiaForm(event, { method, routeName, resource, post, patch })` prevents default, builds the URL (`route(routeName, resource)` for patch), and toasts "Oops, something went wrong!" on `onError`.

Fix the breadcrumb helper so it never references a route that does not exist:

```js
const dashboardCrumb = { link: route('cms.dashboard'), text: 'Dashboard' };

export const dynamicBreadcrumb = (routeName, pageName) => [dashboardCrumb, { link: route(routeName), text: pageName }];

export const crumbs = (section) => [dashboardCrumb, { link: '#', text: section }];
```

### 5.7 Page recipes

**List page** (Articles, FAQs): `Breadcrumb`, then a `content-box` with `SearchInput` and `CreateButton` (wrapped in `Can`), optional `HorizontalNav` for category tabs, a status `SelectOption`, a wrapper component mapping rows to cards or a `MyTable`, then `Pagination` fed by `resource.meta`. Always read `const { total, from, to, current_page, last_page } = items.meta`.

**Create/Edit page**: `Create.jsx` passes `initialValues`, `method="post"`, `routeName="cms.<module>.store"` to a shared `<Module>Form`; `Edit.jsx` passes the resource payload, `method="patch"` and the model. The form:

- `useForm({ ...initialValues })`, an `en`/`id` language toggle (two buttons switching which locale fields render), and translatable values stored as `data.title = { en, id }`.
- Select fields use `useSelectChange`; strip every `*Selected` key before submitting.
- The article form submits with `forceFormData: true` and `transform: () => cleanedData`, always to the POST route (`cms.articles.update-post`) because of the file field. The cover input shows a preview with `FileReader`, a remove button, and the note "PNG, JPG, GIF up to 1MB".
- Normalise `published_at` to `YYYY-MM-DD HH:mm:ss` before sending.

**Modal CRUD** (Categories and Tags): one `Modal` with a `type` prop (`category` or `tag`); `useForm` with `{ type, name: {en, id}, cat_desc: {en, id} }`; `post` to `cms.categories.store`, or `put` to `cms.categories.update`; `onSuccess` resets and closes. Lists use `ExpandableSection` and `MyTable`.

**Read-only list/detail** (Submissions): `MyTable` with a column config file (`assessmentColumn.jsx` in the reference): index, name, contact link, computed fields, and an "eye" link to the show page.

**FAQ categories** come from the server so there is one list: share them in the controller (`'faqCategories' => config('cms.faq_categories')`) and build the select options and the `HorizontalNav` from that prop, instead of the hardcoded `StaticSelectOption.js` arrays.

### 5.8 Users and Permissions UI

**Pages**

- `Pages/User/Index.jsx`: `Breadcrumb`, then one `content-box` card holding `SearchInput`, a status `SelectOption` (all, active, inactive), a primary `Button` to `cms.users.create`, and a `MyTable` (TailAdmin table style, 5.0.7) with columns: username (with the 40px initials avatar from `UserDropdown`), email, role `Badge` (`primary` for Superadmin, `gray` for Staff), permissions count, an active `Switch`, and actions (outline icon `Button` to edit, `DeleteButton` with `routeName="cms.users.destroy"`), then `Pagination`.
- The active `Switch` calls `router.patch(route('cms.users.toggle-active', id), {}, { preserveScroll: true })`. Show a status `Badge` (`success` Active / `error` Inactive) next to it on small screens.
- `Pages/User/Create.jsx` and `Pages/User/Edit.jsx` render `component/UserForm.jsx` with two tabs.

**UserForm**

```jsx
// resources/js/Pages/User/component/UserForm.jsx
import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import FieldGroup from '@/Components/Form/FieldGroup';
import TextInput from '@/Components/Form/TextInput';
import Checkbox from '@/Components/Form/Checkbox';
import CancelButton from '@/Components/Button/CancelButton';
import LoadingButton from '@/Components/Button/LoadingButton';
import PermissionMatrix from './PermissionMatrix';
import SubmitInertiaForm from '@/Utils/SubmitInertiaForm';

export default function UserForm({ method, routeName, user = null, initialValues, permissionGroups }) {
  const [tab, setTab] = useState('account');
  const { data, setData, post, patch, errors, processing } = useForm(initialValues);

  const submit = (e) =>
    SubmitInertiaForm(e, { method, routeName, resource: user, post, patch });

  return (
    <form onSubmit={submit} className="w-full">
      <div className="mb-6 flex gap-1 rounded-lg bg-gray-100 p-0.5 dark:bg-gray-900 sm:w-fit">
        {['account', 'permissions'].map((key) => (
          <button
            key={key}
            type="button"
            onClick={() => setTab(key)}
            className={`rounded-md px-4 py-2 text-sm font-medium transition ${
              tab === key
                ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-800 dark:text-white'
                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'
            }`}
          >
            {key === 'account' ? 'Account' : 'Permissions'}
          </button>
        ))}
      </div>

      {tab === 'account' && (
        <>
          <FieldGroup label="Username" name="username" error={errors.username} isPrimary>
            <TextInput id="username" className="mt-1 block w-full" value={data.username} onChange={(e) => setData('username', e.target.value)} />
          </FieldGroup>

          <FieldGroup label="Email" name="email" error={errors.email} isPrimary>
            <TextInput id="email" type="email" className="mt-1 block w-full" value={data.email} onChange={(e) => setData('email', e.target.value)} />
          </FieldGroup>

          <FieldGroup label={user ? 'New password (optional)' : 'Password'} name="password" error={errors.password} isPrimary={!user}>
            <TextInput id="password" type="password" className="mt-1 block w-full" value={data.password} onChange={(e) => setData('password', e.target.value)} />
          </FieldGroup>

          <FieldGroup label="Confirm password" name="password_confirmation" error={errors.password_confirmation}>
            <TextInput id="password_confirmation" type="password" className="mt-1 block w-full" value={data.password_confirmation} onChange={(e) => setData('password_confirmation', e.target.value)} />
          </FieldGroup>

          <label className="flex items-center gap-2 mt-4">
            <Checkbox checked={data.is_active} onChange={(e) => setData('is_active', e.target.checked)} />
            <span className="text-sm font-medium text-gray-700 dark:text-gray-400">Active (can log in)</span>
          </label>

          <label className="flex items-center gap-2 mt-3">
            <Checkbox checked={data.is_superadmin} onChange={(e) => setData('is_superadmin', e.target.checked)} />
            <span className="text-sm font-medium text-gray-700 dark:text-gray-400">Superadmin (full access, ignores permissions)</span>
          </label>
        </>
      )}

      {tab === 'permissions' && (
        <PermissionMatrix
          groups={permissionGroups}
          selected={data.permissions}
          onChange={(ids) => setData('permissions', ids)}
          disabled={data.is_superadmin}
        />
      )}

      {errors.error && <p className="mt-4 text-sm text-red-500">{errors.error}</p>}

      <div className="flex items-center justify-end gap-3 mt-6">
        <CancelButton routeName="cms.users.index" />
        <LoadingButton disabled={processing}>Save</LoadingButton>
      </div>
    </form>
  );
}
```

`Create.jsx` passes `initialValues = { username: '', email: '', password: '', password_confirmation: '', is_active: true, is_superadmin: false, permissions: [] }`, `method="post"`, `routeName="cms.users.store"`. `Edit.jsx` passes `userData` (with `permissions` as an id array and `password: ''`), `method="patch"`, `routeName="cms.users.update"`, `user={userData}`.

**PermissionMatrix** (grouped by module, module-level select-all with indeterminate state, disabled for superadmins):

```jsx
// resources/js/Pages/User/component/PermissionMatrix.jsx
import React from 'react';
import Checkbox from '@/Components/Form/Checkbox';

export default function PermissionMatrix({ groups, selected, onChange, disabled = false }) {
  const toggle = (id) =>
    onChange(selected.includes(id) ? selected.filter((x) => x !== id) : [...selected, id]);

  const toggleModule = (ids, allChecked) =>
    onChange(allChecked ? selected.filter((x) => !ids.includes(x)) : [...new Set([...selected, ...ids])]);

  return (
    <div className="space-y-4">
      {disabled && (
        <p className="rounded-xl bg-amber-50 p-3 text-sm text-amber-600 dark:bg-amber-500/15 dark:text-orange-400">
          Superadmins have full access. Individual permissions are ignored.
        </p>
      )}

      {groups.map((group) => {
        const ids = group.permissions.map((p) => p.id);
        const checkedCount = ids.filter((id) => selected.includes(id)).length;
        const allChecked = checkedCount === ids.length;

        return (
          <fieldset key={group.module} className={`rounded-2xl border border-gray-200 p-4 md:p-5 dark:border-gray-800 ${disabled ? 'opacity-60' : ''}`}>
            <legend className="px-2">
              <label className="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-white/90">
                <Checkbox
                  checked={allChecked}
                  isDisabled={disabled}
                  ref={(el) => el && (el.indeterminate = checkedCount > 0 && !allChecked)}
                  onChange={() => toggleModule(ids, allChecked)}
                />
                {group.label}
              </label>
            </legend>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
              {group.permissions.map((permission) => (
                <label key={permission.id} className="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-400">
                  <Checkbox
                    checked={selected.includes(permission.id)}
                    isDisabled={disabled}
                    onChange={() => toggle(permission.id)}
                  />
                  <span>{permission.label}</span>
                  <code className="text-xs text-gray-400">{permission.slug}</code>
                </label>
              ))}
            </div>
          </fieldset>
        );
      })}
    </div>
  );
}
```

The `Checkbox` component must forward its ref for the indeterminate state. Wrap it with `React.forwardRef` when you copy it:

```jsx
const Checkbox = React.forwardRef(function Checkbox({ className = '', isDisabled = false, ...props }, ref) {
  return <input {...props} ref={ref} type="checkbox" disabled={isDisabled} className={`rounded border-gray-300 text-primary shadow-sm focus:ring-primary ${isDisabled ? 'cursor-not-allowed' : 'cursor-pointer'} ${className}`} />;
});
export default Checkbox;
```

The matrix works on **permission ids**, the same values `SyncPermissionsRequest` validates and `UserService::syncPermissions` syncs.

**Standalone sync from the list page** (optional): a "Permissions" action can open a `Modal` with `PermissionMatrix` and `router.put(route('cms.users.permissions.sync', id), { permissions })`.

**Done when:** a superadmin can create a user, tick modules in the matrix, save, and the user's sidebar shows exactly those modules.

## 6. Verification and testing checklist

### 6.1 Test setup

- Run tests on in-memory SQLite only. In `phpunit.xml` set `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` with `force="true"`, and make the test base refuse to boot on any other connection:

```php
// tests/CreatesApplication.php, after bootstrap
if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
    throw new \RuntimeException('Tests must run on the in-memory SQLite database.');
}
```

- `RefreshDatabase` runs `migrate:fresh`; without this guard a test run can wipe a development database.
- Seed in `setUp()`: `$this->seed(PermissionSeeder::class);`.

### 6.2 Automated tests to write

```php
public function test_superadmin_bypasses_permissions(): void
{
    $admin = User::factory()->superadmin()->create();

    $this->actingAs($admin)->get(route('cms.articles.index'))->assertOk();
    $this->actingAs($admin)->get(route('cms.users.index'))->assertOk();
}

public function test_user_without_permission_gets_403(): void
{
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('cms.articles.index'))->assertForbidden();
}

public function test_user_with_permission_gets_200_but_not_other_modules(): void
{
    $user = User::factory()->withPermissions(['articles.view'])->create();

    $this->actingAs($user)->get(route('cms.articles.index'))->assertOk();
    $this->actingAs($user)->get(route('cms.faqs.index'))->assertForbidden();
    $this->actingAs($user)->get(route('cms.articles.create'))->assertForbidden();
}

public function test_non_superadmin_cannot_reach_user_management(): void
{
    $user = User::factory()->withPermissions(['articles.view'])->create();

    $this->actingAs($user)->get(route('cms.users.index'))->assertForbidden();
}

public function test_inactive_user_cannot_log_in(): void
{
    $user = User::factory()->inactive()->create(['password' => 'secret-pass']);

    $this->post('/login', ['username' => $user->username, 'password' => 'secret-pass'])
        ->assertSessionHasErrors('username');
    $this->assertGuest();
}

public function test_deactivated_session_is_logged_out(): void
{
    $user = User::factory()->superadmin()->create();
    $this->actingAs($user);
    $user->forceFill(['is_active' => false])->save();

    $this->get(route('cms.dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
}

public function test_sync_permissions_assigns_and_revokes(): void
{
    $admin = User::factory()->superadmin()->create();
    $user = User::factory()->create();
    $ids = Permission::whereIn('slug', ['articles.view', 'articles.edit'])->pluck('id')->all();

    $this->actingAs($admin)->put(route('cms.users.permissions.sync', $user), ['permissions' => $ids])->assertRedirect();
    $this->assertEqualsCanonicalizing(['articles.view', 'articles.edit'], $user->fresh()->permissionSlugs());

    $this->actingAs($admin)->put(route('cms.users.permissions.sync', $user), ['permissions' => [$ids[0]]])->assertRedirect();
    $this->assertSame(['articles.view'], $user->fresh()->permissionSlugs());
}

public function test_last_superadmin_is_protected(): void
{
    $admin = User::factory()->superadmin()->create();

    $this->actingAs($admin)->delete(route('cms.users.destroy', $admin))->assertSessionHasErrors('error');
    $this->actingAs($admin)->patch(route('cms.users.toggle-active', $admin))->assertSessionHasErrors('error');
    $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_active' => true]);
}

public function test_deleting_a_user_removes_pivot_rows(): void
{
    $admin = User::factory()->superadmin()->create();
    $user = User::factory()->withPermissions(['faqs.view'])->create();

    $this->actingAs($admin)->delete(route('cms.users.destroy', $user));

    $this->assertDatabaseMissing('permission_user', ['user_id' => $user->id]);
}

public function test_seeders_are_idempotent(): void
{
    $this->seed(PermissionSeeder::class);
    $count = Permission::count();
    $this->seed(PermissionSeeder::class);

    $this->assertSame($count, Permission::count());
}

public function test_every_cms_route_is_guarded(): void
{
    $allowlist = ['cms.dashboard'];

    foreach (Route::getRoutes() as $route) {
        if (! str_starts_with($route->getName() ?? '', 'cms.')) {
            continue;
        }

        $guards = collect($route->gatherMiddleware())->filter(fn ($m) => is_string($m) && (str_starts_with($m, 'can:') || $m === 'superadmin'));

        $this->assertTrue(
            $guards->isNotEmpty() || in_array($route->getName(), $allowlist, true),
            "Route {$route->getName()} has no permission middleware."
        );
    }
}
```

The route-audit test is the safety net: any new CMS route added without a `can:` or `superadmin` guard fails the suite. If your Laravel version does not include controller middleware in `gatherMiddleware()`, confirm with `php artisan route:list --path=cms -v` and adjust the test to use `$route->controllerMiddleware()`.

### 6.3 Manual checklist

- [ ] **Auth:** login with the seeded superadmin; wrong password shows an error; five wrong attempts are rate-limited; an inactive account is refused with the deactivated message; logout returns to the public site.
- [ ] **Sidebar:** a superadmin sees every item including Users; a user with only `articles.view` sees only Dashboard (if granted) and Article.
- [ ] **Buttons:** without `articles.create` the Create button is hidden; without `articles.delete` the Delete button is hidden; typing the URL directly shows the Forbidden page.
- [ ] **Matrix:** ticking a module selects all its abilities; partial selection shows the indeterminate state; the superadmin checkbox disables the matrix; saving, then reopening the user shows the same ticks.
- [ ] **Users:** create, edit (password optional), toggle active, delete; cannot delete yourself; cannot remove the last active superadmin.
- [ ] **Articles:** create with a cover image under 1 MB; an oversized or non-image file shows the validation message; the edit form replaces the cover and the old file is gone from `storage/app/public`; conversions (`thumb`, `medium`, ...) exist; tags and FAQ links save and reload.
- [ ] **Translatable fields:** both language tabs save; the list shows the English title; search matches either language.
- [ ] **Categories and Tags:** create, edit, delete from the modal; deleting a category leaves its articles with no category.
- [ ] **FAQs:** the category list matches `config/cms.php`; an invalid category is rejected by the server.
- [ ] **Toasts:** a success toast after every write; an error toast on validation failure.
- [ ] **Visual match (compare with the TailAdmin demo):** sidebar 290px with grouped uppercase labels; active item is a pale-blue pill with a blue icon; header is white with a bottom border and the toggle, theme button and avatar; cards have 16px radius and a thin grey border with no heavy shadow; table headers are small grey text between two hairlines; primary buttons are solid `#465fff`; inputs are 44px tall with a soft blue focus ring.
- [ ] **Sidebar behaviour:** the toggle collapses to a 90px icon rail and the state survives a reload; hovering the collapsed rail expands it temporarily; Ctrl/Cmd+B toggles it; below 1280px it becomes an off-canvas drawer with an overlay that closes on navigation.
- [ ] **Dark mode:** the header toggle switches the whole panel (sidebar, cards, tables, inputs, badges, the permission matrix) and the choice survives a reload with no white flash.
- [ ] **Responsive:** at 375px (`2xsm`) the header, list pages, the user form tabs and the permission matrix have no horizontal page scroll (tables scroll inside their card).
- [ ] **Browser console:** no React or Inertia errors on any page.

### 6.4 Commands

```bash
php artisan migrate --seed
php artisan test
php artisan route:list --path=cms
npm run build
vendor/bin/pint --test
```

### 6.5 Troubleshooting

| Symptom | Cause and fix |
|---|---|
| 500 on a CMS page, "Unable to locate file in Vite manifest: resources/js/Pages/X.jsx" | The page component does not exist or the build is stale. Create the page, then `npm run build` (or restart `npm run dev`) |
| `Ziggy error: route 'cms.x' is not in the route list` | New route not visible to the client. Reload; if you cached routes, run `php artisan route:clear` |
| Images 404 | Missing `php artisan storage:link` |
| Cover upload fails silently on edit | The edit form posted with `PATCH` instead of the `articles.update-post` route |
| New permission does not show in the matrix | Add it to `config/cms.php`, then run `php artisan db:seed --class=PermissionSeeder` |
| Superadmin sees 403 | The account is inactive; `Gate::before` denies inactive users |
| Page loads with no styles | A stale `public/hot` file while serving built assets; delete it |
| A class copied from TailAdmin does nothing (`bg-white/3`, `ring-3`, `w-(--x)`, `inset-s-0`) | It is Tailwind 4 syntax. Translate it with the table in 5.0.9 |
| `bg-brand-500` or `shadow-theme-xs` is not generated | The file is not in `tailwind.config.js` `content`, or `themeTokens.js` was not imported. Rebuild after changing the config |
| Breakpoint classes like `2xsm:` or `xl:` behave oddly | `theme.screens` must list every breakpoint in ascending order (5.0.3) |
| Dark mode flashes white on load | The inline theme script from 5.0.2 is missing from `app.blade.php` |
| Sidebar content shifts when hovering the collapsed rail | The content column must use `expanded`, not `showContent`, for its margin (5.0.5) |

## Appendix A. Defects in the reference project (do not replicate)

| # | Defect | Fix in this playbook |
|---|---|---|
| 1 | `IsAdmin` middleware reads `is_admin`, a column that does not exist | Replaced by `superadmin` middleware and `is_superadmin` (3.5) |
| 2 | A route maps `cms.faqs.category` to a controller method that does not exist, and collides with `faqs/{faq}` | Route removed; category filtering uses `?category=` on the index (4.1, 5.7) |
| 3 | `User::$fillable` lists `name`; the table has `username`. The factory also uses `name` | `username` everywhere (3.2) |
| 4 | `destroy(FAQ $faq)` type-hint differs in case from `Faq` | Use the exact class name; the file name must match the class for PSR-4 on Linux |
| 5 | `dynamicBreadcrumb` calls `route('dashboard')`, which does not exist | Use `cms.dashboard` (5.6) |
| 6 | Breeze auth routes (register, forgot and reset password) are registered without React pages; they return 500 and leave open registration | Only login and logout are kept (3.6) |
| 7 | `FormRequest::authorize()` always returns `true`; one controller mass-assigns `$request->all()` | Permission-aware `authorize()`, and only `validated()` data (4.2) |
| 8 | The user seeder hashes `env('ADMIN_PASSWORD')`, which breaks silently when unset | `config('cms.superadmin.*')` and a loud failure (3.3) |
| 9 | FAQ category list duplicated in a request, a model and a JS file | One list in `config/cms.php`, shared as a prop (3.1, 5.7) |
| 10 | Search trait uses MySQL-only `JSON_EXTRACT` | JSON path `column->locale` (4.6) |
| 11 | Select highlight colour hardcoded as a hex value in `SelectOption` (and out of sync with the real theme colour) | One `themeTokens.js` read by both Tailwind and `SelectOption` (5.0.3, 5.0.7) |
| 12 | `auth.user` shares the whole user model | Safe DTO (3.7) |
| 13 | Tests use a factory that does not match the schema; a baseline test run can wipe a dev database | Fixed factory and the in-memory guard (3.2, 6.1) |

## Appendix B. Brand abstraction tokens

Replace every token before the first commit.

| Token | Where it appears | Example value |
|---|---|---|
| `{{APP_NAME}}` | `.env` `APP_NAME`, `VITE_APP_NAME`, page titles, login heading | Your company name |
| `{{BRAND_SHORT}}` | Sidebar logo text (desktop and mobile variants) | Short wordmark |
| `{{ADMIN_EMAIL}}` | `.env` `CMS_SUPERADMIN_EMAIL` | admin@yourdomain.com |
| `{{THEME_PRIMARY}}` | The `brand` ramp in `resources/js/Utils/themeTokens.js` (50 to 950). The TailAdmin default is `#465fff` at 500. To re-brand, replace the ramp only; every component reads it through `brand-*` utilities. Keep 500/600 dark enough for white text (4.5:1) | TailAdmin blue, or your brand colour |
| `{{THEME_FONT}}` | `fontFamily.outfit` in `tailwind.config.js` and the Google Fonts link in `app.blade.php` | Outfit (TailAdmin default) |
| `{{STORAGE_PREFIX}}` | `localStorage` keys: sidebar state and app version | `acme-cms` |
| `{{SUPPORT_URL}}` | Optional "report an issue" link in the sidebar | ticket system URL, or remove |
| Logo files | `resources/assets/logo.svg` (about 150x40, shown when the sidebar is expanded) and `resources/assets/logo-icon.svg` (square, collapsed rail), imported by `Sidebar.jsx`. For dark mode use a logo with enough contrast on `gray-900`, or add a second `logo-dark.svg` and switch it with `dark:hidden` / `hidden dark:block` | your logo |
| Footer text | Sidebar copyright and version line | company name and year |
| Seed content | Categories, tags, FAQs, sample articles | write your own; keep them re-runnable |
| FAQ categories | `config/cms.php` `faq_categories` | your categories |

Also search the copied files for the reference project's company name, domain, locations and product names before committing.

## Appendix C. Adding a new module later

1. Add the module to `config/cms.php` `permissions` (`slug = module.ability`).
2. Run `php artisan db:seed --class=PermissionSeeder`.
3. Create the controller with `HasMiddleware` and `can:<module>.<ability>` for each action.
4. Register `Route::resource('<module>', ...)` inside the `cms.` group in `routes/web.php`.
5. Add a `NavMenu` item with `permission: '<module>.view'`.
6. Wrap its buttons with `<Can permission="...">`.
7. Add tests: 403 without the slug, 200 with it. The route-audit test (6.2) fails until step 3 is done.

## Appendix D. RSH Klinik implementation notes — open gaps and decisions

Decisions made during implementation and items still open. Review before production.

### Open gaps

1. **Category edit UI:** `PUT cms/categories/{category}` exists, but the categories page only has create + delete. Add an edit mode to the modal if needed.
2. **Cover preview on article edit:** `ArticleDetailResource` does not return the cover URL, so the edit form cannot show the current image. Add `'cover' => $this->getFirstMedia('cover')?->getUrl('thumb')` to the resource.
3. **Index search scope:** only Articles and Users have search backends. FAQ and Submission indexes have no search.
4. **Tags:** create + delete only, no update route or UI (by design, per playbook).

### Dependency and security items

5. **Laravel 13.45.0 → 13.46.0:** `composer audit` reported advisories fixed in 13.46.0; upgrade pending approval.
6. **Guzzle:** two low-severity advisories; upgrade when a compatible fixed version is selected.
7. **react-quill:** pulls Quill 1.x with two moderate npm advisories. Kept per playbook; swap the editor (e.g. TipTap) if the advisories are a concern.

### Deliberate deviations

8. **Flatpickr skipped:** publish date uses a native `datetime-local` input styled with the CMS tokens.
9. **Tailwind 4 + Vite 8 retained** (playbook targeted Tailwind 3/Vite 7): theme tokens live in `resources/css/cms.css` `@theme`; JS-readable copies live in `resources/js/Utils/themeTokens.js`. Change both when re-branding.
10. **`HasAdvancedFilter` trait not created:** controllers use explicit JSON-path `where` clauses instead.
11. **Routes:** categories resource is `only(['index','store','update'])`; articles and faqs use `except(['show'])`; category/tag deletes are `cms.del-category.destroy` / `cms.del-tag.destroy`.
12. **Sanctum intentionally not installed:** no token API planned.
13. **Brand tokens:** app name `Klinik RUKUN Medika Sentul`, localStorage prefix `rsh-klinik-cms`, logo is `public/images/logo-rsh-klinik.png` (PNG, not the playbook's SVG pair), `SUPPORT_URL` omitted.
14. **Login form:** uses plain styled inputs, not the shared form components.

### Environment and deployment notes

15. **`APP_NAME` in `.env.example` is still `Laravel`:** set it per environment (local `.env` already has the clinic name; `VITE_APP_NAME` inherits it).
16. **Production database:** `SESSION_DRIVER=database` needs the `sessions` table — either run the migrations on a dedicated database or set `SESSION_DRIVER=file` + `php artisan config:clear`. The `users`-table rename migration assumes the default Laravel `users` schema.
17. **`database/database.sqlite` is not gitignored:** add it before committing. Laragon/virtual host document root must point at `public/`.
18. **Superadmin seeder** reads `CMS_SUPERADMIN_*` from `.env` and refuses to run without email and password — set them before the first seed on any environment.
19. **Manual checklist (6.3) still untested:** sidebar collapse/hover/Ctrl+B, mobile drawer, dark mode persistence, SweetAlert confirm, matrix ticking, real cover upload, 375px responsive, visual match vs TailAdmin demo.
