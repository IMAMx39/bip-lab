import { Controller } from '@hotwired/stimulus';

/** Distance du haut de la fenêtre sous laquelle un exemple est « en cours de lecture », barre du haut comprise. */
const READING_LINE = 140;

/**
 * « Sur cette page » : met en avant l'exemple en cours de lecture.
 */
export default class extends Controller {
    static targets = ['link'];

    connect() {
        this.render();
    }

    render() {
        const page = document.documentElement;
        const atBottom = window.scrollY > 0 && window.scrollY + window.innerHeight >= page.scrollHeight - 2;
        const read = this.linkTargets.filter((link) => document.querySelector(link.hash).getBoundingClientRect().top <= READING_LINE);
        const current = atBottom ? this.linkTargets.at(-1) : (read.at(-1) ?? this.linkTargets[0]);

        this.linkTargets.forEach((link) => link.toggleAttribute('data-current', link === current));
    }
}
