import { Controller } from '@hotwired/stimulus';

/**
 * Simule une coupure réseau de 3 secondes : Bip écoute les événements offline et online.
 */
export default class extends Controller {
    simulate() {
        window.dispatchEvent(new Event('offline'));
        setTimeout(() => window.dispatchEvent(new Event('online')), 3000);
    }
}
