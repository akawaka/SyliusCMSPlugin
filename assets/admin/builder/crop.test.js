import assert from 'node:assert/strict';
import { test } from 'node:test';

import { croppedFileName, limitSize, outputType, ratioValue } from './crop.js';

test('ratioValue returns the numeric ratio, NaN for free or unknown', () => {
    assert.equal(ratioValue('1:1'), 1);
    assert.equal(ratioValue('16:9'), 16 / 9);
    assert.ok(Number.isNaN(ratioValue('free')));
    assert.ok(Number.isNaN(ratioValue('nope')));
});

test('outputType keeps the formats the canvas exports, others become png', () => {
    assert.equal(outputType('image/jpeg'), 'image/jpeg');
    assert.equal(outputType('image/webp'), 'image/webp');
    assert.equal(outputType('image/gif'), 'image/png');
    assert.equal(outputType('image/avif'), 'image/png');
});

test('croppedFileName suffixes the name without stacking the suffix', () => {
    assert.equal(croppedFileName('photo.jpg', 'image/jpeg'), 'photo-crop.jpg');
    assert.equal(croppedFileName('photo-crop.jpg', 'image/jpeg'), 'photo-crop.jpg');
    assert.equal(croppedFileName('banner', 'image/gif'), 'banner-crop.png');
    assert.equal(croppedFileName('', 'image/png'), 'image-crop.png');
    assert.equal(croppedFileName(null, 'image/webp'), 'image-crop.webp');
});

test('limitSize scales down only when needed and keeps the ratio', () => {
    assert.deepEqual(limitSize(800, 600), { width: 800, height: 600 });
    assert.deepEqual(limitSize(8192, 4096), { width: 4096, height: 2048 });
    assert.deepEqual(limitSize(1000, 3000, 1500), { width: 500, height: 1500 });
    assert.deepEqual(limitSize(0, 0), { width: 1, height: 1 });
});
