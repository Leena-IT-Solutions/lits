# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Static single-page website for **Leena IT Solutions (LITS)** — an IT services company based in Ambernath, Thane, Maharashtra, India. Founded 2007 by Sandeep Rathod. No build system, no package manager.

## Running the Site

Open `index.html` directly in a browser, or use a local HTTP server:

```bash
python3 -m http.server 8080
```

Then visit `http://localhost:8080`. There are no build, lint, or test commands.

## File Structure

- `index.html` — entire website (single page)
- `assets/css/style.css` — custom CSS extending Tailwind's utilities
- `assets/js/main.js` — all JavaScript (mobile menu, hero taglines, carousel, particles, counter animation, active nav, Mailgun contact form)
- `lits_logo.png` — logo used in navbar, hero, about, footer, and favicon
- `quotation/sices/` — standalone HTML quotation/proposal templates for clients
- `read.md` — original design requirements/brief
- `updates.md` — pending change requests

## Architecture

The site is **pure HTML + Tailwind CSS (CDN) + vanilla JS**. No framework, no bundler.

**External CDN dependencies loaded in `index.html`:**
- Tailwind CSS (utility classes used inline throughout HTML)
- Font Awesome (icons via `<i class="fas ...">`)
- Google Fonts (Inter + Playfair Display)

**`style.css`** handles everything that Tailwind can't: custom animations (`logoPop`, `fadeUp`, `carouselScroll`, `wa-pulse`, `rotateSlow`), frosted-glass navbar (`.navbar-glass`), services infinite carousel (`.services-track`), and the floating WhatsApp button (`.whatsapp-float`).

**`main.js`** is structured as sequential IIFE/function blocks: mobile menu toggle → navbar scroll darkening → hero tagline cycling (3 slogans, 3.5s interval) → services carousel card cloning for seamless loop → particle canvas animation → intersection-observer counter animation → intersection-observer active nav highlight → Mailgun contact form submission.

## Contact Form (Mailgun)

The form in `main.js` calls the Mailgun API directly from the browser using Basic auth. The domain and API key are hardcoded as `MAILGUN_DOMAIN` and `MAILGUN_API_KEY` at the top of the Mailgun section. CORS must be enabled in the Mailgun dashboard for direct browser calls to work; otherwise a server-side proxy is needed.

## Color Theme

Primary brand color is red `#DC2626` (Tailwind `red-600`). Backgrounds use dark reds (`#B91C1C`, `#7F1D1D`, `#450A0A`). All sections follow this palette. The quotation templates use a separate navy/gold theme and are self-contained.

## Services Listed

Website Design, Web Application, API Integration, Android/iOS App Development, Embedded System Development, SaaS Services, Project Consultation.
