import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Un toast avec deux actions, pour parcourir la pile au clavier.
 */
export default class extends Controller {
    show() {
        toast.warning('Fichier modifié par un autre utilisateur', {
            description: 'Gardez votre version ou rechargez la sienne.',
            duration: null,
            actions: [
                { label: 'Recharger', onClick: () => toast.info('Version de Paul chargée') },
                { label: 'Garder la mienne', onClick: () => toast.success('Votre version est gardée') },
            ],
        });
    }
}
