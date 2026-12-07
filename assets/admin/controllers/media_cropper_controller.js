import { Controller } from '@hotwired/stimulus';

import { openCropper } from '../builder/cropper_dialog.js';
import { uploadMedia } from '../builder/media_api.js';

/**
 * "Crop" button of the media edit page: crops the image and saves the result as a new media of the library
 * (the original stays untouched, so the blocks using it are not affected).
 */
export default class extends Controller {
    static targets = ['status'];

    static values = {
        src: String,
        name: String,
        source: Number,
        mimeType: String,
        uploadUrl: String,
        editUrl: String,
        csrf: String,
        labels: Object,
    };

    async crop() {
        const cropped = await openCropper({
            src: this.srcValue,
            name: this.nameValue,
            mimeType: this.mimeTypeValue || 'image/png',
            labels: this.labelsValue,
        });
        if (!cropped) return;

        this.statusTarget.textContent = this.labelsValue.uploading ?? '';
        try {
            const media = await uploadMedia(this.uploadUrlValue, this.csrfValue, cropped, {
                name: `${this.nameValue} (crop)`,
                source: this.sourceValue,
            });
            window.location.assign(this.editUrlValue.replace('__id__', String(media.id)));
        } catch (error) {
            this.statusTarget.textContent = error.message;
        }
    }
}
