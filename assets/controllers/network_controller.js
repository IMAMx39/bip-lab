import { Controller } from '@hotwired/stimulus';

/**
 * Simule un serveur injoignable : juste avant l'envoi, la requête Turbo est dirigée vers un port fermé.
 * fetch() échoue, Turbo émet turbo:fetch-request-error, et Bip affiche son toast d'erreur réseau.
 */
export default class extends Controller {
    unreachable({ detail: { url } }) {
        url.host = '127.0.0.1:9';
    }
}
