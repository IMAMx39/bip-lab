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
            ->add('title', TextType::class, ['label' => 'form.playground.title'])
            ->add('description', TextType::class, ['required' => false])
            ->add('id', TextType::class, ['required' => false, 'label' => 'id', 'attr' => ['placeholder' => 'import-42']])
            ->add('duration', IntegerType::class, ['required' => false, 'label' => 'form.playground.duration', 'attr' => ['placeholder' => 'form.playground.duration_placeholder']])
            ->add('persistent', CheckboxType::class, ['required' => false, 'label' => 'form.playground.persistent'])
            ->add('progress', IntegerType::class, ['required' => false, 'label' => 'form.playground.progress'])
            ->add('actionLabel', TextType::class, ['required' => false, 'label' => 'form.playground.action_label', 'attr' => ['placeholder' => 'form.playground.action_label_placeholder']])
            ->add('actionUrl', TextType::class, ['required' => false, 'label' => 'form.playground.action_url', 'attr' => ['placeholder' => '/exemples/toasts']])
            ->add('sound', CheckboxType::class, ['required' => false, 'label' => 'form.playground.sound'])
            ->add('vibrate', CheckboxType::class, ['required' => false, 'label' => 'form.playground.vibrate']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => PlaygroundToast::class]);
    }
}
