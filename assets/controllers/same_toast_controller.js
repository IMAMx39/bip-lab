import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Même id, même contenu : Bip ne réaffiche pas le toast, il fait seulement repartir sa minuterie.
 * Même id, autre contenu : le toast se transforme sur place.
 */
export default class extends Controller {
    same() {
        toast.info('Synchronisation terminée', { id: 'sync', description: '42 fiches à jour' });
    }

    changed() {
        toast.warning('Synchronisation partielle', { id: 'sync', description: '3 fiches en conflit' });
    }
}
