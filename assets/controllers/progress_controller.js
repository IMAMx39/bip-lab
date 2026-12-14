import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

/**
 * Barre de progression : toast.progress() fait avancer la barre sans réafficher le toast.
 */
export default class extends Controller {
    async run({ currentTarget: button }) {
        button.disabled = true;
        const lots = 8;
        const id = toast.loading('Import des articles…', { progress: 0 });

        for (let lot = 1; lot <= lots; lot++) {
            await wait(400); // un lot importé
            toast.progress(id, (lot / lots) * 100);
        }

        toast.success(`${lots} lots importés`, { id, description: '1 248 articles' });
        button.disabled = false;
    }
}
