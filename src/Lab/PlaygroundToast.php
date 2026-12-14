<?php

declare(strict_types=1);

namespace App\Lab;

use Imamx95\Bip\Toast\Toast;
use Imamx95\Bip\Toast\ToastType;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * Le toast composé dans le bac à sable.
 */
final class PlaygroundToast
{
    #[Assert\NotBlank]
    public ?ToastType $type = ToastType::Success;

    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(max: 300)]
    public ?string $title = 'Client enregistré';

    #[Assert\Length(max: 500)]
    public ?string $description = 'Dupont SARL, Lyon';

    #[Assert\Regex('/^[\w-]+$/', message: 'Lettres, chiffres, tirets et soulignés seulement.')]
    public ?string $id = null;

    #[Assert\Range(min: 500, max: 60000, notInRangeMessage: 'Entre {{ min }} et {{ max }} millisecondes.')]
    public ?int $duration = null;

    public bool $persistent = false;

    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'Entre {{ min }} et {{ max }}.')]
    public ?int $progress = null;

    #[Assert\Length(max: 40)]
    public ?string $actionLabel = null;

    #[Assert\Regex('#^(/|https?://)#', message: 'Une URL qui commence par /, http:// ou https://.')]
    public ?string $actionUrl = null;

    public bool $sound = false;

    public bool $vibrate = false;

    #[Assert\Callback]
    public function validateAction(ExecutionContextInterface $context): void
    {
        if ($this->actionLabel && !$this->actionUrl) {
            $context->buildViolation('Une action a besoin d\'une URL.')->atPath('actionUrl')->addViolation();
        }
    }

    public function toToast(): Toast
    {
        $toast = Toast::create($this->type ?? ToastType::Info, (string) $this->title)
            ->description($this->description)
            ->id($this->id)
            ->progress($this->progress);

        if ($this->persistent) {
            $toast = $toast->persistent();
        } elseif (null !== $this->duration) {
            $toast = $toast->duration($this->duration);
        }
        if ($this->actionLabel && $this->actionUrl) {
            $toast = $toast->action($this->actionLabel, $this->actionUrl);
        }
        if ($this->sound) {
            $toast = $toast->sound();
        }
        if ($this->vibrate) {
            $toast = $toast->vibrate();
        }

        return $toast;
    }
}
