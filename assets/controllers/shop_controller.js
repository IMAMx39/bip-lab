import { Controller } from '@hotwired/stimulus';
import { Toaster, confirm, prefersReducedMotion, prompt } from '@imamx95/bip';

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

/**
 * La boutique fictive de l'accueil. Ses toasts sont ceux de Bip, dans une pile à elle (new Toaster),
 * avec le ressort de bip.yaml, puis celui réglé dans la section « Ressort ».
 */
export default class extends Controller {
    static targets = ['screen', 'page', 'tab', 'address', 'order', 'newOrder', 'source', 'action'];
    static values = { spring: Object, labels: Object };

    connect() {
        this.screenTarget.replaceChildren(); // page remise par le cache de Turbo : ses anciens toasts sont figés
        this.toaster = new Toaster(this.screenTarget, this.options());
        this.playing = true;
        this.playScene();
    }

    disconnect() {
        this.playing = false;
        this.toaster.clear();
    }

    options() {
        return { position: 'bottom-right', maxVisible: 4, spring: this.springValue };
    }

    tune({ detail: { spring } }) {
        this.springValue = spring;
        this.toaster.configure(this.options());
    }

    /** Petite scène d'ouverture, arrêtée au premier clic. */
    async playScene() {
        const toasts = [
            [500, { id: 'stock', type: 'warning', title: 'Stock bas', description: 'Il reste 3 unités de ART-1188.' }],
            [700, { id: 'pdf', type: 'loading', title: 'Génération du PDF…' }],
            [1900, { id: 'pdf', type: 'success', title: 'PDF prêt', description: 'fac-2041.pdf' }],
            [1300, { id: 'order', type: 'success', title: 'Commande enregistrée', description: 'CMD-2041' }],
        ];

        for (const [delay, toast] of toasts) {
            await wait(prefersReducedMotion() ? 0 : delay);
            if (!this.playing) return;
            this.toaster.show({ ...toast, duration: null, sound: false, vibrate: false });
        }
    }

    stopScene() {
        if (!this.playing) return;
        this.playing = false;
        this.toaster.clear();
    }

    open({ params: { page } }) {
        this.show(page);
    }

    show(page) {
        this.pageTargets.forEach((el) => { el.hidden = el.dataset.page !== page; });
        this.tabTargets.forEach((tab) => {
            const current = tab.dataset.shopPageParam === page;
            if (current) {
                tab.setAttribute('aria-current', 'page');
                this.addressTarget.textContent = tab.dataset.address;
            } else {
                tab.removeAttribute('aria-current');
            }
        });
    }

    /** Affiche le lien vers l'exemple complet de l'action lancée. */
    started(name) {
        this.stopScene();
        this.sourceTargets.forEach((link) => { link.hidden = link.dataset.source !== name; });
        this.actionTargets.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.source === name)));
    }

    success() {
        this.started('success');
        this.show('orders');
        this.newOrderTarget.hidden = false;
        this.toaster.show({ type: 'success', title: 'Commande enregistrée', description: 'CMD-2042' });
    }

    error() {
        this.started('error');
        this.toaster.show({ type: 'error', title: 'Synchronisation échouée', description: "Le terminal n'a pas répondu." });
    }

    exception() {
        this.started('exception');
        this.toaster.show({ type: 'warning', title: 'Stock insuffisant', description: 'Il reste 3 unités de ART-1188.' });
    }

    async download({ params: { file = 'fac-2041' } }) {
        this.started('promise');
        const id = `pdf-${file}`;
        this.toaster.show({ id, type: 'loading', title: 'Génération du PDF…' });
        await wait(1600);
        this.toaster.show({ id, type: 'success', title: 'PDF prêt', description: `${file}.pdf` });
    }

    async progress() {
        this.started('progress');
        const run = this.run = (this.run ?? 0) + 1;
        this.toaster.show({ id: 'import', type: 'loading', title: 'Import des articles…', progress: 0 });

        for (const value of [12, 31, 48, 70, 88, 100]) {
            await wait(420);
            if (run !== this.run) return; // l'import a été relancé
            this.toaster.setProgress('import', value);
        }
        await wait(350);
        if (run === this.run) {
            this.toaster.show({ id: 'import', type: 'success', title: 'Import terminé', description: '248 articles' });
        }
    }

    removeFirst({ currentTarget }) {
        this.show('orders');
        const order = this.orderTargets.find((row) => !row.hidden);
        if (order) this.askRemoval(order, currentTarget);
    }

    remove({ currentTarget }) {
        this.askRemoval(currentTarget.closest('[data-shop-target~="order"]'), currentTarget);
    }

    async askRemoval(order, trigger) {
        this.started('confirm');
        const { reference, customer } = order.dataset;
        const { deleteTitle, deleteText, deleteLabel } = this.labelsValue;

        const confirmed = await confirm({
            title: deleteTitle.replace('%reference%', reference),
            message: deleteText.replace('%customer%', customer),
            confirmLabel: deleteLabel,
            danger: true,
            trigger,
        });
        if (!confirmed) return;

        order.hidden = true;
        const restore = () => {
            order.hidden = false;
            this.show('orders');
        };
        this.toaster.show({
            type: 'success', title: 'Commande supprimée', description: reference,
            actions: [{ label: 'Annuler', onClick: restore }],
        });
    }

    async restock({ currentTarget, params: { article } }) {
        this.started('morph');
        const stock = currentTarget.closest('.shop__row').querySelectorAll('[data-stock]');
        const id = `stock-${article}`;
        this.toaster.show({ id, type: 'loading', title: 'Commande au fournisseur…', description: article });
        await wait(1400);

        const quantity = Number(stock[0].textContent) + 20;
        stock.forEach((el) => {
            el.textContent = quantity;
            el.parentElement.classList.remove('shop__low');
        });
        this.toaster.show({ id, type: 'success', title: 'Stock mis à jour', description: `${article} : ${quantity} unités` });
    }

    async write({ currentTarget, params: { customer } }) {
        this.started('prompt');
        const { writeTitle, message, placeholder, send } = this.labelsValue;

        const text = await prompt({
            title: writeTitle.replace('%customer%', customer),
            label: message,
            placeholder,
            required: true,
            multiline: true,
            confirmLabel: send,
            trigger: currentTarget,
        });
        if (text !== null) {
            this.toaster.show({ type: 'success', title: 'Message envoyé', description: customer });
        }
    }
}
