import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

import { RATIOS, croppedFileName, limitSize, outputType, ratioValue } from './crop.js';

/**
 * Modal to crop an image. Resolves with the cropped File, or null when cancelled.
 *
 * @param {{ src: string, name: string, mimeType: string, labels: Record<string, string> }} options
 */
export function openCropper({ src, name, mimeType, labels }) {
    return new Promise((resolve) => {
        const dialog = document.createElement('dialog');
        dialog.className = 'akb-dialog akb-dialog--crop';
        dialog.innerHTML = `
            <div class="akb-dialog__header">
                <strong>${escape(labels.crop_title)}</strong>
                <div class="akb-dialog__ratios" role="group"></div>
            </div>
            <div class="akb-dialog__body akb-crop"><img alt="" class="akb-crop__image"></div>
            <div class="akb-dialog__footer">
                <button type="button" class="btn btn-sm" data-act="cancel">${escape(labels.cancel)}</button>
                <button type="button" class="btn btn-sm btn-primary" data-act="apply">${escape(labels.crop_apply)}</button>
            </div>`;
        document.body.append(dialog);

        const image = dialog.querySelector('img');
        const ratios = dialog.querySelector('.akb-dialog__ratios');
        let cropper = null;

        let settled = false;
        const finish = (file) => {
            if (settled) return;
            settled = true;
            cropper?.destroy();
            dialog.close();
            dialog.remove();
            resolve(file);
        };

        for (const ratio of RATIOS) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-sm';
            button.textContent = ratio.id === 'free' ? labels.ratio_free : ratio.id;
            button.addEventListener('click', () => {
                cropper?.setAspectRatio(ratioValue(ratio.id));
                for (const other of ratios.children) other.classList.toggle('active', other === button);
            });
            ratios.append(button);
        }
        ratios.children[0].classList.add('active');

        dialog.querySelector('[data-act="cancel"]').addEventListener('click', () => finish(null));
        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            finish(null);
        });
        dialog.querySelector('[data-act="apply"]').addEventListener('click', () => {
            if (!cropper) return;
            const data = cropper.getData(true);
            const size = limitSize(data.width, data.height);
            const type = outputType(mimeType);
            cropper.getCroppedCanvas({ ...size, imageSmoothingQuality: 'high' }).toBlob(
                (blob) => finish(blob ? new File([blob], croppedFileName(name, mimeType), { type }) : null),
                type,
                0.92,
            );
        });

        // Images are served by the same origin (resolved Imagine cache), so the canvas stays exportable.
        image.addEventListener('load', () => {
            cropper = new Cropper(image, { viewMode: 1, autoCropArea: 1, responsive: true, background: false });
        });
        image.src = src;
        dialog.showModal();
    });
}

function escape(text) {
    const element = document.createElement('span');
    element.textContent = String(text ?? '');

    return element.innerHTML;
}
