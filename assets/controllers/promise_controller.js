import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * toast.promise() : un toast de chargement le temps de la requête, puis succès ou erreur.
 */
export default class extends Controller {
    static values = { url: String };

    async run({ params: { fail } }) {
        const request = fetch(fail ? `${this.urlValue}?fail=1` : this.urlValue, { method: 'POST' })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw new Error(data.error);

                return data;
            });

        try {
            await toast.promise(request, {
                loading: 'Export en cours…',
                success: (data) => ({ title: 'Export prêt', description: data.file }),
                error: (error) => ({ title: "L'export a échoué", description: error.message }),
            });
        } catch {
            // L'erreur est déjà affichée dans le toast
        }
    }
}
