import { Controller } from '@hotwired/stimulus';
import { Spring, toast } from '@imamx95/bip';

/**
 * Anime le symbole de Bip avec la classe Spring du bundle et le ressort de bip.yaml :
 * le toast monte depuis le bas de l'écran et se pose dans son coin, comme un vrai toast.
 */
export default class extends Controller {
    static targets = ['toast', 'previous'];
    static values = { stiffness: Number, damping: Number };

    connect() {
        const spring = { stiffness: this.stiffnessValue, damping: this.dampingValue };
        this.rise = new Spring(0, (y) => this.toastTarget.setAttribute('transform', `translate(0 ${y})`), spring);
        this.fade = new Spring(0, (opacity) => this.previousTarget.setAttribute('opacity', String(opacity)), spring);
        this.play();
    }

    disconnect() {
        this.rise.stop();
        this.fade.stop();
    }

    play() {
        this.rise.jump(30);
        this.fade.jump(0);
        this.rise.set(0);
        this.fade.set(0.4);
    }

    launch() {
        this.play();
        toast.success('Bip', {
            description: `Raideur ${this.stiffnessValue}, amortissement ${this.dampingValue} : le ressort de bip.yaml.`,
        });
    }
}
