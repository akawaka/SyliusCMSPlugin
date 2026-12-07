// Pure helpers of the media cropper (no DOM), unit tested.

/** Aspect ratios offered by the cropper; `free` lets the user draw any rectangle. */
export const RATIOS = [
    { id: 'free', value: NaN },
    { id: '1:1', value: 1 },
    { id: '4:3', value: 4 / 3 },
    { id: '3:2', value: 3 / 2 },
    { id: '16:9', value: 16 / 9 },
    { id: '21:9', value: 21 / 9 },
];

export function ratioValue(id) {
    return (RATIOS.find((ratio) => ratio.id === id) ?? RATIOS[0]).value;
}

const OUTPUT_TYPES = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' };

/** The canvas can only export these types: other images (gif, avif...) are exported as png. */
export function outputType(mimeType) {
    return Object.hasOwn(OUTPUT_TYPES, mimeType) ? mimeType : 'image/png';
}

/** "photo.jpg" cropped as jpeg => "photo-crop.jpg" ; a previous "-crop" suffix is not stacked. */
export function croppedFileName(name, mimeType) {
    const base = String(name ?? '')
        .replace(/\.[a-z0-9]{1,5}$/i, '')
        .replace(/-crop$/, '')
        .trim();

    return `${base || 'image'}-crop.${OUTPUT_TYPES[outputType(mimeType)]}`;
}

/** Scales (width, height) down, keeping the ratio, so that neither side exceeds `max`. */
export function limitSize(width, height, max = 4096) {
    const scale = Math.min(1, max / Math.max(width, height, 1));

    return { width: Math.max(1, Math.round(width * scale)), height: Math.max(1, Math.round(height * scale)) };
}
