import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Le même contenu que le bouton PHP, affiché par toast() : les deux doivent donner le même résultat.
 */
export default class extends Controller {
    show({ params: { title, description } }) {
        toast.info(title, { description });
    }
}
