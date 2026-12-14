import { Controller } from '@hotwired/stimulus';
import { Toaster } from '@imamx95/bip';

const SAMPLES = [
    { type: 'success', title: 'Colis C-1041 validé' },
    { type: 'info', title: 'Tournée 12 chargée', description: '18 arrêts' },
    { type: 'warning', title: 'Adresse incomplète', description: 'Arrêt 7 : pas de code porte' },
    { type: 'error', title: 'Scan refusé', description: 'Code-barres illisible' },
];

/**
 * Bip sans Symfony : la classe Toaster sur n'importe quel élément, avec ses propres options.
 * Ici, une deuxième pile, dans le cadre, à côté de celle de la page.
 */
export default class extends Controller {
    static targets = ['screen'];

    connect() {
        this.count = 0;
        this.toaster = new Toaster(this.screenTarget, { position: 'bottom-center', stack: 'collapsed', maxVisible: 3 });
    }

    disconnect() {
        this.toaster.clear();
    }

    show() {
        this.toaster.show(SAMPLES[this.count++ % SAMPLES.length]);
    }

    clear() {
        this.toaster.clear();
    }
}
