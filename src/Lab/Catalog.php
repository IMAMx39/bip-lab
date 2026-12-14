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
     * @return array<string, array{title: string, icon: string, summary: string, examples: list<array{id: string, title: string, text: string, code: list<string>, template: string, needs?: string}>}>
     */
    public static function categories(): array
    {
        return [
            'toasts' => [
                'title' => 'Toasts',
                'icon' => '◉',
                'summary' => 'addFlash(), objet Toast, transformation sur place, annulation protégée par CSRF.',
                'examples' => [
                    ['id' => 'flash', 'title' => 'addFlash() devient un toast', 'text' => 'Rien à changer dans vos contrôleurs : les flashes success, danger, warning et notice s\'affichent en toasts après la redirection.', 'code' => ['App\Controller\Example\ToastController::flash'], 'template' => 'example/toasts/_flash.html.twig'],
                    ['id' => 'toast', 'title' => 'L\'objet Toast', 'text' => 'Description, bouton d\'action et toast persistant, avec ToastTrait.', 'code' => ['App\Controller\Example\ToastController::invoice'], 'template' => 'example/toasts/_toast.html.twig'],
                    ['id' => 'morph', 'title' => 'Même id : le toast se transforme', 'text' => 'Un toast renvoyé avec le même id remplace le précédent sur place : lancez l\'import, puis terminez-le.', 'code' => ['App\Controller\Example\ToastController::importStart', 'App\Controller\Example\ToastController::importDone'], 'template' => 'example/toasts/_morph.html.twig'],
                    ['id' => 'undo', 'title' => 'Supprimer, puis annuler', 'text' => 'Le bouton Annuler du toast envoie un POST protégé par un jeton CSRF, généré par Bip.', 'code' => ['App\Controller\Example\ToastController::delete', 'App\Controller\Example\ToastController::restore'], 'template' => 'example/toasts/_undo.html.twig'],
                ],
            ],
            'turbo-stream' => [
                'title' => 'Sans rechargement',
                'icon' => '↯',
                'summary' => 'Réponses Turbo Stream : le toast arrive, la page ne bouge pas.',
                'examples' => [
                    ['id' => 'stream', 'title' => 'toastStream()', 'text' => 'Le formulaire est envoyé par Turbo ; la réponse Turbo Stream affiche le toast sans recharger.', 'code' => ['App\Controller\Example\StreamController::addToCart'], 'template' => 'example/turbo-stream/_stream.html.twig'],
                    ['id' => 'line', 'title' => 'Une ligne et son toast', 'text' => 'Un même Turbo Stream ajoute la ligne au tableau et affiche le toast, avec bip_toast_stream().', 'code' => ['App\Controller\Example\StreamController::addLine', 'templates/example/turbo-stream/line_added.stream.html.twig'], 'template' => 'example/turbo-stream/_line.html.twig'],
                ],
            ],
            'confirmations' => [
                'title' => 'Confirmations et dialogues',
                'icon' => '◫',
                'summary' => 'data-bip-confirm, data-turbo-confirm, dialogue avec formulaire, prompt().',
                'examples' => [
                    ['id' => 'bip-confirm', 'title' => 'data-bip-confirm', 'text' => 'Une confirmation déclarative sur un formulaire, un bouton ou un lien, sans JavaScript à écrire.', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_bip_confirm.html.twig'],
                    ['id' => 'turbo-confirm', 'title' => 'data-turbo-confirm', 'text' => 'L\'attribut de Turbo ouvre le dialogue Bip au lieu de la boîte confirm() du navigateur.', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_turbo_confirm.html.twig'],
                    ['id' => 'dialog', 'title' => 'Formulaire dans un dialogue', 'text' => 'Envoyez le formulaire vide : le dialogue se rouvre de lui-même avec les erreurs.', 'code' => ['App\Controller\Example\ConfirmController::contact', 'App\Form\ContactType::buildForm'], 'template' => 'example/confirmations/_dialog.html.twig'],
                    ['id' => 'prompt', 'title' => 'prompt() : demander une valeur', 'text' => 'Le motif du refus est demandé dans un dialogue Bip, puis envoyé avec le formulaire.', 'code' => ['App\Controller\Example\ConfirmController::refuse', 'assets/controllers/reason_controller.js'], 'template' => 'example/confirmations/_prompt.html.twig'],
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
                'summary' => '500, 403, 401 et hors ligne : un toast sans une ligne de code.',
                'examples' => [
                    ['id' => 'http', 'title' => 'Réponses d\'erreur', 'text' => 'Le contrôleur échoue ; Bip garde la page et affiche le toast qui correspond au statut.', 'code' => ['App\Controller\Example\ErrorController::serverError', 'App\Controller\Example\ErrorController::forbidden', 'App\Controller\Example\ErrorController::unauthorized'], 'template' => 'example/erreurs/_http.html.twig'],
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
            'reglages' => [
                'title' => 'Réglages',
                'icon' => '⚙',
                'summary' => 'bip.yaml, le ressort, la langue.',
                'examples' => [
                    ['id' => 'config', 'title' => 'config/packages/bip.yaml', 'text' => 'Modifiez ce fichier puis rechargez la page : en mode dev, Symfony applique le changement aussitôt. Essayez damping: 12 pour plus de rebond.', 'code' => ['config/packages/bip.yaml'], 'template' => 'example/reglages/_config.html.twig'],
                    ['id' => 'locale', 'title' => 'Langue', 'text' => 'Les libellés de Bip (Fermer, Annuler…) et les toasts traduisibles suivent la langue de la requête.', 'code' => ['App\Controller\Example\SettingsController::translated', 'translations/lab.fr.yaml'], 'template' => 'example/reglages/_locale.html.twig'],
                ],
            ],
            'tests' => [
                'title' => 'Tests',
                'icon' => '✓',
                'summary' => 'assertToastDisplayed() dans les tests fonctionnels.',
                'examples' => [
                    ['id' => 'assertions', 'title' => 'Les tests de ce lab', 'text' => 'BipAssertionsTrait lit les toasts de la page ou de la réponse Turbo Stream. Lancez-les avec php bin/phpunit.', 'code' => ['App\Tests\Controller\ExamplesTest::testFlashBecomesAToast', 'App\Tests\Controller\ExamplesTest::testStreamShowsAToastWithoutReload', 'App\Tests\Controller\ExamplesTest::testBusinessExceptionKeepsThePage'], 'template' => 'example/tests/_tests.html.twig'],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, icon: string, summary: string, examples: list<array{id: string, title: string, text: string, code: list<string>, template: string, needs?: string}>}|null
     */
    public static function category(string $slug): ?array
    {
        return self::categories()[$slug] ?? null;
    }
}
