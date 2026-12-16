import { Controller } from '@hotwired/stimulus';
import { Spring } from '@imamx95/bip';

const HEIGHT = 400;
const MARGIN = 24;
const FLOOR = HEIGHT - 38;
const DURATION = 1.2; // secondes affichées sur la courbe
const STEP = 1 / 240; // le pas de calcul de Spring
const SETTLED = 0.01; // à moins de 1 % de la position finale, le toast est posé

/**
 * Règle le ressort et trace sa courbe, calculée avec la classe Spring du bundle.
 * L'événement spring-lab:change transmet le réglage à la boutique de l'accueil.
 */
export default class extends Controller {
    static targets = ['plot', 'track', 'toast', 'stiffness', 'damping', 'stiffnessOutput', 'dampingOutput', 'overshoot', 'settle', 'yaml', 'preset'];
    static values = { finalPosition: String };

    connect() {
        this.mover = new Spring(1, (value) => { this.toastTarget.style.transform = `translateX(${value * this.travel}px)`; }, this.spring);
        this.resize = new ResizeObserver(() => {
            this.draw();
            if (!this.mover.isAnimating) this.mover.jump(1);
        });
        this.resize.observe(this.trackTarget);
        this.update();
    }

    disconnect() {
        this.resize.disconnect();
        this.mover.stop();
    }

    get spring() {
        return { stiffness: Number(this.stiffnessTarget.value), damping: Number(this.dampingTarget.value) };
    }

    /** Distance parcourue par le toast : il reste de la place à droite pour le dépassement. */
    get travel() {
        return Math.max(40, (this.trackTarget.clientWidth - this.toastTarget.offsetWidth - MARGIN) * 0.62);
    }

    choose({ params: { stiffness, damping } }) {
        this.stiffnessTarget.value = stiffness;
        this.dampingTarget.value = damping;
        this.update();
        this.play();
    }

    play() {
        this.mover.stop();
        this.mover.config = { ...this.mover.config, ...this.spring };
        this.mover.jump(0);
        this.mover.set(1);
    }

    update() {
        const { stiffness, damping } = this.spring;
        this.stiffnessOutputTarget.textContent = stiffness;
        this.dampingOutputTarget.textContent = damping;
        this.yamlTarget.textContent = `bip:\n    spring:\n        stiffness: ${stiffness}\n        damping: ${damping}`;
        this.presetTargets.forEach((button) => {
            const { springLabStiffnessParam, springLabDampingParam } = button.dataset;
            button.setAttribute('aria-pressed', String(Number(springLabStiffnessParam) === stiffness && Number(springLabDampingParam) === damping));
        });
        this.draw();
        this.dispatch('change', { detail: { spring: this.spring } });
    }

    simulate() {
        const spring = new Spring(0, () => {}, this.spring);
        spring.target = 1;
        const points = [[0, 0]];
        let highest = 0;
        let settledAt = 0;

        for (let time = STEP; time < 12; time += STEP) {
            spring.step(STEP);
            highest = Math.max(highest, spring.value);
            if (Math.abs(spring.value - 1) > SETTLED) settledAt = time;
            if (time <= DURATION) points.push([time, spring.value]);
        }

        return { points, overshoot: Math.max(0, highest - 1), settledAt };
    }

    draw() {
        const { points, overshoot, settledAt } = this.simulate();
        const width = this.plotTarget.clientWidth;
        const x = (time) => MARGIN + (time / DURATION) * (width - 2 * MARGIN);
        const y = (value) => FLOOR - (value * (FLOOR - 38)) / 1.75;

        let axis = '';
        for (let tenth = 0; tenth <= 12; tenth++) {
            const major = tenth % 4 === 0;
            axis += `<path class="axis" d="M${x(tenth / 10)} ${FLOOR}V${major ? 0 : FLOOR - 7}"/>`;
            if (major) {
                const anchor = { 0: 'start', 12: 'end' }[tenth] ?? 'middle';
                axis += `<text x="${x(tenth / 10)}" y="${HEIGHT - 14}" text-anchor="${anchor}">${tenth * 100} ms</text>`;
            }
        }
        const curve = points.map(([time, value]) => `${x(time).toFixed(1)} ${y(value).toFixed(1)}`).join('L');
        this.plotTarget.innerHTML = `${axis}<path class="floor" d="M0 ${FLOOR}H${width}"/><path class="goal" d="M0 ${y(1)}H${width}"/>`
            + `<text x="${width - 32}" y="${y(1) + 66}" text-anchor="end"></text><path class="curve" d="M${curve}"/>`;
        this.plotTarget.querySelector('text:last-of-type').textContent = this.finalPositionValue;

        const { lang } = document.documentElement;
        this.overshootTarget.textContent = overshoot.toLocaleString(lang, { style: 'percent', maximumFractionDigits: 1 });
        this.settleTarget.textContent = settledAt < 1
            ? `${Math.round(settledAt * 1000)} ms`
            : `${settledAt.toLocaleString(lang, { maximumFractionDigits: 1 })} s`;
        this.trackTarget.style.setProperty('--goal', `${MARGIN + this.travel + this.toastTarget.offsetWidth}px`);
    }
}
