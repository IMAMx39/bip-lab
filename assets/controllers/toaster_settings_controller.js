import { Controller } from '@hotwired/stimulus';
import { getActiveToaster, toast } from '@imamx95/bip';

/**
 * Change les réglages du toaster de la page jusqu'au prochain rechargement complet.
 * Dans une application, ils vont dans bip.yaml : position, stack, max_visible et durations.
 */
export default class extends Controller {
    position({ params: { value }, currentTarget }) {
        this.configure({ position: value }, currentTarget);
        toast.info(`position: ${value}`);
    }

    stack({ params: { value }, currentTarget }) {
        this.configure({ stack: value }, currentTarget);
        this.burst();
    }

    maxVisible({ params: { value }, currentTarget }) {
        this.configure({ maxVisible: value }, currentTarget);
        this.burst();
    }

    durations({ params: { value }, currentTarget }) {
        // Millisecondes par type ; null garde le toast jusqu'à sa fermeture
        const durations = {
            short: { success: 1500, info: 1500, warning: 2500, error: 3000 },
            default: { success: 4000, info: 4000, warning: 6000, error: 8000 },
            long: { success: 10000, info: 10000, warning: 15000, error: null },
        }[value];
        this.configure({ durations }, currentTarget);
        this.burst();
    }

    burst() {
        toast.success('Commande C-1041 expédiée');
        toast.warning('Stock bas', { description: 'ART-1188 : 2 pièces restantes' });
        toast.info('Nouveau message de Dupont SARL');
        toast.error('Paiement refusé', { description: 'Carte se terminant par 4242' });
    }

    configure(options, button) {
        const toaster = getActiveToaster();
        toaster.configure({ ...toaster.options, ...options });

        button.closest('[role="group"]').querySelectorAll('button').forEach((other) => {
            other.setAttribute('aria-pressed', String(other === button));
        });
    }
}
