<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exemples/cas-limites', name: 'edge_', methods: ['POST'])]
final class EdgeCaseController extends AbstractController
{
    use ToastTrait;

    /**
     * Contenus qui cassent souvent une mise en page ou ouvrent une faille XSS : [titre, description].
     */
    public const CONTENTS = [
        'Texte long' => [
            'Le fichier de 1 248 lignes a été importé, mais 37 lignes ont été ignorées parce que leur code article n\'existe pas dans le catalogue ou qu\'il est désactivé depuis la dernière synchronisation',
            'Téléchargez le rapport d\'import pour voir les lignes ignorées, corrigez-les dans votre fichier, puis relancez l\'import : les lignes déjà importées ne seront pas dupliquées.',
        ],
        'Mot sans espace' => [
            'Fichier_export_clients_2026_12_14_version_finale_definitive_v3_corrigee.csv',
            'https://exemple.fr/exports/clients/2026/12/14/a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0.csv',
        ],
        'HTML et script' => [
            '<img src=x onerror=alert(1)>',
            '<b>pas en gras</b> & <script>alert(2)</script>',
        ],
        'Emojis' => [
            '🎉 Commande livrée 📦',
            'Merci ! 👍🏽 👨‍👩‍👧 🇫🇷',
        ],
        'Arabe (droite à gauche)' => [
            'تم حفظ العميل',
            'شركة دوبون، ليون · 12 طلبًا',
        ],
    ];

    #[Route('/contenu', name: 'content')]
    public function content(Request $request): Response
    {
        [$title, $description] = self::CONTENTS[$request->getPayload()->getString('case')] ?? throw $this->createNotFoundException();

        return $this->toastStream(Toast::info($title)->description($description));
    }
}
