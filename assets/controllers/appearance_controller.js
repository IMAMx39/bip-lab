import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Change les variables CSS de Bip en direct. Dans une application, elles vont dans la feuille de style :
 *     :root { --bip-accent: #0f766e; --bip-radius: 10px; }
 */
export default class extends Controller {
    static targets = ['input', 'output'];

    connect() {
        this.read();
    }

    change({ currentTarget: input }) {
        document.documentElement.style.setProperty(input.name, input.value + (input.dataset.unit ?? ''));
        this.read();
    }

    preview() {
        toast.success('Facture F-2026-118 validée', {
            description: 'Envoyée à compta@client.fr',
            actions: [{ label: 'Ouvrir', onClick: () => toast.info('Facture ouverte') }], // bouton principal : --bip-accent
        });
    }

    reset() {
        this.inputTargets.forEach((input) => document.documentElement.style.removeProperty(input.name));
        this.read();
    }

    /** Affiche les valeurs en cours : celles de bip.css, du thème clair ou sombre, ou celles modifiées ici. */
    read() {
        const style = getComputedStyle(document.documentElement);
        this.inputTargets.forEach((input, index) => {
            const value = style.getPropertyValue(input.name).trim();
            input.value = input.dataset.unit ? parseFloat(value) : value;
            this.outputTargets[index].textContent = value;
        });
    }
}
