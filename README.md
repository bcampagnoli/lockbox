<div align="center">

# 🔐 Lockbox

**The foundation of a personal vault, built in plain PHP.**<br>
Routing, validation, authentication and flash messages written by hand, with no framework.

[![Tests](https://github.com/bcampagnoli/lockbox/actions/workflows/tests.yml/badge.svg)](https://github.com/bcampagnoli/lockbox/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white)
![daisyUI](https://img.shields.io/badge/daisyUI-5-FF79C6?logo=daisyui&logoColor=white)
![PHPUnit](https://img.shields.io/badge/tested_with-PHPUnit-3C9CD7)
![License](https://img.shields.io/badge/license-MIT-green)

<br>

<img src="docs/screenshots/home.png" alt="Lockbox home page" width="900">

</div>

---

## 📖 Table of contents

- [About](#-about)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [How it works](#-how-it-works)
- [Technical highlights](#-technical-highlights)
- [Tech stack](#️-tech-stack)
- [Getting started](#-getting-started)
- [Tests](#-tests)
- [Project structure](#-project-structure)
- [Roadmap](#️-roadmap)
- [License](#-license)

---

## 💡 About

Lockbox is meant to become a place to keep private notes. It is built **without a framework on purpose**, to practice what frameworks usually hide. It follows the same structure as [Bookwise](https://github.com/bcampagnoli/bookwise).

> [!NOTE]
> **Work in progress.** Accounts and login are ready. Storing notes is the next step and does not exist yet (see the [roadmap](#️-roadmap)).

The app has **no third-party PHP packages at runtime**. Composer is used only for class autoloading and for PHPUnit.

This is a study and portfolio project. The interface is in Portuguese.

## ✨ Features

| | |
|---|---|
| 👤 **Accounts** | Sign up, log in and log out, with hashed passwords. |
| ✅ **Form validation** | Reusable rules such as `required`, `min:8`, `confirmed`, `strong` and `unique:usuarios`. |
| 💬 **Flash messages** | One-time feedback, with errors kept separate for each form. |
| 📱 **Responsive layout** | daisyUI with the Dracula theme. |

## 📸 Screenshots

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/login.png" alt="Login and sign-up forms showing validation errors"><p align="center"><sub><b>Login and sign-up</b>, with validation errors</sub></p></td>
    <td width="50%"><img src="docs/screenshots/logged-in.png" alt="Home page after login with a welcome message"><p align="center"><sub><b>After login</b>, with a flash message</sub></p></td>
  </tr>
</table>

## 🔄 How it works

Every request enters through `public/index.php`. The router turns the URL into a controller file, so `/login` runs `controllers/login.controller.php`.

```mermaid
sequenceDiagram
    autonumber
    actor U as User
    participant I as public/index.php
    participant R as routes.php
    participant C as login.controller.php
    participant M as Usuario

    U->>I: POST /login
    I->>R: Autoload and session
    R->>R: Checks the CSRF token
    R->>C: Runs the controller (or 404)
    C->>C: Validates the form
    C->>M: Usuario::porEmail(email)
    M-->>C: Usuario object (or false)
    C->>C: Verifies the password, renews the session ID
    C-->>U: Redirect with a flash message
```

## 🧠 Technical highlights

- **Small router, safe by default.** Only lowercase letters and hyphens are accepted, so a URL can't point outside `controllers/`. The CSRF check also lives here, so every POST is covered, including future ones. → [`routes.php`](routes.php)
- **Only `public/` is served.** The database, the configuration and the source code can't be downloaded. → [`public/index.php`](public/index.php)
- **Validation with a rule syntax.** Rules are plain strings (`'senha' => ['required', 'min:8', 'strong']`), each handled by one small method. → [`src/Validacao.php`](src/Validacao.php)
- **Careful login.** The session ID changes after login, the password hash is not kept in the session, and the error message is the same whether or not the e-mail exists. → [`login.controller.php`](controllers/login.controller.php)
- **Tests against the real app.** The end-to-end tests start PHP's built-in server with a temporary database and use the site over HTTP. → [`tests/AplicacaoTest.php`](tests/AplicacaoTest.php)

## 🛠️ Tech stack

| Layer | Tools |
|---|---|
| **Backend** | PHP 8.3+, PDO, sessions |
| **Frontend** | PHP templates, Tailwind CSS 4 and daisyUI 5 (CDN) |
| **Database** | SQLite |
| **Quality** | PHPUnit 12, GitHub Actions (PHP 8.3 and 8.4) |

## 🚀 Getting started

**Requirements:** PHP 8.3+ (with `curl`, `mbstring` and `pdo_sqlite`) and [Composer](https://getcomposer.org).

```bash
git clone https://github.com/bcampagnoli/lockbox.git
cd lockbox

composer install
composer setup   # creates the database with a demo user
composer start
```

Open **http://localhost:8888** and sign in with the demo account:

| E-mail | Password |
|---|---|
| `ana@example.com` | `Lockbox#123` |

> [!TIP]
> To start over, delete `database/database.sqlite` and run `composer setup` again.

## ✅ Tests

```bash
composer test
```

The suite covers the validation rules, sign-up, login and logout. It also checks the security rules (CSRF, XSS, session renewal and private files). It runs on **PHP 8.3 and 8.4** on every pull request and on every push to `master`.

## 📁 Project structure

```
public/            # Front controller (the only public folder)
controllers/       # One file per route
src/
├── Models/        # Usuario
├── Database.php   # Thin PDO wrapper
├── Flash.php      # One-time session messages
└── Validacao.php  # Validation rules
views/             # PHP templates, partials and the layout
database/          # Schema and demo data script
tests/             # Unit and end-to-end tests
functions.php      # Helpers: view, auth, e, csrf_field…
routes.php         # Router
```

## 🗺️ Roadmap

- [ ] Create, edit and delete notes
- [ ] Encrypt notes at rest
- [ ] Login rate limiting

## 📄 License

Released under the [MIT License](LICENSE).

<div align="center">
<sub>Made by <a href="https://github.com/bcampagnoli">@bcampagnoli</a></sub>
</div>
