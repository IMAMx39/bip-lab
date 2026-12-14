import { Controller } from '@hotwired/stimulus';
import { toast } from '@imamx95/bip';

export default class extends Controller {
    show() {
        toast.success('Ressort réglé dans bip.yaml', { description: 'Changez stiffness et damping, puis rechargez.' });
    }
}
