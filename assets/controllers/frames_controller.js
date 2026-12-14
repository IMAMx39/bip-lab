import { Controller } from '@hotwired/stimulus';

/**
 * Ouvre les iframes dans le thème du lab, et les recharge quand il change.
 */
export default class extends Controller {
    static targets = ['frame'];

    connect() {
        this.load();
    }

    load() {
        const dark = document.documentElement.dataset.theme === 'dark'
            || (!document.documentElement.dataset.theme && window.matchMedia('(prefers-color-scheme: dark)').matches);

        this.frameTargets.forEach((frame) => {
            const url = new URL(frame.dataset.src, window.location.href);
            url.searchParams.set('theme', dark ? 'dark' : 'light');
            frame.src = url;
        });
    }
}
