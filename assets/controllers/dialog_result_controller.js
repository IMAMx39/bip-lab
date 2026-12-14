import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Écoute bip:dialog:close : event.detail.returnValue est la valeur du bouton data-bip-dismiss cliqué.
 */
export default class extends Controller {
    closed({ detail: { returnValue } }) {
        if (returnValue) {
            toast.success(`Offre ${returnValue} choisie`, { description: 'Appliquée à la prochaine facture.' });
        } else {
            toast.info('Offre inchangée');
        }
    }
}
