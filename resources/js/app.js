import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

Alpine.plugin(collapse);
Alpine.plugin(focus);

/**
 * Submit-once guard for every public form: disables the button and shows the "sending" label
 * so a slow connection does not create duplicate requests. Exposed on window so forms can
 * spread it into a larger x-data object.
 */
window.sendingForm = () => ({
    sending: false,
    submit(event) {
        if (this.sending) {
            event.preventDefault();
            return;
        }
        this.sending = true;
    },
});
Alpine.data('sendingForm', window.sendingForm);

window.Alpine = Alpine;
Alpine.start();
