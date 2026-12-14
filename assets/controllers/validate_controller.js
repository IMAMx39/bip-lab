import { Controller } from '@hotwired/stimulus';
import { confirm, toast } from '@imamx95/bip';

/**
 * confirm() renvoie une promesse : true si l'utilisateur confirme, false sinon.
 */
export default class extends Controller {
    async validate({ currentTarget }) {
        const ok = await confirm({
            title: 'Valider la facture F-2026-119 ?',
            message: 'Elle ne pourra plus être modifiée.',
            confirmLabel: 'Valider',
            trigger: currentTarget,
        });

        if (ok) toast.success('Facture validée');
    }

    async discard({ currentTarget }) {
        const ok = await confirm({
            title: 'Supprimer le brouillon ?',
            message: 'Les 3 lignes saisies seront perdues.',
            confirmLabel: 'Supprimer',
            cancelLabel: 'Garder',
            danger: true,
            trigger: currentTarget,
        });

        toast.info(ok ? 'Brouillon supprimé' : 'Brouillon gardé');
    }
}
