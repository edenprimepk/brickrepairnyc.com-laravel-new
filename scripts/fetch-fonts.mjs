/**
 * Re-downloads the self-hosted Poppins files (latin subset) and regenerates
 * resources/css/fonts.css.
 *
 *   node scripts/fetch-fonts.mjs
 *
 * Poppins sets both headings and body. It has no variable build, so there is
 * one small static file per weight (about 8 KB each).
 */
import { mkdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';

const GOOGLE_CSS = 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap';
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

const faces = new Map();

for (const block of blocks) {
    const family = /font-family:\s*'([^']+)'/.exec(block)[1];
    const style = /font-style:\s*([a-z]+)/.exec(block)[1];
    // "400" for a static file, "100 900" for a variable one.
    const weight = /font-weight:\s*([^;]+);/.exec(block)[1].trim();
    const url = /url\((https:\/\/[^)]+\.woff2)\)/.exec(block)[1];
    const range = /unicode-range:\s*([^;]+);/.exec(block)[1];
    const key = `${family}/${style}/${weight}`;
    if (faces.has(key)) continue;

    const slug = family.toLowerCase().replace(/\s+/g, '-');
    const suffix = `${weight.replace(/\s+/g, '-')}${style === 'italic' ? '-italic' : ''}`;
    faces.set(key, { family, style, weight, url, range, file: `${slug}-${suffix}.woff2` });
}

const rules = [
    '/*',
    ' * Self-hosted Poppins, latin subset, one static file per weight.',
    ' * No third-party round trip to fonts.googleapis.com / fonts.gstatic.com.',
    ' * Regenerate with: node scripts/fetch-fonts.mjs',
    ' */',
    '',
];

for (const { family, style, weight, url, range, file } of faces.values()) {
    const bytes = Buffer.from(await (await fetch(url, { headers: { 'User-Agent': MODERN_UA } })).arrayBuffer());
    writeFileSync(path.join(FONT_DIR, file), bytes);
    console.log(`${file}: ${Math.round(bytes.length / 1024)} KB`);

    rules.push(
        '@font-face {',
        `    font-family: '${family}';`,
        `    font-style: ${style};`,
        `    font-weight: ${weight};`,
        '    font-display: swap;',
        `    src: url('/assets/fonts/${file}') format('woff2');`,
        `    unicode-range: ${range};`,
        '}',
        ''
    );
}

writeFileSync(CSS_OUT, rules.join('\n'));
console.log(`wrote ${CSS_OUT}`);
