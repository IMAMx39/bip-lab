import './stimulus_bootstrap.js';
import './styles/app.css';
import './styles/home.css';

/*
 * Turbo ne reconnaît un retour sur la même page que si l'URL est identique, ancre comprise. Après un clic dans
 * « Sur cette page », l'URL a une ancre que la redirection n'a pas : sans ce réglage, la page remonterait en haut.
 */
document.addEventListener('turbo:before-fetch-response', ({ target, detail: { fetchResponse } }) => {
    if (target instanceof HTMLFormElement && fetchResponse.redirected && fetchResponse.location.pathname === location.pathname) {
        target.dataset.turboAction = 'replace';
    }
});
