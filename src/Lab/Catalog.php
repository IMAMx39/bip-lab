<?php

declare(strict_types=1);

namespace App\Lab;

/**
 * Les exemples du lab, par catégorie. Chaque exemple affiche son code (méthodes, classes, fichiers)
 * à côté de son gabarit, qui est à la fois montré et rendu : le code affiché est celui qui s'exécute.
 */
final class Catalog
{
    /**
     * @return array<string, array{title: string, icon: string, summary: string, examples: list<array{id: string, title: string, text: string, code: list<string>, template: string, needs?: string, wide?: bool}>}>
     */
    public static function categories(): array
    {
        return [
            'bac-a-sable' => [
                'title' => 'Bac à sable',
                'icon' => '✎',
                'summary' => 'Composez un toast, affichez-le, copiez son code PHP et JavaScript.',
                'examples' => [
                    ['id' => 'playground', 'title' => 'Composer un toast', 'text' => 'Chaque option de Bip a son champ. « Afficher avec JS » appelle toast() dans le navigateur ; « Afficher avec PHP » envoie le formulaire au serveur, qui répond avec toastStream(). Les deux toasts sont identiques.', 'code' => ['App\Lab\PlaygroundToast', 'App\Controller\Example\PlaygroundController::show', 'assets/controllers/playground_controller.js'], 'template' => 'example/bac-a-sable/_playground.html.twig', 'wide' => true],
                ],
            ],
            'toasts' => [
                'title' => 'Toasts',
                'icon' => '◉',
                'summary' => 'addFlash(), objet Toast, service Toaster, transformation sur place, annulation protégée par CSRF.',
                'examples' => [
                    ['id' => 'flash', 'title' => 'addFlash() devient un toast', 'text' => 'Rien à changer dans vos contrôleurs : les flashes success, danger, warning et notice s\'affichent en toasts après la redirection.', 'code' => ['App\Controller\Example\ToastController::flash'], 'template' => 'example/toasts/_flash.html.twig'],
                    ['id' => 'toast', 'title' => 'L\'objet Toast', 'text' => 'Description, bouton d\'action et toast persistant, avec ToastTrait.', 'code' => ['App\Controller\Example\ToastController::invoice'], 'template' => 'example/toasts/_toast.html.twig'],
                    ['id' => 'service', 'title' => 'Depuis un service', 'text' => 'Le service Toaster s\'injecte partout : gestionnaire de formulaire, listener, service métier. Le toast s\'affiche à la page suivante, comme un addFlash().', 'code' => ['App\Inventory\LowStockNotifier', 'App\Controller\Example\ToastController::inventory'], 'template' => 'example/toasts/_service.html.twig'],
                    ['id' => 'morph', 'title' => 'Même id : le toast se transforme', 'text' => 'Un toast renvoyé avec le même id remplace le précédent sur place : lancez l\'import, puis terminez-le.', 'code' => ['App\Controller\Example\ToastController::importStart', 'App\Controller\Example\ToastController::importDone'], 'template' => 'example/toasts/_morph.html.twig'],
                    ['id' => 'undo', 'title' => 'Supprimer, puis annuler', 'text' => 'Le bouton Annuler du toast envoie un POST protégé par un jeton CSRF, généré par Bip.', 'code' => ['App\Controller\Example\ToastController::delete', 'App\Controller\Example\ToastController::restore'], 'template' => 'example/toasts/_undo.html.twig'],
                ],
            ],
            'javascript' => [
                'title' => 'API JavaScript',
                'icon' => '{}',
                'summary' => 'toast(), toast.promise(), toast.progress(), actions onClick, événement bip:toast.',
                'examples' => [
                    ['id' => 'types', 'title' => 'toast() et ses cinq types', 'text' => 'import { toast } from \'@imamx95/bip\' : success, error, warning, info, loading, un toast persistant (duration: null), toast.dismiss(id) pour en fermer un, toast.clear() pour tous.', 'code' => ['assets/controllers/toast_types_controller.js'], 'template' => 'example/javascript/_types.html.twig'],
                    ['id' => 'promise', 'title' => 'toast.promise()', 'text' => 'Un toast de chargement le temps de la requête fetch(), transformé en succès ou en erreur avec le message renvoyé par le serveur.', 'code' => ['assets/controllers/promise_controller.js', 'App\Controller\Example\JavascriptController::export'], 'template' => 'example/javascript/_promise.html.twig'],
                    ['id' => 'progress', 'title' => 'Barre de progression', 'text' => 'toast.progress(id, valeur) fait avancer la barre sans réafficher le toast ; le même id le transforme ensuite en succès.', 'code' => ['assets/controllers/progress_controller.js'], 'template' => 'example/javascript/_progress.html.twig'],
                    ['id' => 'action', 'title' => 'Action côté client', 'text' => 'Le bouton Annuler du toast appelle une fonction (onClick) au lieu d\'ouvrir une URL.', 'code' => ['assets/controllers/client_action_controller.js'], 'template' => 'example/javascript/_action.html.twig'],
                    ['id' => 'standalone', 'title' => 'Sans Symfony : new Toaster()', 'text' => 'La classe Toaster fonctionne sur n\'importe quel élément, sans le bundle ni Stimulus. Ici, une deuxième pile dans un cadre, repliée, avec ses propres options.', 'code' => ['assets/controllers/standalone_controller.js'], 'template' => 'example/javascript/_standalone.html.twig'],
                    ['id' => 'event', 'title' => 'Sans import : l\'événement bip:toast', 'text' => 'Un script qui ne charge pas Bip (widget tiers, ancien code) affiche un toast avec un CustomEvent sur window.', 'code' => [], 'template' => 'example/javascript/_event.html.twig'],
                ],
            ],
            'turbo-stream' => [
                'title' => 'Sans rechargement',
                'icon' => '↯',
                'summary' => 'Réponses Turbo Stream et Turbo Frames : le toast arrive, la page ne bouge pas.',
                'examples' => [
                    ['id' => 'stream', 'title' => 'toastStream()', 'text' => 'Le formulaire est envoyé par Turbo ; la réponse Turbo Stream affiche le toast sans recharger.', 'code' => ['App\Controller\Example\StreamController::addToCart'], 'template' => 'example/turbo-stream/_stream.html.twig'],
                    ['id' => 'line', 'title' => 'Une ligne et son toast', 'text' => 'Un même Turbo Stream ajoute la ligne au tableau et affiche le toast, avec bip_toast_stream().', 'code' => ['App\Controller\Example\StreamController::addLine', 'templates/example/turbo-stream/line_added.stream.html.twig'], 'template' => 'example/turbo-stream/_line.html.twig'],
                    ['id' => 'frame', 'title' => 'Dans une Turbo Frame', 'text' => 'Le formulaire est dans une <turbo-frame> : la réponse met à jour la frame et affiche le toast. Une erreur 403 ou 500 garde le contenu de la frame au lieu d\'afficher « Content missing ».', 'code' => ['App\Controller\Example\StreamController::reserve', 'templates/example/turbo-stream/stock_reserved.stream.html.twig', 'templates/example/turbo-stream/_stock.html.twig'], 'template' => 'example/turbo-stream/_frame.html.twig'],
                ],
            ],
            'confirmations' => [
                'title' => 'Confirmations et dialogues',
                'icon' => '◫',
                'summary' => 'data-bip-confirm, data-turbo-confirm, confirm() et prompt() en JavaScript, <twig:Bip:Dialog>.',
                'examples' => [
                    ['id' => 'bip-confirm', 'title' => 'data-bip-confirm', 'text' => 'Une confirmation déclarative sur un formulaire, un bouton ou un lien, sans JavaScript à écrire.', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_bip_confirm.html.twig'],
                    ['id' => 'turbo-confirm', 'title' => 'data-turbo-confirm', 'text' => 'L\'attribut de Turbo ouvre le dialogue Bip au lieu de la boîte confirm() du navigateur.', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_turbo_confirm.html.twig'],
                    ['id' => 'confirm-js', 'title' => 'confirm() en JavaScript', 'text' => 'confirm() renvoie une promesse : true si l\'utilisateur confirme. Options : confirmLabel, cancelLabel, danger, trigger.', 'code' => ['assets/controllers/validate_controller.js'], 'template' => 'example/confirmations/_confirm_js.html.twig'],
                    ['id' => 'dialog-events', 'title' => 'Dialogue : taille et valeur de retour', 'text' => '<twig:Bip:Dialog size="lg">. La valeur du bouton data-bip-dismiss cliqué arrive dans l\'événement bip:dialog:close.', 'code' => ['assets/controllers/dialog_result_controller.js'], 'template' => 'example/confirmations/_dialog_events.html.twig'],
                    ['id' => 'dialog-terms', 'title' => 'Dialogue sans croix et bip:dialog:open', 'text' => 'Avec :closable="false", pas de bouton × : l\'utilisateur choisit dans le pied. bip:dialog:open et bip:dialog:close encadrent la lecture.', 'code' => ['assets/controllers/terms_controller.js'], 'template' => 'example/confirmations/_dialog_terms.html.twig'],
                    ['id' => 'dialog', 'title' => 'Formulaire dans un dialogue', 'text' => 'Envoyez le formulaire vide : le dialogue se rouvre de lui-même avec les erreurs.', 'code' => ['App\Controller\Example\ConfirmController::contact', 'App\Form\ContactType::buildForm'], 'template' => 'example/confirmations/_dialog.html.twig'],
                    ['id' => 'prompt', 'title' => 'prompt() : demander une valeur', 'text' => 'Le motif du refus est demandé dans un dialogue Bip, puis envoyé avec le formulaire. La quantité utilise type: \'number\' et validate : l\'erreur s\'affiche sous le champ.', 'code' => ['App\Controller\Example\ConfirmController::refuse', 'assets/controllers/reason_controller.js', 'assets/controllers/quantity_controller.js'], 'template' => 'example/confirmations/_prompt.html.twig'],
                ],
            ],
            'alertes' => [
                'title' => 'Alertes',
                'icon' => '▭',
                'summary' => 'Le composant <twig:Bip:Alert>, dans la page.',
                'examples' => [
                    ['id' => 'alert', 'title' => '<twig:Bip:Alert>', 'text' => 'Un message qui reste dans la page, avec ou sans titre, refermable ou non.', 'code' => [], 'template' => 'example/alertes/_alert.html.twig'],
                ],
            ],
            'erreurs' => [
                'title' => 'Erreurs automatiques',
                'icon' => '⚠',
                'summary' => '500, 403, 401, serveur injoignable et hors ligne : un toast sans une ligne de code.',
                'examples' => [
                    ['id' => 'http', 'title' => 'Réponses d\'erreur', 'text' => 'Le contrôleur échoue ; Bip garde la page et affiche le toast qui correspond au statut.', 'code' => ['App\Controller\Example\ErrorController::serverError', 'App\Controller\Example\ErrorController::forbidden', 'App\Controller\Example\ErrorController::unauthorized'], 'template' => 'example/erreurs/_http.html.twig'],
                    ['id' => 'network', 'title' => 'Serveur injoignable', 'text' => 'La requête n\'atteint pas le serveur (coupure, serveur arrêté) : Bip affiche « Impossible de joindre le serveur ». Ici, la panne est simulée en dirigeant la requête vers un port fermé.', 'code' => ['assets/controllers/network_controller.js'], 'template' => 'example/erreurs/_network.html.twig'],
                ],
            ],
            'exceptions' => [
                'title' => 'Exceptions métier',
                'icon' => '⊘',
                'summary' => 'Une règle métier refusée s\'affiche en toast, sans try/catch.',
                'examples' => [
                    ['id' => 'config', 'title' => 'Déclarée dans bip.exceptions', 'text' => 'Le domaine ne dépend pas de Bip. Avec Turbo, la page et la saisie restent en place ; sans Turbo, retour à la page précédente.', 'code' => ['App\Controller\Example\OrderController::order', 'App\Domain\Stock::reserve', 'App\Domain\StockInsuffisant', 'config/packages/bip.yaml'], 'template' => 'example/exceptions/_config.html.twig'],
                    ['id' => 'toastable', 'title' => 'ToastableException', 'text' => 'L\'exception choisit elle-même son toast.', 'code' => ['App\Controller\Example\OrderController::cancel', 'App\Domain\CommandeVerrouillee'], 'template' => 'example/exceptions/_toastable.html.twig'],
                ],
            ],
            'temps-reel' => [
                'title' => 'Temps réel',
                'icon' => '⇄',
                'summary' => 'Mercure et Messenger : un toast qui arrive d\'un worker.',
                'examples' => [
                    ['id' => 'push', 'title' => 'ToastPublisher::push()', 'text' => 'Le worker Messenger envoie le toast 3 secondes plus tard, par Mercure, sur votre topic privé.', 'code' => ['App\Controller\Example\RealtimeController::later', 'App\MessageHandler\PushToastHandler::__invoke'], 'template' => 'example/temps-reel/_push.html.twig', 'needs' => 'user'],
                    ['id' => 'stamp', 'title' => 'ToastStamp : fin de tâche', 'text' => 'Le toast de chargement se transforme en succès ou en erreur quand le worker a fini. Le handler ne connaît pas Bip.', 'code' => ['App\Controller\Example\RealtimeController::export', 'App\MessageHandler\ExportClientsHandler::__invoke'], 'template' => 'example/temps-reel/_stamp.html.twig', 'needs' => 'user'],
                    ['id' => 'progress', 'title' => 'Import avec progression', 'text' => 'Le worker renvoie le même toast avec une autre progression après chaque lot : la barre avance, puis le toast devient un succès.', 'code' => ['App\Controller\Example\RealtimeController::import', 'App\MessageHandler\ImportArticlesHandler::__invoke'], 'template' => 'example/temps-reel/_progress.html.twig', 'needs' => 'user'],
                    ['id' => 'command', 'title' => 'bip:toast depuis le terminal', 'text' => 'Envoyez-vous un toast depuis un terminal, pour essayer Mercure sans écrire de code.', 'code' => [], 'template' => 'example/temps-reel/_command.html.twig', 'needs' => 'user'],
                ],
            ],
            'live' => [
                'title' => 'Live Components',
                'icon' => '◈',
                'summary' => 'Un toast depuis une #[LiveAction], avec LiveToastTrait.',
                'examples' => [
                    ['id' => 'live', 'title' => 'LiveToastTrait', 'text' => 'Le toast arrive avec la réponse du composant, sans JavaScript.', 'code' => ['App\Twig\Components\Cart', 'templates/components/Cart.html.twig'], 'template' => 'example/live/_live.html.twig'],
                ],
            ],
            'securite' => [
                'title' => 'Connexion et sécurité',
                'icon' => '⚿',
                'summary' => 'Bienvenue, déconnexion, page protégée, switch_user.',
                'examples' => [
                    ['id' => 'login', 'title' => 'Connexion et déconnexion', 'text' => 'Bip affiche « Bienvenue » à la connexion et « Vous êtes déconnecté » à la déconnexion. Mot de passe : demo.', 'code' => ['config/packages/security.yaml'], 'template' => 'example/securite/_login.html.twig'],
                    ['id' => 'protected', 'title' => 'Page protégée et switch_user', 'text' => 'Sans être connecté, la page protégée redirige vers la connexion avec un toast. Alice peut prendre le compte de Bob.', 'code' => ['App\Controller\SecurityController::account'], 'template' => 'example/securite/_protected.html.twig'],
                ],
            ],
            'son' => [
                'title' => 'Son et vibration',
                'icon' => '♪',
                'summary' => 'Un signal par type, pour les terminaux et les entrepôts : par toast, par page, silent(), toast.mute().',
                'examples' => [
                    ['id' => 'scan', 'title' => 'Forcer le son d\'un toast', 'text' => 'bip.feedback est désactivé dans ce lab : sound() et vibrate() le forcent pour un toast. La vibration ne fonctionne que sur Android.', 'code' => ['App\Controller\Example\FeedbackController::scan'], 'template' => 'example/son/_scan.html.twig'],
                    ['id' => 'terminal', 'title' => 'Son pour toute une page', 'text' => 'bip_toaster(sound: true) active le signal de chaque toast de la page, par exemple sur un terminal d\'entrepôt. bip.feedback.types choisit les types qui sonnent ; silent() coupe un toast précis.', 'code' => ['templates/lab/_toaster.html.twig', 'App\Controller\Example\FeedbackController::terminal', 'App\Controller\Example\FeedbackController::save', 'config/packages/bip.yaml'], 'template' => 'example/son/_terminal.html.twig'],
                    ['id' => 'mute', 'title' => 'Un son par type, et toast.mute()', 'text' => 'Écoutez les quatre signaux, puis coupez le son : le choix est gardé dans le navigateur, même pour les toasts qui forcent le son.', 'code' => ['assets/controllers/mute_controller.js'], 'template' => 'example/son/_mute.html.twig'],
                ],
            ],
            'apparence' => [
                'title' => 'Apparence',
                'icon' => '◐',
                'summary' => 'Thème clair ou sombre, Bootstrap et Tailwind, animations réduites, variables CSS --bip-*.',
                'examples' => [
                    ['id' => 'theme', 'title' => 'Clair, sombre ou automatique', 'text' => 'Bip suit prefers-color-scheme ; data-theme="dark" ou "light" sur <html> force le thème. Avec Bootstrap ou Tailwind, bip-bootstrap.css et bip-tailwind.css suivent leur propre mode sombre.', 'code' => ['assets/controllers/theme_controller.js', 'templates/lab/_theme_switch.html.twig', 'templates/lab/_theme_script.html.twig'], 'template' => 'example/apparence/_theme.html.twig'],
                    ['id' => 'frameworks', 'title' => 'Bootstrap et Tailwind', 'text' => 'bip-bootstrap.css et bip-tailwind.css relient Bip aux variables du framework : police, arrondis, ombre, couleurs et mode sombre (data-bs-theme, classe dark). Chaque framework est chargé dans une iframe, pour ne pas changer le style du lab.', 'code' => ['assets/frame-bootstrap.js', 'assets/frame-tailwind.js', 'templates/frame/tailwind.html.twig', 'assets/controllers/frame_theme_controller.js', 'importmap.php'], 'template' => 'example/apparence/_frameworks.html.twig', 'wide' => true],
                    ['id' => 'motion', 'title' => 'Animations réduites', 'text' => 'Avec prefers-reduced-motion: reduce, toasts et dialogues apparaissent sans ressort. Pour essayer : DevTools, menu ⋮ > More tools > Rendering > Emulate CSS media feature prefers-reduced-motion.', 'code' => ['assets/controllers/motion_controller.js'], 'template' => 'example/apparence/_motion.html.twig'],
                    ['id' => 'variables', 'title' => 'Variables CSS', 'text' => 'Couleurs et dimensions sont des variables --bip-* : changez-les ici en direct, puis recopiez-les dans votre feuille de style.', 'code' => ['assets/controllers/appearance_controller.js'], 'template' => 'example/apparence/_variables.html.twig'],
                ],
            ],
            'cas-limites' => [
                'title' => 'Cas limites',
                'icon' => '◬',
                'summary' => 'Rafale, contenu difficile, onglet caché, plusieurs onglets, clavier : ce qui casse souvent.',
                'examples' => [
                    ['id' => 'burst', 'title' => 'Rafale de 20 toasts', 'text' => 'Seuls max_visible toasts restent à l\'écran (5 par défaut). Avec le son, une rafale ne fait qu\'un signal.', 'code' => ['assets/controllers/burst_controller.js'], 'template' => 'example/cas-limites/_burst.html.twig'],
                    ['id' => 'content', 'title' => 'Contenu difficile', 'text' => 'Texte long, mot sans espace, HTML, emojis, arabe : le même contenu envoyé par JavaScript et par PHP. Le HTML doit rester du texte.', 'code' => ['App\Controller\Example\EdgeCaseController', 'assets/controllers/hard_content_controller.js'], 'template' => 'example/cas-limites/_content.html.twig'],
                    ['id' => 'same', 'title' => 'Le même toast, deux fois', 'text' => 'Même id et même contenu : le toast ne bouge pas, sa minuterie repart. Même id et autre contenu : il se transforme.', 'code' => ['assets/controllers/same_toast_controller.js'], 'template' => 'example/cas-limites/_same.html.twig'],
                    ['id' => 'navigation', 'title' => 'Changer de page', 'text' => 'Le conteneur des toasts est permanent pour Turbo : un toast affiché survit à la navigation.', 'code' => ['assets/controllers/survivor_controller.js'], 'template' => 'example/cas-limites/_navigation.html.twig'],
                    ['id' => 'hidden', 'title' => 'Onglet caché', 'text' => 'Lancez le compte à rebours, passez sur un autre onglet, revenez après 10 secondes : le toast vous attend.', 'code' => ['assets/controllers/hidden_tab_controller.js'], 'template' => 'example/cas-limites/_hidden.html.twig'],
                    ['id' => 'tabs', 'title' => 'Plusieurs onglets', 'text' => 'Ouvrez un 2e onglet, puis demandez un toast au worker : Mercure l\'affiche dans tous les onglets de l\'utilisateur.', 'code' => ['App\Controller\Example\RealtimeController::later'], 'template' => 'example/cas-limites/_tabs.html.twig', 'needs' => 'user'],
                    ['id' => 'keyboard', 'title' => 'Au clavier', 'text' => 'Sans souris : vérifiez chaque point de la liste.', 'code' => ['assets/controllers/keyboard_controller.js'], 'template' => 'example/cas-limites/_keyboard.html.twig'],
                ],
            ],
            'reglages' => [
                'title' => 'Réglages',
                'icon' => '⚙',
                'summary' => 'bip.yaml, position, pile repliée, durées, ressort, langues, libellés, options à couper.',
                'examples' => [
                    ['id' => 'config', 'title' => 'config/packages/bip.yaml', 'text' => 'Modifiez ce fichier puis rechargez la page : en mode dev, Symfony applique le changement aussitôt. Essayez damping: 12 pour plus de rebond.', 'code' => ['config/packages/bip.yaml'], 'template' => 'example/reglages/_config.html.twig'],
                    ['id' => 'toaster', 'title' => 'Position, pile, nombre visible, durées', 'text' => 'Essayez les options position, stack, max_visible et durations de bip.yaml sans recharger. Avec stack: collapsed, la pile se déplie au survol.', 'code' => ['assets/controllers/toaster_settings_controller.js'], 'template' => 'example/reglages/_toaster.html.twig'],
                    ['id' => 'locale', 'title' => 'Langue', 'text' => 'Les libellés de Bip (Fermer, Annuler…), les toasts traduisibles et, avec flash_translation_domain, les addFlash() suivent la langue de la requête. Bip est traduit en 7 langues ; les textes du lab, en français et en anglais.', 'code' => ['App\Controller\Example\SettingsController::translated', 'App\Controller\Example\SettingsController::translatedFlash', 'translations/lab.fr.yaml', 'translations/lab.en.yaml'], 'template' => 'example/reglages/_locale.html.twig'],
                    ['id' => 'labels', 'title' => 'Libellés : bip_label(), label(), setLabels()', 'text' => 'bip_label() donne un libellé de Bip en Twig, dans la langue de la requête. En JavaScript, setLabels() en remplace certains, par exemple pour un seul dialogue.', 'code' => ['assets/controllers/labels_controller.js'], 'template' => 'example/reglages/_labels.html.twig'],
                    ['id' => 'off', 'title' => 'Couper une fonctionnalité', 'text' => 'Bip active par défaut la conversion des flashes, la confirmation Turbo et les erreurs automatiques. Ces options les coupent, en tout ou en partie.', 'code' => ['config/examples/bip-minimal.yaml'], 'template' => 'example/reglages/_off.html.twig'],
                ],
            ],
            'tests' => [
                'title' => 'Tests et Profiler',
                'icon' => '✓',
                'summary' => 'assertToastDisplayed() dans les tests fonctionnels, panneau Bip du Profiler.',
                'examples' => [
                    ['id' => 'assertions', 'title' => 'Les tests de ce lab', 'text' => 'BipAssertionsTrait lit les toasts de la page ou de la réponse Turbo Stream. Lancez-les avec php bin/phpunit.', 'code' => ['App\Tests\Controller\ExamplesTest::testFlashBecomesAToast', 'App\Tests\Controller\ExamplesTest::testStreamShowsAToastWithoutReload', 'App\Tests\Controller\ExamplesTest::testBusinessExceptionKeepsThePage', 'App\Tests\Controller\ExamplesTest::testServiceAddsAToastForTheNextPage'], 'template' => 'example/tests/_tests.html.twig'],
                    ['id' => 'profiler', 'title' => 'Panneau Bip du Profiler', 'text' => 'La barre de débogage compte les toasts de la requête ; le panneau Bip montre ceux affichés, ceux en attente, leur canal et la configuration.', 'code' => ['App\Controller\Example\ProfilerController::profiler'], 'template' => 'example/tests/_profiler.html.twig'],
                ],
            ],
        ];
    }

    /**
     * Le menu : les catégories regroupées par usage, dans l'ordre de lecture.
     *
     * @return array<string, list<string>>
     */
    public static function groups(): array
    {
        return [
            'Commencer' => ['bac-a-sable'],
            'Afficher un message' => ['toasts', 'javascript', 'turbo-stream', 'alertes', 'confirmations'],
            'Sans écrire de code' => ['erreurs', 'exceptions', 'securite'],
            'En temps réel' => ['temps-reel', 'live'],
            'Régler' => ['apparence', 'son', 'reglages'],
            'Vérifier' => ['cas-limites', 'tests'],
        ];
    }

    /**
     * @return array{title: string, icon: string, summary: string, examples: list<array{id: string, title: string, text: string, code: list<string>, template: string, needs?: string, wide?: bool}>}|null
     */
    public static function category(string $slug): ?array
    {
        return self::categories()[$slug] ?? null;
    }
}
