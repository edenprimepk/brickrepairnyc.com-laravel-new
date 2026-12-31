/**
 * Re-downloads the self-hosted Archivo + Inter variable fonts (latin subset)
 * and regenerates resources/css/fonts.css.
 *
 *   node scripts/fetch-fonts.mjs
 *
 * Google serves one variable woff2 per family, so each family needs a single
 * file with a `font-weight: 100 900` range rather than one file per weight.
 */
import { mkdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';

const GOOGLE_CSS =
    'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap';
const MODERN_UA =
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const FONT_DIR = 'public/assets/fonts';
const CSS_OUT = 'resources/css/fonts.css';

const css = await (await fetch(GOOGLE_CSS, { headers: { 'User-Agent': MODERN_UA } })).text();

// Google labels every @font-face block with the subset it covers.
const blocks = [...css.matchAll(/\/\*\s*([a-z0-9-]+)\s*\*\/\s*(@font-face\s*\{[^}]*\})/g)]
    .filter(([, subset]) => subset === 'latin')
    .map(([, , block]) => block);

mkdirSync(FONT_DIR, { recursive: true });

const families = new Map();

for (const block of blocks) {
    const family = /font-family:\s*'([^']+)'/.exec(block)[1];
    const url = /url\((https:\/\/[^)]+\.woff2)\)/.exec(block)[1];
    const range = /unicode-range:\s*([^;]+);/.exec(block)[1];
    if (families.has(family)) continue;
    families.set(family, { url, range, file: `${family.toLowerCase().replace(/\s+/g, '-')}-variable.woff2` });
}

const rules = [
    '/*',
    ' * Self-hosted Archivo + Inter, latin subset, variable weight axis.',
    ' * One 35 KB + one 47 KB file replaces two render-blocking Google Fonts',
    ' * round trips (fonts.googleapis.com + fonts.gstatic.com).',
    ' * Regenerate with: node scripts/fetch-fonts.mjs',
    ' */',
    '',
];

for (const [family, { url, range, file }] of families) {
    const bytes = Buffer.from(await (await fetch(url, { headers: { 'User-Agent': MODERN_UA } })).arrayBuffer());
    writeFileSync(path.join(FONT_DIR, file), bytes);
    console.log(`${file}: ${Math.round(bytes.length / 1024)} KB`);

    rules.push(
        '@font-face {',
        `    font-family: '${family}';`,
        '    font-style: normal;',
        '    font-weight: 100 900;',
        '    font-display: swap;',
        `    src: url('/assets/fonts/${file}') format('woff2');`,
        `    unicode-range: ${range};`,
        '}',
        ''
    );
}

writeFileSync(CSS_OUT, rules.join('\n'));
console.log(`wrote ${CSS_OUT}`);
