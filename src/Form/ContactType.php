<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'form.contact.name',
                'constraints' => [new Assert\NotBlank(message: 'contact.name_required')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'form.contact.email',
                'constraints' => [
                    new Assert\NotBlank(message: 'contact.email_required'),
                    new Assert\Email(message: 'contact.email_invalid'),
                ],
            ]);
    }
}
