import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

const TITLES = { success: 'Colis validé', error: 'Code-barres inconnu', warning: 'Colis déjà scanné', info: 'Nouvelle tournée' };

/**
 * Un son par type, et toast.mute() pour que l'utilisateur coupe tout (choix gardé dans le navigateur).
 */
export default class extends Controller {
    static targets = ['mute'];
    static values = { labels: Object };

    connect() {
        this.render();
    }

    play({ params: { type } }) {
        toast[type](TITLES[type], { sound: true, vibrate: true });
    }

    toggle() {
        toast.mute(!toast.mute());
        this.render();
    }

    render() {
        const muted = toast.mute();
        this.muteTarget.textContent = muted ? this.labelsValue.unmute : this.labelsValue.mute;
        this.muteTarget.setAttribute('aria-pressed', String(muted));
    }
}
