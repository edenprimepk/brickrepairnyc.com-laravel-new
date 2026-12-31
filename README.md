<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Front end

The public site is Blade + Tailwind CSS. There is no runtime CSS framework. Bootstrap and
jQuery are gone, and the small amount of behaviour left (mobile drawer, testimonial slider,
gallery lightbox, scroll reveal, FAQ accordion) lives in `resources/js/site.js` as plain
vanilla JavaScript.

Lighthouse: **100 / 100 / 100 / 100 on desktop** for every page type, and 99 to 100 on mobile
(CLS 0, TBT 0 throughout).

### Editing content

Company details, the ten-service catalogue, process steps, testimonials, gallery and FAQs all
live in `config/site.php`. The nav, footer, service grid, every service detail page and the
JSON-LD schema read from it, so one edit there updates the whole site.

### Build

```bash
npm install        # once

npm run build      # css + js, run after any Blade or JS change
npm run build:img  # responsive AVIF/WebP variants, after adding photos
npm run build:fonts# re-download the self-hosted Archivo + Inter woff2 files
npm run build:all  # all three
```

Everything is committed under `public/assets/`, so deploys need no Node. **Run `npm run build`
and commit `public/assets/css/*.css` and `public/assets/js/site.js` whenever you add or change
Tailwind classes or JS**, or the new classes will not exist in the stylesheet.

### How the performance work fits together

- **Images.** `scripts/optimize-images.mjs` turns every file in `public/assets/img` into AVIF +
  WebP at 400/640/960/1280/1920 and writes `public/assets/img/opt/manifest.json`.
  `App\Support\Images` reads that manifest; `components/picture.blade.php` renders the
  `<picture>`. Sources are never modified. Full-bleed backdrops are listed in the script's
  `BACKDROPS` set and compressed harder, since they sit behind a dark gradient where nobody sees the difference.
- **Backdrops.** `components/backdrop.blade.php` renders decorative hero imagery as a CSS
  background rather than an `<img>`: it is `alt=""`, `aria-hidden` decoration, and keeping it
  out of the DOM means the headline paints without waiting on it. Per-breakpoint rules preserve
  responsive delivery, the phone tier is inlined as a data URI when it is under 10 KB, and the
  rest is preloaded per media query.
- **CSS.** Tailwind builds two bundles. `app.css` (~49 KB) is inlined into `<head>`. It gzips
  to ~11 KB, so inlining removes the only render-blocking request. `prose.css` holds the
  `@tailwindcss/typography` output (29% of the old bundle) and is pushed only by the two
  long-form pages, via `tailwind.prose.config.js`.
- **Fonts.** Archivo and Inter are self-hosted variable woff2 (latin subset, one file each),
  bundled into `app.css` and preloaded, so text lands in its final face on the first paint, with
  no third-party round trip and no font-swap layout shift.
- **Third-party.** Google Tag Manager loads on first interaction, or three seconds after
  `load`, whichever comes first. It still records the pageview but no longer costs 115 KB and
  main-thread time during the largest paint.
- **Off-screen work.** Repeated cards and FAQ rows carry `.cv-card` / `.cv-row`
  (`content-visibility: auto`), so the browser skips style, layout and paint for them until
  they approach the viewport. Applied per card, not per section, so `contain-intrinsic-size`
  stays close to the real height and the scrollbar does not jump.
- **Delivery.** `public/.htaccess` adds gzip/brotli, long immutable cache headers for
  `css`/`js`/`woff2`, six months for images, and `nosniff` / `Referrer-Policy` /
  `X-Frame-Options`.

### Views

`resources/views/components/` holds the layout (`master-layout`, `header`, `navbar`, `footer`)
and the reusable pieces (`contact-form`, `service-card`, `service-detail`, `page-hero`,
`picture`, `backdrop`, `section-heading`, `faq-accordion`, `cta-band`, `trust-bar`, `icon`).
The ten service pages under `resources/views/ourServices/` are thin wrappers that set their
meta tags and hand their `config('site.services.*')` entry to `components.service-detail`.

**A Blade note.** Laravel 8 mis-parses a file that contains both the inline `@php(...)` form and
a `@php ... @endphp` block, because the raw-block regex pairs the first `@php` with the wrong
`@endphp`. Use the block form everywhere in these views.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
