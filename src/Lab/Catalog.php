<?php

declare(strict_types=1);

namespace App\Lab;

/**
 * Les exemples du lab, par catégorie. Chaque exemple affiche son code (méthodes, classes, fichiers)
 * sous son gabarit, qui est à la fois montré et rendu : le code affiché est celui qui s'exécute.
 */
final class Catalog
{
    /**
     * @return array<string, array{icon: string, examples: list<array{id: string, code: list<string>, template: string, needs?: string}>}>
     */
    public static function categories(): array
    {
        return [
            'bac-a-sable' => [
                'icon' => 'sliders',
                'examples' => [
                    ['id' => 'playground', 'code' => ['App\Lab\PlaygroundToast', 'App\Controller\Example\PlaygroundController::show', 'assets/controllers/playground_controller.js'], 'template' => 'example/bac-a-sable/_playground.html.twig'],
                ],
            ],
            'toasts' => [
                'icon' => 'toast',
                'examples' => [
                    ['id' => 'flash', 'code' => ['App\Controller\Example\ToastController::flash'], 'template' => 'example/toasts/_flash.html.twig'],
                    ['id' => 'toast', 'code' => ['App\Controller\Example\ToastController::invoice'], 'template' => 'example/toasts/_toast.html.twig'],
                    ['id' => 'service', 'code' => ['App\Inventory\LowStockNotifier', 'App\Controller\Example\ToastController::inventory'], 'template' => 'example/toasts/_service.html.twig'],
                    ['id' => 'morph', 'code' => ['App\Controller\Example\ToastController::importStart', 'App\Controller\Example\ToastController::importDone'], 'template' => 'example/toasts/_morph.html.twig'],
                    ['id' => 'undo', 'code' => ['App\Controller\Example\ToastController::delete', 'App\Controller\Example\ToastController::restore'], 'template' => 'example/toasts/_undo.html.twig'],
                ],
            ],
            'javascript' => [
                'icon' => 'braces',
                'examples' => [
                    ['id' => 'types', 'code' => ['assets/controllers/toast_types_controller.js'], 'template' => 'example/javascript/_types.html.twig'],
                    ['id' => 'promise', 'code' => ['assets/controllers/promise_controller.js', 'App\Controller\Example\JavascriptController::export'], 'template' => 'example/javascript/_promise.html.twig'],
                    ['id' => 'progress', 'code' => ['assets/controllers/progress_controller.js'], 'template' => 'example/javascript/_progress.html.twig'],
                    ['id' => 'action', 'code' => ['assets/controllers/client_action_controller.js'], 'template' => 'example/javascript/_action.html.twig'],
                    ['id' => 'standalone', 'code' => ['assets/controllers/standalone_controller.js'], 'template' => 'example/javascript/_standalone.html.twig'],
                    ['id' => 'event', 'code' => [], 'template' => 'example/javascript/_event.html.twig'],
                ],
            ],
            'turbo-stream' => [
                'icon' => 'bolt',
                'examples' => [
                    ['id' => 'stream', 'code' => ['App\Controller\Example\StreamController::addToCart'], 'template' => 'example/turbo-stream/_stream.html.twig'],
                    ['id' => 'line', 'code' => ['App\Controller\Example\StreamController::addLine', 'templates/example/turbo-stream/line_added.stream.html.twig'], 'template' => 'example/turbo-stream/_line.html.twig'],
                    ['id' => 'frame', 'code' => ['App\Controller\Example\StreamController::reserve', 'templates/example/turbo-stream/stock_reserved.stream.html.twig', 'templates/example/turbo-stream/_stock.html.twig'], 'template' => 'example/turbo-stream/_frame.html.twig'],
                ],
            ],
            'confirmations' => [
                'icon' => 'dialog',
                'examples' => [
                    ['id' => 'bip-confirm', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_bip_confirm.html.twig'],
                    ['id' => 'turbo-confirm', 'code' => ['App\Controller\Example\ConfirmController::delete'], 'template' => 'example/confirmations/_turbo_confirm.html.twig'],
                    ['id' => 'confirm-js', 'code' => ['assets/controllers/validate_controller.js'], 'template' => 'example/confirmations/_confirm_js.html.twig'],
                    ['id' => 'dialog-events', 'code' => ['assets/controllers/dialog_result_controller.js'], 'template' => 'example/confirmations/_dialog_events.html.twig'],
                    ['id' => 'dialog-terms', 'code' => ['assets/controllers/terms_controller.js'], 'template' => 'example/confirmations/_dialog_terms.html.twig'],
                    ['id' => 'dialog', 'code' => ['App\Controller\Example\ConfirmController::contact', 'App\Form\ContactType::buildForm'], 'template' => 'example/confirmations/_dialog.html.twig'],
                    ['id' => 'prompt', 'code' => ['App\Controller\Example\ConfirmController::refuse', 'assets/controllers/reason_controller.js', 'assets/controllers/quantity_controller.js'], 'template' => 'example/confirmations/_prompt.html.twig'],
                ],
            ],
            'alertes' => [
                'icon' => 'message',
                'examples' => [
                    ['id' => 'alert', 'code' => [], 'template' => 'example/alertes/_alert.html.twig'],
                ],
            ],
            'erreurs' => [
                'icon' => 'triangle',
                'examples' => [
                    ['id' => 'http', 'code' => ['App\Controller\Example\ErrorController::serverError', 'App\Controller\Example\ErrorController::forbidden', 'App\Controller\Example\ErrorController::unauthorized'], 'template' => 'example/erreurs/_http.html.twig'],
                    ['id' => 'network', 'code' => ['assets/controllers/network_controller.js'], 'template' => 'example/erreurs/_network.html.twig'],
                ],
            ],
            'exceptions' => [
                'icon' => 'forbidden',
                'examples' => [
                    ['id' => 'config', 'code' => ['App\Controller\Example\OrderController::order', 'App\Domain\Stock::reserve', 'App\Domain\StockInsuffisant', 'config/packages/bip.yaml'], 'template' => 'example/exceptions/_config.html.twig'],
                    ['id' => 'toastable', 'code' => ['App\Controller\Example\OrderController::cancel', 'App\Domain\CommandeVerrouillee'], 'template' => 'example/exceptions/_toastable.html.twig'],
                ],
            ],
            'temps-reel' => [
                'icon' => 'arrows',
                'examples' => [
                    ['id' => 'push', 'code' => ['App\Controller\Example\RealtimeController::later', 'App\MessageHandler\PushToastHandler::__invoke'], 'template' => 'example/temps-reel/_push.html.twig', 'needs' => 'user'],
                    ['id' => 'stamp', 'code' => ['App\Controller\Example\RealtimeController::export', 'App\MessageHandler\ExportClientsHandler::__invoke'], 'template' => 'example/temps-reel/_stamp.html.twig', 'needs' => 'user'],
                    ['id' => 'progress', 'code' => ['App\Controller\Example\RealtimeController::import', 'App\MessageHandler\ImportArticlesHandler::__invoke'], 'template' => 'example/temps-reel/_progress.html.twig', 'needs' => 'user'],
                    ['id' => 'command', 'code' => [], 'template' => 'example/temps-reel/_command.html.twig', 'needs' => 'user'],
                ],
            ],
            'live' => [
                'icon' => 'pulse',
                'examples' => [
                    ['id' => 'live', 'code' => ['App\Twig\Components\Cart', 'templates/components/Cart.html.twig'], 'template' => 'example/live/_live.html.twig'],
                ],
            ],
            'securite' => [
                'icon' => 'lock',
                'examples' => [
                    ['id' => 'login', 'code' => ['config/packages/security.yaml'], 'template' => 'example/securite/_login.html.twig'],
                    ['id' => 'protected', 'code' => ['App\Controller\SecurityController::account'], 'template' => 'example/securite/_protected.html.twig'],
                ],
            ],
            'son' => [
                'icon' => 'sound',
                'examples' => [
                    ['id' => 'scan', 'code' => ['App\Controller\Example\FeedbackController::scan'], 'template' => 'example/son/_scan.html.twig'],
                    ['id' => 'terminal', 'code' => ['templates/lab/_toaster.html.twig', 'App\Controller\Example\FeedbackController::terminal', 'App\Controller\Example\FeedbackController::save', 'config/packages/bip.yaml'], 'template' => 'example/son/_terminal.html.twig'],
                    ['id' => 'mute', 'code' => ['assets/controllers/mute_controller.js'], 'template' => 'example/son/_mute.html.twig'],
                ],
            ],
            'apparence' => [
                'icon' => 'contrast',
                'examples' => [
                    ['id' => 'theme', 'code' => ['assets/controllers/theme_controller.js', 'templates/lab/_theme_switch.html.twig', 'templates/lab/_theme_script.html.twig'], 'template' => 'example/apparence/_theme.html.twig'],
                    ['id' => 'frameworks', 'code' => ['assets/frame-bootstrap.js', 'assets/frame-tailwind.js', 'templates/frame/tailwind.html.twig', 'assets/controllers/frame_theme_controller.js', 'importmap.php'], 'template' => 'example/apparence/_frameworks.html.twig'],
                    ['id' => 'motion', 'code' => ['assets/controllers/motion_controller.js'], 'template' => 'example/apparence/_motion.html.twig'],
                    ['id' => 'variables', 'code' => ['assets/controllers/appearance_controller.js'], 'template' => 'example/apparence/_variables.html.twig'],
                ],
            ],
            'cas-limites' => [
                'icon' => 'corners',
                'examples' => [
                    ['id' => 'burst', 'code' => ['assets/controllers/burst_controller.js'], 'template' => 'example/cas-limites/_burst.html.twig'],
                    ['id' => 'content', 'code' => ['App\Controller\Example\EdgeCaseController', 'assets/controllers/hard_content_controller.js'], 'template' => 'example/cas-limites/_content.html.twig'],
                    ['id' => 'same', 'code' => ['assets/controllers/same_toast_controller.js'], 'template' => 'example/cas-limites/_same.html.twig'],
                    ['id' => 'navigation', 'code' => ['assets/controllers/survivor_controller.js'], 'template' => 'example/cas-limites/_navigation.html.twig'],
                    ['id' => 'hidden', 'code' => ['assets/controllers/hidden_tab_controller.js'], 'template' => 'example/cas-limites/_hidden.html.twig'],
                    ['id' => 'tabs', 'code' => ['App\Controller\Example\RealtimeController::later'], 'template' => 'example/cas-limites/_tabs.html.twig', 'needs' => 'user'],
                    ['id' => 'keyboard', 'code' => ['assets/controllers/keyboard_controller.js'], 'template' => 'example/cas-limites/_keyboard.html.twig'],
                ],
            ],
            'reglages' => [
                'icon' => 'hexagon',
                'examples' => [
                    ['id' => 'config', 'code' => ['config/packages/bip.yaml'], 'template' => 'example/reglages/_config.html.twig'],
                    ['id' => 'toaster', 'code' => ['assets/controllers/toaster_settings_controller.js'], 'template' => 'example/reglages/_toaster.html.twig'],
                    ['id' => 'locale', 'code' => ['App\Controller\Example\SettingsController::translated', 'App\Controller\Example\SettingsController::translatedFlash', 'translations/lab.fr.yaml', 'translations/lab.en.yaml'], 'template' => 'example/reglages/_locale.html.twig'],
                    ['id' => 'labels', 'code' => ['assets/controllers/labels_controller.js'], 'template' => 'example/reglages/_labels.html.twig'],
                    ['id' => 'off', 'code' => ['config/examples/bip-minimal.yaml'], 'template' => 'example/reglages/_off.html.twig'],
                ],
            ],
            'tests' => [
                'icon' => 'flask',
                'examples' => [
                    ['id' => 'assertions', 'code' => ['App\Tests\Controller\ExamplesTest::testFlashBecomesAToast', 'App\Tests\Controller\ExamplesTest::testStreamShowsAToastWithoutReload', 'App\Tests\Controller\ExamplesTest::testBusinessExceptionKeepsThePage', 'App\Tests\Controller\ExamplesTest::testServiceAddsAToastForTheNextPage'], 'template' => 'example/tests/_tests.html.twig'],
                    ['id' => 'profiler', 'code' => ['App\Controller\Example\ProfilerController::profiler'], 'template' => 'example/tests/_profiler.html.twig'],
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
            'start' => ['bac-a-sable'],
            'message' => ['toasts', 'javascript', 'turbo-stream', 'alertes', 'confirmations'],
            'no_code' => ['erreurs', 'exceptions', 'securite'],
            'realtime' => ['temps-reel', 'live'],
            'settings' => ['apparence', 'son', 'reglages'],
            'check' => ['cas-limites', 'tests'],
        ];
    }

    /**
     * @return array{icon: string, examples: list<array{id: string, code: list<string>, template: string, needs?: string}>}|null
     */
    public static function category(string $slug): ?array
    {
        return self::categories()[$slug] ?? null;
    }
}
