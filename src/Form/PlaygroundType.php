<?php

declare(strict_types=1);

namespace App\Form;

use App\Lab\PlaygroundToast;
use Imamx95\Bip\Toast\ToastType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PlaygroundType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', EnumType::class, ['class' => ToastType::class, 'choice_label' => static fn (ToastType $type): string => $type->value])
            ->add('title', TextType::class, ['label' => 'Titre'])
            ->add('description', TextType::class, ['required' => false])
            ->add('id', TextType::class, ['required' => false, 'label' => 'id', 'attr' => ['placeholder' => 'import-42']])
            ->add('duration', IntegerType::class, ['required' => false, 'label' => 'Durée (ms)', 'attr' => ['placeholder' => 'selon le type']])
            ->add('persistent', CheckboxType::class, ['required' => false, 'label' => 'Persistant'])
            ->add('progress', IntegerType::class, ['required' => false, 'label' => 'Progression (0 à 100)'])
            ->add('actionLabel', TextType::class, ['required' => false, 'label' => 'Libellé de l\'action', 'attr' => ['placeholder' => 'Ouvrir']])
            ->add('actionUrl', TextType::class, ['required' => false, 'label' => 'URL de l\'action', 'attr' => ['placeholder' => '/exemples/toasts']])
            ->add('sound', CheckboxType::class, ['required' => false, 'label' => 'Son'])
            ->add('vibrate', CheckboxType::class, ['required' => false, 'label' => 'Vibration']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => PlaygroundToast::class]);
    }
}
