import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

/**
 * Bac à sable : lit le formulaire, écrit le code PHP et JS du toast, et l'affiche avec toast().
 * Le bouton « Afficher avec PHP » envoie le même formulaire au serveur (PlaygroundToast::toToast()).
 */
export default class extends Controller {
    static targets = ['form', 'php', 'js'];

    connect() {
        this.render();
    }

    show() {
        toast(this.data());
    }

    render() {
        const data = this.data();
        this.phpTarget.textContent = php(data);
        this.jsTarget.textContent = js(data);
    }

    async copy({ params: { lang }, currentTarget: button }) {
        await navigator.clipboard.writeText(this[`${lang}Target`].textContent);
        toast.success('Code copié', { description: lang === 'php' ? 'PHP' : 'JavaScript', duration: 1500 });
        button.blur();
    }

    /** Les champs du formulaire, au format de toast() : seules les options renseignées sont gardées. */
    data() {
        const field = (name) => this.formTarget.elements[`playground[${name}]`];
        const text = (name) => field(name).value.trim();
        const number = (name) => (text(name) === '' ? undefined : Number(text(name)));

        const data = { type: text('type'), title: text('title') || '(sans titre)' };
        if (text('description')) data.description = text('description');
        if (text('id')) data.id = text('id');
        if (field('persistent').checked) data.duration = null;
        else if (number('duration') !== undefined) data.duration = number('duration');
        if (number('progress') !== undefined) data.progress = number('progress');
        if (text('actionLabel') && text('actionUrl')) data.actions = [{ label: text('actionLabel'), url: text('actionUrl') }];
        if (field('sound').checked) data.sound = true;
        if (field('vibrate').checked) data.vibrate = true;

        return data;
    }
}

/** Chaîne entre apostrophes, valable en PHP comme en JavaScript. */
const quote = (value) => `'${value.replaceAll('\\', '\\\\').replaceAll("'", "\\'")}'`;

function php({ type, title, description, id, duration, progress, actions, sound, vibrate }) {
    const lines = [`Toast::${type}(${quote(title)})`];
    if (description) lines.push(`->description(${quote(description)})`);
    if (id) lines.push(`->id(${quote(id)})`);
    if (duration === null) lines.push('->persistent()');
    else if (duration !== undefined) lines.push(`->duration(${duration})`);
    if (progress !== undefined) lines.push(`->progress(${progress})`);
    if (actions) lines.push(`->action(${quote(actions[0].label)}, ${quote(actions[0].url)})`);
    if (sound) lines.push('->sound()');
    if (vibrate) lines.push('->vibrate()');

    return `$this->toast(\n    ${lines.join('\n        ')}\n);`;
}

function js({ type, title, ...options }) {
    const entries = Object.entries(options).map(([key, value]) => {
        if (key === 'actions') {
            return `actions: [{ label: ${quote(value[0].label)}, url: ${quote(value[0].url)} }]`;
        }
        return `${key}: ${typeof value === 'string' ? quote(value) : value}`;
    });
    const extra = entries.length ? `, {\n    ${entries.join(',\n    ')},\n}` : '';

    return `toast.${type}(${quote(title)}${extra});`;
}
