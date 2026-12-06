# Northline Studio

Final project for **Web Design (CST2)** — a five-page business site built with PHP, MySQL,
Bootstrap and vanilla JavaScript. The whole site sits behind a login, as the brief requires.

## Requirements

- PHP 8.2+ with `pdo_mysql` and `mbstring` (XAMPP 8.2.12 is what it was built against)
- MySQL / MariaDB 10.4+
- No Composer, no build step. Bootstrap 5.3 is vendored in `assets/vendor/`.

## Install

1. Copy the folder to `C:\xampp\htdocs\web-design-final`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open <http://localhost/web-design-final/install.php> once — it creates the `northline`
   database, the three tables, a demo account and three portfolio records.
4. Open <http://localhost/web-design-final/public/login.php>.

Demo account: `demo@northline.studio` / `Demo1234!`

## Structure

```
web-design-final/
├── config.php              database and app settings (environment overrides)
├── install.php             creates database, tables, demo user and sample projects
├── db/schema.sql           the same schema for phpMyAdmin import
├── lib/
│   ├── bootstrap.php       session, data access helpers
│   ├── db.php              shared PDO connection
│   ├── auth.php            login, logout, site-wide guard
│   └── helpers.php         escaping, CSRF, flash messages, asset paths
├── includes/
│   ├── header.php          navigation, page head, flash messages
│   └── footer.php          footer and script includes
├── public/
│   ├── login.php           sign-in page (only public page)
│   ├── index.php           home
│   ├── services.php        four services
│   ├── work.php            portfolio grid with year filter
│   ├── about.php           studio, values, people
│   ├── contact.php         contact form writing to MySQL
│   ├── inbox.php           messages, mark read, delete
│   └── logout.php
└── assets/
    ├── css/style.css       custom design layer over Bootstrap
    ├── js/app.js           tooltips, counter, filter, scroll reveal
    ├── img/                SVG artwork with alt text
    └── vendor/             Bootstrap 5.3.3 CSS and JS
```

## How the requirements are met

| Requirement | Where |
| --- | --- |
| Five pages | `index`, `services`, `work`, `about`, `contact` |
| HTML, CSS, JS, PHP | All pages are PHP templates; styling in `style.css`; behaviour in `app.js` |
| Login system, MySQL | `users` table, `password_hash`/`password_verify`, `require_login()` on every page |
| Site gated behind login | `require_login()` in `lib/auth.php`, called at the top of each page |
| Contact form to database | `contact.php` → `messages` table; readable in `inbox.php` |
| CSS transitions | `.card` hover, nav underline, `.reveal` scroll animation, all with reduced-motion fallbacks |
| Tooltips | Bootstrap tooltips on the services badges, initialised in `app.js` |
| Alt text | Every `<img>` has descriptive alt text |
| Responsive | Bootstrap grid plus breakpoint rules for the login split-screen |
| Security | Prepared statements, CSRF tokens, `htmlspecialchars` on output, hashed passwords, `httponly` session cookie |
| Version control | Branches `feature/build` and `feature/pages`, merged with `--no-ff` merge commits |

## Known limitations

- **No registration screen.** Accounts are seeded by `install.php`; a real deployment would add
  an invitation flow and a password reset.
- **No pagination** in the inbox; fine at this scale.
- **The tunnel URL is temporary.** See the project report for hosting options.
