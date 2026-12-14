import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

const MESSAGES = {
    success: ['Client enregistré', 'Dupont SARL, Lyon'],
    error: ['Synchronisation échouée', "Le terminal n'a pas répondu."],
    warning: ['Stock bas', 'ART-1188 : 2 pièces restantes'],
    info: ['Nouvelle version disponible', 'Rechargez la page pour en profiter.'],
    loading: ['Génération du PDF…', 'Un toast de chargement reste affiché jusqu\'à sa fermeture.'],
};

/**
 * toast.success(), toast.error()… depuis JavaScript, sans requête au serveur.
 */
export default class extends Controller {
    show({ params: { type } }) {
        const [title, description] = MESSAGES[type];
        toast[type](title, { description });
    }

    persistent() {
        // Objet complet : duration null garde le toast jusqu'à ce qu'on le ferme
        toast({ type: 'warning', title: 'Inventaire en cours', description: 'Ne fermez pas cet onglet.', duration: null });
    }

    clear() {
        toast.clear();
    }
}
