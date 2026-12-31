/** @type {import('tailwindcss').Config} */

// Running-bond brick outline, used as a barely-there texture on large surfaces.
const bond = (stroke) =>
    `url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='48' viewBox='0 0 96 48' fill='none' stroke='${stroke}' stroke-width='1'%3E%3Cpath d='M0 .5h96M0 24.5h96M.5 0v24M48.5 24v24'/%3E%3C/svg%3E")`;

module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],
    theme: {
        container: {
            center: true,
            padding: { DEFAULT: '1.25rem', sm: '1.5rem', lg: '2rem' },
            screens: { sm: '640px', md: '768px', lg: '1024px', xl: '1200px', '2xl': '1240px' },
        },
        extend: {
            colors: {
                // Palette taken from the logo: white, black and its amber gold.
                // Paper: white page, soft grey panels and hairlines.
                paper: {
                    50: '#FFFFFF',
                    100: '#F5F5F3',
                    200: '#E7E7E4',
                    300: '#D3D3CF',
                },
                // Coal: neutral charcoal for text, dark bands and the footer.
                coal: {
                    950: '#0F0F11',
                    900: '#18181B',
                    800: '#27272A',
                    700: '#3F3F46',
                    600: '#52525B',
                    500: '#6B6B74',
                    400: '#9C9CA4',
                },
                // Gold: the one accent. 500 is the logo's own gold and is the fill
                // for buttons, always with coal-950 text (white fails contrast).
                // On a white page use 600 for large accents and 700+ for small text.
                gold: {
                    50: '#FFF8EA',
                    100: '#FDEDCB',
                    200: '#FADC9C',
                    300: '#F5C76D',
                    400: '#EFB758',
                    500: '#EAA94C',
                    600: '#C27F0C',
                    700: '#9A600B',
                    800: '#774A0A',
                    900: '#523307',
                },
            },
            fontFamily: {
                // One family for everything. `font-display` is kept as an alias so
                // headings can be given their own face later by editing this line.
                display: ['Poppins', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
                sans: ['Poppins', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
            },
            boxShadow: {
                soft: '0 1px 2px rgba(24,24,27,.04), 0 8px 24px -12px rgba(24,24,27,.12)',
                lift: '0 2px 4px rgba(24,24,27,.05), 0 28px 56px -24px rgba(24,24,27,.28)',
            },
            backgroundImage: {
                'bond-dark': bond('%2318181B'),
                'bond-light': bond('%23FFFFFF'),
            },
            keyframes: {
                // Movement only, no fade: the hero headline is the largest paint
                // on most pages, and text that starts at opacity 0 is not counted
                // (or seen) until the animation has run.
                'fade-up': {
                    '0%': { transform: 'translateY(12px)' },
                    '100%': { transform: 'translateY(0)' },
                },
            },
            animation: { 'fade-up': 'fade-up .5s cubic-bezier(.22,.61,.36,1) both' },
        },
    },
    plugins: [],
};
