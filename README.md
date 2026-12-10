# QuickPOS – Landing Page

A responsive marketing landing page for **QuickPOS**, a fictional point-of-sale product. It is built in PHP and has a server-validated contact form. This is the CS4002 Fundamentals of Software Project Management semester project at FAST-NUCES CFD.

## Group

| | |
|---|---|
| **Group ID** | _[Group ID]_ |
| **Member 1** | Zainab Shafaat – _[Roll No]_ |
| **Member 2** | Tayyaba Junaid – _[Roll No]_ |
| **Jira project** | https://hirz.atlassian.net/jira/software/projects/POS/boards/34 |
| **Repository** | https://github.com/zainab1421/QuickPOS |

## Technologies

- PHP 8 (server-side rendering, form handling and validation)
- HTML5, CSS3 (custom, no framework), vanilla JavaScript
- Jira Software (Scrum), GitHub, GitHub Actions (CI)

## Page sections

1. **Navigation & Header**: brand, links to Features, Pricing and Contact, and a Sign Up CTA. There is a hamburger menu on mobile.
2. **Hero**: headline, subheading, a Get Started CTA and a POS checkout mockup built in HTML/CSS.
3. **Features**: four cards: Inventory, Analytics, Customers and Integrations.
4. **Pricing**: Basic, Pro and Enterprise plans. Each plan's button scrolls to Contact.
5. **Contact**: a PHP form with server-side validation.
6. **Footer**: copyright, links and social placeholders.

## Project structure

```
QuickPOS/
├── index.php                 # Main page (includes the partials)
├── contact.php               # Handles the POST from the contact form
├── thank-you.php             # Success page
├── src/helpers.php           # e() escaping + render_section()
├── src/validation.php        # validate_contact(): testable validation logic
├── partials/                 # One file per page section
├── assets/css/style.css
├── assets/js/main.js
├── tests/ContactValidationTest.php
└── .github/workflows/ci.yml
```

## Run locally

You need **PHP 8.0 or newer**. No database, email server or login is needed.

```bash
git clone <repo-url>
cd QuickPOS
php -S localhost:8000
```

Open <http://localhost:8000>.

## How the contact form works

1. The form sends a `POST` request to `contact.php`.
2. `validate_contact()` in `src/validation.php` trims the input and checks it:
   - Name is required, up to 100 characters.
   - Email is required and must be a valid format (`FILTER_VALIDATE_EMAIL`).
   - Message is required, 10–2000 characters.
3. **Invalid input:** the errors and the entered values are kept in the session, and the user is sent back to `index.php#contact`. Each field shows its error message.
4. **Valid input:** the submission is simulated (nothing is stored or emailed), and the user is sent to `thank-you.php`.

## Testing

The tests are in `tests/` and use plain PHP, so there is nothing to install.

```bash
php tests/ContactValidationTest.php
```

They cover: empty name, whitespace-only name, name with line breaks, invalid email, empty email, empty message, a message that is too short, valid input accepted, input trimming, and all fields missing. The script exits with code `1` if any test fails.

To run the PHP syntax check locally:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Continuous Integration

`.github/workflows/ci.yml` runs on GitHub Actions:

- **Triggers:** pushes to `main`, `feature/**` and `bugfix/**`, and pull requests targeting `main`.
- **Runner:** `ubuntu-latest`, with PHP 8.2 set up by `shivammathur/setup-php`.
- **Steps:**
  1. Check out the code.
  2. Run `php -l` on every `.php` file. Any syntax error fails the job.
  3. Run `php tests/ContactValidationTest.php`. Any failed assertion fails the job.

You can see the results in the repository's **Actions** tab.

## Workflow conventions

- Branches: `feature/<JIRA-KEY>-short-name` or `bugfix/<JIRA-KEY>-short-name`
- Commits: `<JIRA-KEY>: short description`, e.g. `QP-12: Add server-side email validation`
- All changes reach `main` through a pull request that the other member reviews, and only after CI passes.
