import { Controller } from '@hotwired/stimulus';
import { confirm, label, setLabels } from '@imamx95/bip';

/**
 * label() lit un libellé de Bip ; setLabels() en remplace certains (fusion : les autres ne changent pas).
 */
export default class extends Controller {
    static values = { title: String, custom: Object };

    async custom({ currentTarget }) {
        const page = { confirm: label('confirm'), cancel: label('cancel') };

        setLabels(this.customValue); // { confirm: …, cancel: … }
        await confirm({ title: this.titleValue, trigger: currentTarget });
        setLabels(page); // les libellés de la page reviennent
    }
}
