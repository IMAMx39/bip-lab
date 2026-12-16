import { Controller } from '@hotwired/stimulus';

const MARKS = 60;

/**
 * Règle graduée au bord droit de l'accueil (grand écran) : position de lecture et début de chaque section.
 */
export default class extends Controller {
    static targets = ['needle', 'marks'];

    connect() {
        this.resize = new ResizeObserver(() => this.draw());
        this.resize.observe(document.body);
    }

    disconnect() {
        this.resize.disconnect();
    }

    draw() {
        const height = document.documentElement.scrollHeight;
        const sections = [...document.querySelectorAll('.section')].map((section) => section.offsetTop / height);
        const mark = (position, name) => {
            const el = document.createElement('i');
            el.className = name;
            el.style.top = `${position * 100}%`;
            return el;
        };

        this.marksTarget.replaceChildren(
            ...Array.from({ length: MARKS + 1 }, (_, i) => mark(i / MARKS, '')),
            ...sections.map((position) => mark(position, 'ruler__section')),
        );
        this.move();
    }

    move() {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        this.needleTarget.style.top = `${(window.scrollY / Math.max(1, scrollable)) * 99.6}%`;
    }

    jump({ clientY }) {
        const { top, height } = this.element.getBoundingClientRect();
        window.scrollTo({ top: ((clientY - top) / height) * (document.documentElement.scrollHeight - window.innerHeight) });
    }
}
