/*
 * Long-form pages only. See resources/css/prose.css.
 *
 * This bundle emits @tailwindcss/typography's component classes and nothing
 * else. It must not emit plain utilities: it is inlined after app.css, so a
 * re-emitted `.w-full` here would out-cascade `sm:w-auto` from app.css and
 * silently break unrelated layout on these two pages. That is why the prose
 * customisation lives in this theme rather than in `prose-*:` class modifiers.
 */
// Same values as tailwind.config.js.
const coal = { 900: '#18181B', 700: '#3F3F46', 600: '#52525B' };
const gold = { 800: '#774A0A', 700: '#9A600B', 500: '#EAA94C' };
const paper = { 200: '#E7E7E4', 300: '#D3D3CF' };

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
                        color: coal[600],
                        '--tw-prose-bold': coal[900],
                        '--tw-prose-bullets': gold[500],
                        '--tw-prose-counters': gold[700],
                        '--tw-prose-quote-borders': gold[500],
                        '--tw-prose-quotes': coal[900],
                        '--tw-prose-hr': paper[200],
                        'h1, h2, h3, h4, h5, h6': {
                            fontFamily: "Poppins, system-ui, -apple-system, 'Segoe UI', sans-serif",
                            color: coal[900],
                            fontWeight: '700',
                            letterSpacing: '-0.02em',
                        },
                        a: {
                            color: gold[700],
                            textDecoration: 'underline',
                            textDecorationColor: gold[500],
                            textUnderlineOffset: '3px',
                            fontWeight: '500',
                            '&:hover': { color: gold[800], textDecorationColor: gold[700] },
                        },
                        strong: { color: coal[900] },
                        p: { color: coal[600] },
                        li: { color: coal[600] },
                        blockquote: {
                            fontFamily: "Poppins, system-ui, -apple-system, 'Segoe UI', sans-serif",
                            fontWeight: '600',
                            fontStyle: 'normal',
                        },
                        img: { borderRadius: '1rem' },
                        'code::before': { content: 'none' },
                        'code::after': { content: 'none' },
                    },
                },
                lg: {
                    css: {
                        h2: { fontSize: '1.65rem', lineHeight: '1.25' },
                        h3: { fontSize: '1.3rem', lineHeight: '1.35' },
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
