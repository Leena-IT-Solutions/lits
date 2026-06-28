# Leena IT Solutions (LITS) Website

A PHP-based website for **Leena IT Solutions (LITS)** — an IT services company based in Ambernath, Thane, Maharashtra, India.

## Features & Technology Stack
* **Frontend**: Pure HTML, Tailwind CSS (loaded via CDN), and Vanilla JavaScript.
* **Backend**: PHP 8.x (used for templating, page routing, and secure API requests).
* **Email Integration**: Integrated with Mailgun for contact form submissions.
* **Security**: Uses a server-side PHP proxy to keep Mailgun API credentials hidden from the client browser.

---

## Configuration

To run the contact form, you need to configure your Mailgun credentials. 

1. Create a `.env` file in the root directory (this file is already added to `.gitignore` so it won't be committed to Git):
   ```bash
   cp .env.example .env
   ```

2. Open the `.env` file and configure the following variables:
   ```ini
   MAILGUN_API_KEY=your_mailgun_api_key_here
   MAILGUN_DOMAIN=your_mailgun_domain_here
   TO_EMAIL=your_email_address_here
   ```

---

## How to Run the Project Locally

Since this project uses PHP, you need a local PHP server to run it. 

### Using PHP's Built-in Server (Recommended)
Run the following command in your terminal from the project root directory:
```bash
php -S localhost:8000
```

Then, open your browser and navigate to:
[http://localhost:8000](http://localhost:8000)

---

## Project Structure

* `/api/send-email.php` — Secure backend handler that parses the `.env` file and sends contact emails via Mailgun's API.
* `/assets/js/main.js` — Client-side JavaScript handling UI animations, mobile menu, carousels, and AJAX submission to the email API.
* `/includes/` — Shared PHP templates (header, footer, etc.).
* `/services/` — Individual pages for company services.
* `/city/` — Localized landing pages.
* `index.php` — Homepage.
* `about.php` — About Us page.
* `contact.php` — Contact Us page.
* `products.php` — Products page.
* `.env` — Local secret credentials (ignored by Git).
* `.env.example` — Template for environment variables.
* `.gitignore` — Standard Git ignore list.
