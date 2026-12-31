/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],
    theme: {
        container: {
            center: true,
            padding: { DEFAULT: '1.25rem', lg: '2rem' },
            screens: { sm: '640px', md: '768px', lg: '1024px', xl: '1200px', '2xl': '1280px' },
        },
        extend: {
            colors: {
                ink: {
                    950: '#120F0C',
                    900: '#1A1512',
                    800: '#26201B',
                    700: '#3A3129',
                    600: '#544940',
                    500: '#6E6156',
                },
                clay: {
                    700: '#8C3320',
                    600: '#A8412A',
                    500: '#C24E33',
                    400: '#D4715A',
                    100: '#F6E2DC',
                },
                amber: {
                    600: '#C77C14',
                    500: '#E9971C',
                    400: '#F2A33C',
                    300: '#F7C173',
                    100: '#FCEBCF',
                },
                stoneish: {
                    50: '#FAF7F2',
                    100: '#F3EEE5',
                    200: '#E5DCCE',
                    300: '#D2C5B2',
                },
            },
            fontFamily: {
                display: ['Archivo', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
                sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
            },
            boxShadow: {
                card: '0 1px 2px rgba(18,15,12,.06), 0 12px 32px -12px rgba(18,15,12,.18)',
                lift: '0 2px 4px rgba(18,15,12,.08), 0 24px 48px -20px rgba(18,15,12,.35)',
            },
            backgroundImage: {
                'brick-course':
                    'repeating-linear-gradient(90deg, rgba(255,255,255,.06) 0 62px, transparent 62px 64px), repeating-linear-gradient(0deg, rgba(255,255,255,.06) 0 30px, transparent 30px 32px)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(14px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: { 'fade-up': 'fade-up .6s cubic-bezier(.22,.61,.36,1) both' },
        },
    },
    plugins: [],
};
