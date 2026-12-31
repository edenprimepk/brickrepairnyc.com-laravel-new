/**
 * Generates responsive AVIF + WebP variants for everything in public/assets/img
 * and writes a manifest the `components.picture` Blade partial reads.
 *
 *   node scripts/optimize-images.mjs        # only what changed
 *   node scripts/optimize-images.mjs --force
 *
 * Sources stay untouched so originals remain available.
 */
import { createHash } from 'node:crypto';
import { mkdirSync, readdirSync, readFileSync, statSync, writeFileSync, existsSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';

const SOURCE_DIR = 'public/assets/img';
const OUT_DIR = path.join(SOURCE_DIR, 'opt');
const MANIFEST = path.join(OUT_DIR, 'manifest.json');
const WIDTHS = [400, 640, 960, 1280, 1920];

/**
 * Full-bleed backdrops sit behind a dark gradient at 25 to 40% opacity, so they
 * survive far heavier compression than a photo the visitor actually looks at.
 * Halving these bytes is the difference between a fast and a slow LCP.
 */
const BACKDROPS = new Set([
    'image-1.jpg',
    'image-2.jpg',
    'image-3.jpg',
    'img-header.jpg',
    'img-content-01.jpg',
    'img-content-02.jpg',
    'img-content-03.jpg',
    'img-content-04.jpg',
]);
const QUALITY = {
    photo: { avif: 42, webp: 66 },
    backdrop: { avif: 30, webp: 50 },
};
const FORCE = process.argv.includes('--force');

const slugify = (relative) =>
    relative
        .replace(/\.[^.]+$/, '')
        .replace(/[^a-zA-Z0-9]+/g, '-')
        .replace(/^-|-$/g, '')
        .toLowerCase();

const walk = (dir) =>
    readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) return entry.name === 'opt' ? [] : walk(full);
        return /\.(jpe?g|png|webp)$/i.test(entry.name) ? [full] : [];
    });

mkdirSync(OUT_DIR, { recursive: true });

const previous = existsSync(MANIFEST) ? JSON.parse(readFileSync(MANIFEST, 'utf8')) : {};
const manifest = {};
let generated = 0;
let reused = 0;

for (const file of walk(SOURCE_DIR)) {
    const relative = path.relative(SOURCE_DIR, file).split(path.sep).join('/');
    const slug = slugify(relative);
    const source = sharp(file, { failOn: 'none' });
    const meta = await source.metadata();
    const quality = QUALITY[BACKDROPS.has(relative) ? 'backdrop' : 'photo'];
    const hash = createHash('sha1')
        .update(readFileSync(file))
        .update(JSON.stringify(quality))
        .digest('hex')
        .slice(0, 12);
    const hasAlpha = Boolean(meta.hasAlpha);

    const entry = {
        width: meta.width,
        height: meta.height,
        hash,
        alpha: hasAlpha,
        widths: [],
    };

    const targets = WIDTHS.filter((w) => w < meta.width);
    if (!targets.includes(meta.width) && meta.width <= WIDTHS[WIDTHS.length - 1]) targets.push(meta.width);
    if (targets.length === 0) targets.push(Math.min(meta.width, WIDTHS[WIDTHS.length - 1]));

    const unchanged = previous[relative]?.hash === hash;

    for (const width of targets) {
        entry.widths.push(width);
        for (const format of ['avif', 'webp']) {
            const out = path.join(OUT_DIR, `${slug}-${width}.${format}`);
            if (!FORCE && unchanged && existsSync(out)) {
                reused += 1;
                continue;
            }
            const pipeline = sharp(file, { failOn: 'none' }).resize({
                width,
                withoutEnlargement: true,
                fit: 'inside',
            });
            await (format === 'avif'
                ? pipeline.avif({ quality: quality.avif, effort: 6, chromaSubsampling: '4:2:0' })
                : pipeline.webp({ quality: quality.webp, effort: 6, alphaQuality: 90 })
            ).toFile(out);
            generated += 1;
        }
    }

    entry.slug = slug;
    manifest[relative] = entry;
}

writeFileSync(MANIFEST, JSON.stringify(manifest, null, 1));
console.log(`images: ${Object.keys(manifest).length} sources, ${generated} written, ${reused} reused`);
