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

    #[Assert\NotBlank(message: 'playground.title_required')]
    #[Assert\Length(max: 300)]
    public ?string $title = 'Client enregistré';

    #[Assert\Length(max: 500)]
    public ?string $description = 'Dupont SARL, Lyon';

    #[Assert\Regex('/^[\w-]+$/', message: 'playground.id_characters')]
    public ?string $id = null;

    #[Assert\Range(min: 500, max: 60000, notInRangeMessage: 'playground.duration_range')]
    public ?int $duration = null;

    public bool $persistent = false;

    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'playground.progress_range')]
    public ?int $progress = null;

    #[Assert\Length(max: 40)]
    public ?string $actionLabel = null;

    #[Assert\Regex('#^(/|https?://)#', message: 'playground.url_format')]
    public ?string $actionUrl = null;

    public bool $sound = false;

    public bool $vibrate = false;

    #[Assert\Callback]
    public function validateAction(ExecutionContextInterface $context): void
    {
        if ($this->actionLabel && !$this->actionUrl) {
            $context->buildViolation('playground.url_required')->atPath('actionUrl')->addViolation();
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
