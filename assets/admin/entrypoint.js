import { Application } from '@hotwired/stimulus';

import './styles/builder.scss';
import BuilderController from './controllers/builder_controller.js';
import HookPickerController from './controllers/hook_picker_controller.js';
import MediaCropperController from './controllers/media_cropper_controller.js';
import MediaPickerController from './controllers/media_picker_controller.js';
import PreviewController from './controllers/preview_controller.js';

// A dedicated Stimulus application: the plugin controllers are registered here so they do not
// depend on the host application's controllers.json.
const application = Application.start();
application.register('akawaka-cms-builder', BuilderController);
application.register('akawaka-cms-preview', PreviewController);
application.register('akawaka-cms-hook-picker', HookPickerController);
application.register('akawaka-cms-media-picker', MediaPickerController);
application.register('akawaka-cms-media-cropper', MediaCropperController);

window.AkawakaCmsStimulus = application;
