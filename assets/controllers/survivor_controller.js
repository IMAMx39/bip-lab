import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Le conteneur des toasts est data-turbo-permanent : Turbo le garde d'une page à l'autre.
 */
export default class extends Controller {
    show() {
        toast.info('Je reste affiché', { id: 'survivor', description: 'Changez de page avec le lien : je suis toujours là.', duration: null });
    }
}
