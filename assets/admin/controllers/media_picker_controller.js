import { Controller } from '@hotwired/stimulus';

import { openCropper } from '../builder/cropper_dialog.js';
import { listMedia, uploadMedia } from '../builder/media_api.js';

/**
 * Field of a builder block holding the path of a media: shows the chosen image and opens a dialog to pick one
 * from the library, upload a new file, or crop an image. The value is written in the hidden input, with an
 * `input` event so the builder inspector picks the change up like any other field.
 */
export default class extends Controller {
    static targets = ['input', 'preview', 'empty', 'name', 'clear'];

    static values = {
        listUrl: String,
        uploadUrl: String,
        csrf: String,
        labels: Object,
    };

    connect() {
        // The builder sets the value of the field after it is connected, without any event: watch it.
        this.lastValue = null;
        this.poll = window.setInterval(() => this.refresh(), 300);
        this.refresh();
    }

    disconnect() {
        window.clearInterval(this.poll);
        this.dialog?.remove();
    }

    // ------------------------------------------------------------------ field

    async refresh() {
        const path = this.inputTarget.value;
        if (path === this.lastValue) return;
        this.lastValue = path;

        this.clearTarget.hidden = !path;
        this.previewTarget.hidden = !path;
        this.emptyTarget.hidden = Boolean(path);
        this.nameTarget.textContent = '';
        this.previewTarget.removeAttribute('src');
        if (!path) return;

        try {
            const { items } = await listMedia(this.listUrlValue, { path });
            if (this.inputTarget.value !== path) return;
            const media = items[0];
            if (media) {
                this.previewTarget.src = media.thumbnail;
                this.nameTarget.textContent = media.name ?? '';
            } else {
                this.nameTarget.textContent = this.labelsValue.missing ?? '';
                this.previewTarget.hidden = true;
            }
        } catch {
            this.nameTarget.textContent = this.labelsValue.load_error ?? '';
        }
    }

    set(path) {
        this.inputTarget.value = path;
        // `input` bubbles up to the inspector, which reads the form.
        this.inputTarget.dispatchEvent(new Event('input', { bubbles: true }));
        this.refresh();
    }

    clear() {
        this.set('');
    }

    // ------------------------------------------------------------------ library dialog

    open() {
        this.page = 1;
        this.query = '';
        this.buildDialog();
        this.dialog.showModal();
        this.load(true);
    }

    buildDialog() {
        const labels = this.labelsValue;
        const dialog = document.createElement('dialog');
        dialog.className = 'akb-dialog akb-dialog--media';
        dialog.innerHTML = `
            <div class="akb-dialog__header">
                <strong>${text(labels.title)}</strong>
                <input type="search" class="form-control form-control-sm" placeholder="${text(labels.search)}" data-role="search">
                <label class="btn btn-sm btn-primary mb-0">${text(labels.upload)}
                    <input type="file" accept="image/*" hidden data-role="file">
                </label>
                <button type="button" class="btn btn-sm" data-act="close">${text(labels.close)}</button>
            </div>
            <div class="akb-dialog__body">
                <div class="akb-media-grid" data-role="grid"></div>
                <div class="text-secondary p-3" data-role="status"></div>
                <div class="text-center"><button type="button" class="btn btn-sm" data-act="more" hidden>${text(labels.more)}</button></div>
            </div>`;
        document.body.append(dialog);
        this.dialog?.remove();
        this.dialog = dialog;

        const search = dialog.querySelector('[data-role="search"]');
        let timer = null;
        search.addEventListener('input', () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(() => {
                this.query = search.value.trim();
                this.page = 1;
                this.load(true);
            }, 250);
        });
        dialog.querySelector('[data-act="close"]').addEventListener('click', () => dialog.close());
        dialog.querySelector('[data-act="more"]').addEventListener('click', () => {
            this.page += 1;
            this.load(false);
        });
        dialog.querySelector('[data-role="file"]').addEventListener('change', (event) => this.onFile(event));
        dialog.addEventListener('close', () => dialog.remove());
    }

    async load(reset) {
        const grid = this.dialog.querySelector('[data-role="grid"]');
        const status = this.dialog.querySelector('[data-role="status"]');
        const more = this.dialog.querySelector('[data-act="more"]');
        if (reset) grid.replaceChildren();
        status.textContent = this.labelsValue.loading ?? '';

        try {
            const { items, hasMore } = await listMedia(this.listUrlValue, { query: this.query, page: this.page });
            for (const media of items) grid.append(this.card(media));
            status.textContent = grid.children.length === 0 ? (this.labelsValue.empty ?? '') : '';
            more.hidden = !hasMore;
        } catch {
            status.textContent = this.labelsValue.load_error ?? '';
        }
    }

    card(media) {
        const card = document.createElement('div');
        card.className = 'akb-media-card';
        card.innerHTML = `
            <button type="button" class="akb-media-card__pick" title="${text(media.name)}">
                <img src="${text(media.thumbnail)}" alt="" loading="lazy">
                <span>${text(media.name)}</span>
            </button>
            <button type="button" class="btn btn-sm akb-media-card__crop">${text(this.labelsValue.crop)}</button>`;
        card.querySelector('.akb-media-card__pick').addEventListener('click', () => {
            this.set(media.path);
            this.dialog.close();
        });
        card.querySelector('.akb-media-card__crop').addEventListener('click', () => this.cropExisting(media));

        return card;
    }

    // ------------------------------------------------------------------ upload / crop

    async onFile(event) {
        const input = event.target;
        const file = input.files?.[0];
        input.value = '';
        if (!file) return;

        // An upload can be cropped first; cancelling the crop uploads the file as it is.
        let toSend = file;
        if (file.type !== 'image/gif') {
            const cropped = await openCropper({
                src: URL.createObjectURL(file),
                name: file.name,
                mimeType: file.type,
                labels: this.labelsValue,
            });
            toSend = cropped ?? file;
        }

        await this.send(toSend, { name: baseName(file.name) });
    }

    async cropExisting(media) {
        const cropped = await openCropper({
            src: media.original,
            name: media.name || media.path,
            mimeType: media.mimeType || 'image/png',
            labels: this.labelsValue,
        });
        if (cropped) await this.send(cropped, { name: `${media.name ?? baseName(media.path)} (crop)`, source: media.id });
    }

    async send(file, meta) {
        const status = this.dialog.querySelector('[data-role="status"]');
        status.textContent = this.labelsValue.uploading ?? '';
        try {
            const media = await uploadMedia(this.uploadUrlValue, this.csrfValue, file, meta);
            this.set(media.path);
            this.dialog.close();
        } catch (error) {
            status.textContent = error.message;
        }
    }
}

function text(value) {
    const element = document.createElement('span');
    element.textContent = String(value ?? '');

    return element.innerHTML.replaceAll('"', '&quot;');
}

function baseName(name) {
    return String(name ?? '').replace(/\.[a-z0-9]{1,5}$/i, '');
}
