import { Controller } from '@hotwired/stimulus';
import { confirm, label, setLabels } from '@imamx95/bip';

/**
 * label() lit un libellé de Bip ; setLabels() en remplace certains (fusion : les autres ne changent pas).
 */
export default class extends Controller {
    async custom({ currentTarget }) {
        const page = { confirm: label('confirm'), cancel: label('cancel') };

        setLabels({ confirm: 'Oui, envoyer', cancel: 'Pas maintenant' });
        await confirm({ title: 'Envoyer la facture au client ?', trigger: currentTarget });
        setLabels(page); // les libellés de la page reviennent
    }
}
