# KnowHub

![KnowHub knowledge-sharing community](assets/images/knowhub-social.png)

[![PHP syntax](https://github.com/zALiio/KnowHub/actions/workflows/php-lint.yml/badge.svg)](https://github.com/zALiio/KnowHub/actions/workflows/php-lint.yml)

KnowHub is a student knowledge-sharing platform for computer science and AI. It is a college-scale, multi-page application built with HTML, CSS, vanilla JavaScript, Core PHP, PDO, and MySQL.

## Features

- Public question feed, topic pages, search, and student profiles.
- Registration, sign-in, sign-out, profile editing, and session-based authentication.
- Create, edit, and delete your own questions and answers.
- Nine technical topics plus a Study Lounge, up to five tags per question, and tag/category/title/body search.
- Question and answer upvotes/downvotes with change and remove behavior.
- Ajax voting updates the score and selected vote without reloading the page; regular form submission remains available when JavaScript is disabled.
- Reputation calculated from the current votes: +10 per upvote and −2 per downvote. Scores are derived from vote rows, so changing or removing a vote and deleting content cannot leave a stale stored balance.
- Accepted answers and saved questions.
- Student follows and a Following feed for questions from people you follow.
- In-app notifications for new followers, answers, and question or answer votes.
- Profile photo uploads, question sharing, relative post times, and a responsive footer.
- Illustrated local avatars for seeded demo profiles; students can replace these with their own profile photos.
- A Study Lounge for casual campus discussion, with reporting for off-topic or unsafe posts.
- A moderator report queue with hide, dismiss, and restore actions; public feeds omit hidden content.
- Search and topic result pagination, plus responsive report and moderation controls.
- Responsive layout, keyboard-visible focus, form feedback, password visibility controls for both password fields, and confirmation before deleting.

## Requirements

- PHP 8.3 or newer with PDO MySQL, mbstring, and iconv extensions enabled. Use a currently supported PHP branch for a new setup.
- MySQL 8.0.16 or newer, or a recent MariaDB version with InnoDB, foreign keys, and CHECK constraints.
- XAMPP or another local Apache + PHP + MySQL setup.
- A modern browser. The Google Font is optional; system fallbacks are included.

## Install with XAMPP

1. Copy the `KnowHub` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/`.
4. Select **Import**, choose `KnowHub/database/schema.sql`, and run it. This creates the `knowhub` database and its tables.
5. Import `KnowHub/database/seed.sql` the same way to add topics, sample accounts, questions, answers, votes, and tags.
6. Import `KnowHub/database/demo-content.sql` to populate all topics and add sample follows, notifications, bookmarks, tags, and illustrated avatars. This content script can be re-run safely.
7. Open `KnowHub/config/config.php`. The defaults are `127.0.0.1`, database `knowhub`, user `root`, and a blank password. Change them if your MySQL setup differs.
8. Visit `http://localhost/KnowHub/`.

`schema.sql` drops and recreates KnowHub's tables. Import it only when setting up a fresh project database or when you intentionally want to reset project data. Do not import it over real data.

### Upgrade an existing database

If you already have KnowHub data, do not re-import `schema.sql`: it drops and recreates the tables. If social features are not installed yet, import `database/migrate-social-features.sql` once, then `database/migrate-community-safety.sql` once. Import `database/migrate-communities.sql` once to add member-created communities and optional community posts, then `database/migrate-community-invitations.sql` once to enable in-app invitations. These migrations preserve existing content. If earlier migrations are already installed, import only the ones that have not been applied.

To grant moderation access, run `UPDATE users SET role='moderator' WHERE username='your_username';` in phpMyAdmin or the MySQL client. Ask the moderator to sign out and back in to refresh their session. Keep moderator access limited to trusted community maintainers.

Uploaded profile photos are limited to 2 MB and accepted as JPG, PNG, or WebP. Apache/PHP must allow file uploads and the Apache runtime account must have write access to `assets/uploads/avatars/`. If uploads fail on macOS/XAMPP, check that this folder exists in your checkout and grant the account running Apache permission to write to it; the app will show this specific issue when saving a photo.

### Populate an existing demo database

Import `database/demo-content.sql` after the base seed to add questions and answers to every topic, plus demo follows, inbox notifications, bookmarks, votes, tags, and local illustrated avatars. This script uses the existing sample users and skips duplicate questions, answers, follows, and saved items when run again. It only fills demo avatars for accounts that do not already have an uploaded photo.

### Demo accounts

All seeded walkthrough accounts use the password `password`:

- `mariam.h` — `mariam@example.test`
- `omar.codes` — `omar@example.test`
- `nour.data` — `nour@example.test`
- `youssef.dev` — `youssef@example.test`
- `moderator.demo` — `moderator@example.test` (moderator role)

These accounts and the password are for a local class walkthrough only. The password is intentionally common in the seed data, and `moderator.demo` has elevated permissions; do not reuse it or expose the demo database publicly. New registrations use PHP's `password_hash()`.

### Local configuration

For a local credential override, copy `config/config.php` to `config/config.local.php` and edit the values there. `config.local.php` is excluded from version control by `.gitignore`. Do not commit real credentials.

## Pages and routes

All page requests use the small front controller at `index.php`:

- `?page=home` — feed, latest/popular/most answered sorting, and pagination.
- `?page=question&id=…` — question details, votes, answers, accepted answer, bookmarking, and owner controls.
- `?page=ask` — create a question.
- `?page=categories` and `?page=category&slug=…` — topic directory and topic feed.
- `?page=communities`, `?page=start-community`, and `?page=community&id=…` — discover, create, join, invite members to, and post within communities.
- `?page=search&q=…` — search titles, descriptions, categories, and tags.
- `?page=login` and `?page=register` — authentication.
- `?page=profile&username=…` and `?page=edit-profile` — student profiles.
- `?page=bookmarks` — signed-in user's saved questions.
- `?page=notifications` — the signed-in user's activity inbox.
- `?page=moderation` — the moderator-only report review queue.

## Database design

`database/schema.sql` defines the InnoDB tables. `users` own questions and answers; each question belongs to a category. `question_tags` links questions and tags. Separate `question_votes` and `answer_votes` tables enforce one vote per user per target with composite primary keys and foreign keys. `bookmarks` and `follows` use the same relationship pattern. `notifications` stores in-app follow, answer, accepted-answer, and vote activity. Reports record a reporter, a single question or answer, a reason, and the moderator's decision. Moderators can hide content from public feeds and restore it later. Cascading foreign keys remove dependent votes, tags, bookmarks, follows, reports, and notifications with their parent records. The accepted answer uses a nullable foreign key.

Reputation is calculated from live votes, not copied into a user balance or a ledger. This keeps vote changes/removals and content deletion consistent without a second set of bookkeeping writes. The query applies +10 for an upvote and −2 for a downvote.

## Security choices

- PDO prepared statements for database operations.
- `password_hash()` and `password_verify()` for passwords.
- Session ID regeneration after registration and login; HTTP-only and SameSite=Lax session cookies.
- CSRF token checks on every state-changing form.
- Context-appropriate HTML escaping on rendered user content.
- Server-side validation and owner checks for updates/deletes; voters cannot vote on their own content.
- Database unique keys and foreign keys enforce account, vote, tag, and relationship integrity.
- Apache `.htaccess` files deny direct access to configuration, SQL scripts, page templates, and shared includes.

This is an educational local project, not a security certification. Keep Apache's overrides enabled so the `.htaccess` protections apply; on a production host, also configure TLS, backups, error logging, and database privileges.

## Project structure

```text
KnowHub/
├── .github/workflows/         PHP syntax check on push and pull request
├── actions/                   State-changing form handlers
├── assets/css/style.css       Responsive design system and components
├── assets/images/             README banner and repository preview artwork
├── assets/js/app.js           Small browser interactions
├── config/                    Database configuration and PDO connection
├── database/                  Schema, sample data, and data-preserving upgrade
├── includes/                  Bootstrap, helpers, shared layout, question card
├── models/                    Question data access through repositories
├── pages/                     Page templates, including notifications and moderation
├── index.php                  Routes and page data
└── README.md
```

## Architecture and design patterns

KnowHub uses a small MVC-style structure without a framework. `index.php` is the front controller: it selects an allowed route, prepares page data, and renders a template from `pages/`. POST actions are dispatched in `actions/handle.php`. `models/QuestionRepository.php` contains the feed, topic, and search queries so those views do not build SQL themselves. Some legacy page and action queries still live in the front controller and action handler; the project is MVC-style rather than a fully separated MVC application.

`config/database.php` defines a `Database` Singleton. Its private constructor opens one PDO connection, and `getInstance()` returns the same object for the current PHP request. The `db()` helper is the shared access point used by application functions. The connection can be demonstrated by comparing repeated calls to `Database::getInstance()` and `db()`.

Voting forms keep their normal POST behavior as a fallback. For signed-in users, `assets/js/app.js` intercepts the submit, sends the same CSRF-protected form to the front controller with `fetch()`, and receives a JSON response from the vote action. The script updates the score and selected upvote/downvote state in place. In browser developer tools, the Network panel should show an `XMLHttpRequest` POST returning JSON without a document navigation.

## How KnowHub differs from a general social forum

KnowHub is organized around student learning: questions have a defined subject and tags, answers can be accepted, unanswered questions can be filtered, and votes contribute to an explanation-focused reputation score. Member-created communities give students focused spaces to gather around interests and share questions. The Study Lounge provides a small space for study planning and campus conversation. Reports and the moderator queue help keep posts useful and appropriate. Direct messages and private groups are not currently available; KnowHub remains focused on learning and community Q&A.

## Suggested team split

For five students, assign: (1) UI and responsive CSS; (2) authentication and profiles; (3) questions, categories, and tags; (4) answers, votes, and accepted answers; (5) database, integration, QA, and documentation. For six, separate QA/documentation from database integration. Agree on route names and shared helper contracts before parallel edits; merge one feature at a time and run the same local walkthrough after each integration.

## Verification and current limits

GitHub Actions runs `php -l` against every PHP file on pushes and pull requests. For a local walkthrough, use a disposable database: `database/schema.sql` intentionally drops and recreates the tables in the database named `knowhub`. Locally, PHP 8.5.13 and MariaDB 10.11.19 were used to import the fresh schema and seed data, run the data-preserving upgrade migrations, and exercise registration, sign-in, posts, answers, follows, Ajax and regular votes, bookmarks, search/filter pagination, notifications, reports, moderator permissions, hide/restore behavior, owner edit/delete flows, and profile-photo upload. Rendered HTTP pages and server logs were checked for PHP errors. Review desktop and mobile layouts in a normal browser before presenting.

Current MVP limits: the interface is English-first; there are no email notifications, follow preferences, or social sign-in. Moderation is a small volunteer queue rather than automated content detection. The Following feed shows questions from followed students. Font loading can use Google Fonts when online, with local system font fallbacks available.
