/*
 * Long-form pages only. See resources/css/prose.css.
 *
 * This bundle emits @tailwindcss/typography's component classes and nothing
 * else. It must not emit plain utilities: it is inlined after app.css, so a
 * re-emitted `.w-full` here would out-cascade `sm:w-auto` from app.css and
 * silently break unrelated layout on these two pages. That is why the prose
 * customisation lives in this theme rather than in `prose-*:` class modifiers.
 */
const ink = { 950: '#120F0C', 900: '#1A1512', 700: '#3A3129', 600: '#544940' };
const clay = { 700: '#8C3320', 600: '#A8412A' };
const stone = { 200: '#E5DCCE' };

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/Blogs/detail-blog.blade.php',
        './resources/views/terms-of-use.blade.php',
    ],
    theme: {
        extend: {
            typography: {
                DEFAULT: {
                    css: {
                        maxWidth: 'none',
                        color: ink[600],
                        '--tw-prose-bold': ink[900],
                        '--tw-prose-bullets': stone[200],
                        '--tw-prose-counters': ink[600],
                        '--tw-prose-quote-borders': stone[200],
                        '--tw-prose-hr': stone[200],
                        'h1, h2, h3, h4, h5, h6': {
                            fontFamily: "Archivo, system-ui, -apple-system, 'Segoe UI', sans-serif",
                            color: ink[950],
                            letterSpacing: '-0.01em',
                        },
                        a: {
                            color: clay[600],
                            textDecoration: 'none',
                            fontWeight: '500',
                            '&:hover': { color: clay[700], textDecoration: 'underline' },
                        },
                        strong: { color: ink[900] },
                        p: { color: ink[600] },
                        li: { color: ink[600] },
                        img: { borderRadius: '0.75rem' },
                        'code::before': { content: 'none' },
                        'code::after': { content: 'none' },
                    },
                },
                lg: {
                    css: {
                        h2: { fontSize: '1.5rem', lineHeight: '1.3' },
                        h3: { fontSize: '1.25rem', lineHeight: '1.4' },
                    },
                },
            },
        },
    },
    // The container plugin also lives in the components layer. Left on, its
    // `.container { max-width }` rules would land after app.css and override
    // `max-w-3xl` on the pages that use this bundle.
    corePlugins: { container: false, preflight: false },
    plugins: [require('@tailwindcss/typography')],
};
