import fs from 'node:fs/promises';
import path from 'node:path';
import sharp from 'sharp';

const sourceDirectory = path.resolve(process.cwd(), 'img');
const outputDirectory = path.resolve(process.cwd(), 'public', 'images', 'products');

await fs.mkdir(outputDirectory, { recursive: true });
const files = (await fs.readdir(sourceDirectory)).filter((file) => /\.jpe?g$/i.test(file));

for (const file of files) {
    const output = path.join(outputDirectory, file.replace(/\.jpe?g$/i, '.webp'));
    await sharp(path.join(sourceDirectory, file))
        .rotate()
        .resize({ width: 1800, height: 1800, fit: 'inside', withoutEnlargement: true })
        .webp({ quality: 82, effort: 5 })
        .toFile(output);
}

console.log(`Optimized ${files.length} images as WebP.`);
