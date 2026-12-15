import { Controller } from '@hotwired/stimulus';
import { confirm, toast } from '@imamx95/bip';

/**
 * confirm() renvoie une promesse : true si l'utilisateur confirme, false sinon.
 */
export default class extends Controller {
    static values = { labels: Object };

    async validate({ currentTarget }) {
        const ok = await confirm({
            title: this.labelsValue.approveTitle,
            message: this.labelsValue.approveMessage,
            confirmLabel: this.labelsValue.approve,
            trigger: currentTarget,
        });

        if (ok) toast.success('Facture validée');
    }

    async discard({ currentTarget }) {
        const ok = await confirm({
            title: this.labelsValue.discardTitle,
            message: this.labelsValue.discardMessage,
            confirmLabel: this.labelsValue.discard,
            cancelLabel: this.labelsValue.keep,
            danger: true,
            trigger: currentTarget,
        });

        toast.info(ok ? 'Brouillon supprimé' : 'Brouillon gardé');
    }
}
