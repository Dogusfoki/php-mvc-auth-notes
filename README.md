# Mini PHP Framework

*[Leggi questo file in italiano »](README.it.md)*

A lightweight PHP framework built entirely from scratch — no Composer packages, no third-party libraries — to deeply understand the mechanics that power modern frameworks like Laravel and Symfony.

This project was built incrementally while studying core PHP fundamentals (variables, arrays, functions, OOP) through to advanced architectural concepts (routing, dependency injection, middleware, authentication).

## Why this project exists

Most PHP developers learn Laravel without ever understanding what happens "underneath the hood." This project takes the opposite approach: build the hood first.

Every piece of infrastructure here — the router, the database layer, the dependency injection container, the middleware pipeline, the authentication system — was written manually before ever touching a framework, in order to understand *why* frameworks are designed the way they are.

## Features

- **Custom Router** — supports GET, POST, PATCH, PUT, and DELETE, with HTTP method spoofing via `_method` hidden inputs (since browsers only support GET/POST natively)
- **Middleware system** — route-level `guest` and `auth` middleware, resolved through a centralized middleware map
- **Dependency Injection Container** — a simple `bind()` / `resolve()` container with a static `App` facade for global access
- **Database layer** — a PDO wrapper with prepared statements (SQL injection protection), a fluent query API (`->find()`, `->findOrFail()`, `->get()`), and centralized configuration
- **MVC architecture** — clean separation between Controllers, Views, and core infrastructure (`Core/`)
- **Authentication** — registration, login, logout, password hashing (`password_hash` / `password_verify`), and session-based auth guards
- **Form validation** — a reusable `Validator` class plus a dedicated `LoginForm` validation object
- **Flash messaging & old input** — session-based flash messages and "old input" repopulation after failed form submissions (the same UX pattern Laravel uses)
- **Full CRUD resource** — a Notes application demonstrating `index`, `show`, `create`, `store`, `edit`, `update`, and `destroy` actions following RESTful naming conventions
- **XSS protection** — output escaping via `htmlspecialchars()` on all user-generated content
- **Namespaced, autoloaded codebase** — PSR-style namespacing (`Core\`, `Http\Forms\`) with a custom `spl_autoload_register` autoloader

## Architecture overview

```
project/
├── public/
│   └── index.php          # Single entry point — all requests pass through here
├── Core/                  # Framework internals
│   ├── Router.php         # Route matching, HTTP method handling, middleware dispatch
│   ├── Container.php      # Dependency injection container
│   ├── App.php            # Static facade for the container
│   ├── Database.php       # PDO wrapper with prepared statements
│   ├── Validator.php      # Reusable validation rules
│   ├── Session.php        # Session helpers, flash messages, old input
│   ├── Response.php       # HTTP status code constants
│   └── Middleware/
│       ├── Auth.php       # Blocks guests from protected routes
│       └── Guest.php      # Blocks authenticated users from guest-only routes
├── Http/
│   └── Forms/
│       └── LoginForm.php  # Dedicated form validation object
├── Controllers/
│   ├── notes/             # index, show, create, store, edit, update, destroy
│   ├── registration/      # create, store
│   └── sessions/          # create (login form), store (login), destroy (logout)
├── views/
│   ├── partials/          # head, nav, footer — shared layout pieces
│   └── notes/, registration/, sessions/
├── routes.php             # All route definitions
├── functions.php          # Global helper functions (view, abort, redirect, old, authorize)
├── config.php             # Database configuration
└── bootstrap.php          # Container bindings, application bootstrapping
```

## Key design decisions

**Why a Container?** Instead of manually instantiating `Database` (with its full configuration) in every single controller, it's bound once in `bootstrap.php` and resolved anywhere via `App::resolve(Database::class)`.

**Why method spoofing?** HTML forms only support GET and POST natively. To follow proper REST conventions for updating (`PATCH`) and deleting (`DELETE`) resources, a hidden `_method` input signals the router to treat a POST request as the intended verb.

**Why a Middleware map instead of if/else chains?** As the number of protected routes grows, hardcoded authorization checks inside the router become unmaintainable. A `Middleware::resolve()` lookup table decouples route definitions from authorization logic entirely.

**Why prepared statements everywhere?** Every single database query in this project uses parameter binding (`?` or named placeholders) — never string interpolation — to eliminate SQL injection risk at the source.

## Running the project

```bash
# Start the MySQL server (via Homebrew, MAMP, or your preferred method)

# Start PHP's built-in server, pointing to the public/ directory
php -S localhost:8000 -t public

# Visit
http://localhost:8000
```

## What I learned

Building this from the ground up — rather than starting with Laravel — gave me a real understanding of:

- How a router actually matches a URI and HTTP method to a controller
- Why dependency injection containers exist and what problem they solve
- How sessions, cookies, and authentication state actually work under the hood
- Why frameworks separate Controllers, Views, and Models
- The real difference between `GET`, `POST`, `PATCH`, and `DELETE` — and why browsers don't natively support half of them
- How to defend against SQL injection and XSS at the code level, not just in theory

## Tech stack

- PHP 8.4
- MySQL
- Tailwind CSS (CDN)
- No frameworks, no Composer packages — pure PHP

## Author

Built by Doğuş, as part of a self-directed path into professional PHP/Laravel development.

---

*This project follows the Laracasts "PHP for Beginners" curriculum as a structural guide, extended and adapted with custom architecture choices throughout.*
