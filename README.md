<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Front end

The public site is Blade + Tailwind CSS. There is no runtime CSS framework. Bootstrap and
jQuery are gone, and the small amount of behaviour left (mobile drawer, review carousel, gallery lightbox,
scroll reveal, FAQ accordion) lives in `resources/js/site.js` as plain
vanilla JavaScript.

Lighthouse: **100 / 100 / 100 / 100 on desktop** for every page type, and 99 to 100 on mobile
(CLS 0, TBT 0 throughout).

### Editing content

Company details, the ten-service catalogue, process steps, testimonials, gallery and FAQs all
live in `config/site.php`. The nav, footer, service grid, every service detail page and the
JSON-LD schema read from it, so one edit there updates the whole site.

`/sitemap.xml` is generated on each request by `SitemapController`. Pages are read from the
route list (every GET route in the `frontend.` group of `routes/web.php`, plus `/blog`) and
blog posts from the database, so a new page route or a new post is listed on the next request
with nothing to edit. Pages marked `noindex` are named in `SitemapController::EXCLUDED` (case
studies for now; remove it there when the page goes live). `public/robots.txt` points to the
sitemap.

Structured data (JSON-LD) is built by `App\Support\Schema` and printed with the
`components.schema` partial: business + website on every page, breadcrumbs wherever the page
hero shows a trail, `Service` on service pages, `FAQPage` on the home page, `AboutPage`,
`ContactPage`, the services list, the blog index and each post (`BlogPosting`).

Blog posts are written in the admin panel. The `Blog` model removes em dashes when a post is
read (`App\Support\Text`), so none reach the page; the stored post is not changed.

### Build

```bash
npm install        # once

npm run build      # css + js, run after any Blade or JS change
npm run build:img  # responsive AVIF/WebP variants, after adding photos
npm run build:fonts# re-download the self-hosted Poppins woff2 files
npm run build:all  # all three
```

Everything is committed under `public/assets/`, so deploys need no Node. **Run `npm run build`
and commit `public/assets/css/*.css` and `public/assets/js/site.js` whenever you add or change
Tailwind classes or JS**, or the new classes will not exist in the stylesheet.

### How the performance work fits together

- **Images.** `scripts/optimize-images.mjs` turns every file in `public/assets/img` into AVIF +
  WebP at 400/640/960/1280/1920 and writes `public/assets/img/opt/manifest.json`.
  `App\Support\Images` reads that manifest; `components/picture.blade.php` renders the
  `<picture>`. Sources are never modified. The one image used as a backdrop (`image-1.jpg`, behind
  the charcoal CTA band) is listed in the script's `BACKDROPS` set and compressed harder, since
  it sits under a colour wash where nobody sees the difference.
- **Backdrops.** `components/backdrop.blade.php` renders decorative hero imagery as a CSS
  background rather than an `<img>`: it is `alt=""`, `aria-hidden` decoration, and keeping it
  out of the DOM means the headline paints without waiting on it. Per-breakpoint rules preserve
  responsive delivery, the phone tier is inlined as a data URI when it is under 10 KB, and the
  rest is preloaded per media query.
- **CSS.** Tailwind builds two bundles. `app.css` (~49 KB) is inlined into `<head>`. It gzips
  to ~11 KB, so inlining removes the only render-blocking request. `prose.css` holds the
  `@tailwindcss/typography` output (29% of the old bundle) and is pushed only by the two
  long-form pages, via `tailwind.prose.config.js`.
- **Fonts.** Poppins, headings and body alike, is self-hosted as static woff2 (latin subset, one ~8 KB file per weight),
  bundled into `app.css` and preloaded, so text lands in its final face on the first paint, with
  no third-party round trip and no font-swap layout shift.
- **Third-party.** Google Tag Manager loads on first interaction, or three seconds after
  `load`, whichever comes first. It still records the pageview but no longer costs 115 KB and
  main-thread time during the largest paint.
- **Off-screen work.** Repeated cards and FAQ rows carry `.cv-card` / `.cv-row`
  (`content-visibility: auto`), so the browser skips style, layout and paint for them until
  they approach the viewport. Applied per card, not per section, so `contain-intrinsic-size`
  stays close to the real height and the scrollbar does not jump.
- **Sub-path hosting.** The live host serves the app under `/public`, so every asset URL goes
  through `App\Support\Asset`. The inlined stylesheet names its fonts as `/assets/fonts/...`;
  `components/header.blade.php` rewrites those to the same base, otherwise the fonts 404 there
  and the page falls back to a system face.
- **Blog images.** Posts reference `/uploads/...`, which lives on the admin panel's host
  (`blog_uploads` in `config/site.php`). `BlogImageController` fetches an image once, keeps a
  copy in `storage/app/blog-images` and answers every later request from the copy with a
  one-year cache lifetime and `304` support. That route and `/sitemap.xml` skip the session
  and cookie middleware, so their responses stay cacheable.
- **Delivery.** `public/.htaccess` adds gzip/brotli, long immutable cache headers for
  `css`/`js`/`woff2`, six months for images, and `nosniff` / `Referrer-Policy` /
  `X-Frame-Options`.

### Views

`resources/views/components/` holds the layout (`master-layout`, `header`, `navbar`, `footer`)
and the reusable pieces (`contact-form`, `service-card`, `service-detail`, `page-hero`,
`picture`, `backdrop`, `section-heading`, `faq-accordion`, `reviews`, `cta-band`, `trust-bar`,
`lightbox`, `icon`). The ten service pages under `resources/views/ourServices/` are thin wrappers that set
their meta tags and hand their `config('site.services.*')` entry to `components.service-detail`.

Pages: home, `/about-us`, `/our-services` plus the ten service pages, `/blog`, `/case-studies`
(a "coming soon" holding page, `noindex` until it has content), `/contact-us` and the two legal
pages. The nav groups Blog and Case Studies under **Resources**.

### Design tokens

The look is defined in `tailwind.config.js` and `resources/css/tailwind.css`:

- The palette comes from the logo: `paper` (white page, soft grey panels and hairlines), `coal`
  (neutral charcoal for text, dark bands and the footer) and `gold` (the one accent).
- `gold-500` is the logo's own gold and the button fill. It always carries `coal-950` text;
  white on gold fails contrast. On a white page use `gold-600` for large accents and
  `gold-700` or darker for small text. Form errors use Tailwind's `red`, not the accent.
- `font-display` and `font-sans` are both Poppins. Wrap a phrase of a heading in `<em>` to set
  it in gold.
- `.btn-primary` / `.btn-dark` / `.btn-outline` / `.btn-light` / `.btn-ghost-light`,
  `.eyebrow`, `.link-arrow`, `.field`, `.photo` (the rounded photo frame) and `.numeral`.

Classes that only JavaScript sets (`.is-stuck`, `.reveal`, `.is-revealed`) are
written outside `@layer` at the bottom of `tailwind.css`. Tailwind drops any layered rule whose
class it cannot find in the Blade templates, so they must stay there.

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
