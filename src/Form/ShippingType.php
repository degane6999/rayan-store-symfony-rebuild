<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire de l'adresse de livraison, affiché à l'étape de validation de commande.
 */
class ShippingType extends AbstractType
{
    /**
     * Tous les champs de l'adresse sont obligatoires.
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, ['constraints' => [new NotBlank()]])
            ->add('address', TextType::class, ['constraints' => [new NotBlank()]])
            ->add('city', TextType::class, ['constraints' => [new NotBlank()]])
            ->add('postalCode', TextType::class, ['constraints' => [new NotBlank()]])
            ->add('country', TextType::class, ['constraints' => [new NotBlank()]]);
    }

    /**
     * data_class null : le formulaire renvoie un simple tableau, stocké ensuite en JSON dans la commande.
     */
    public function configureOptions(\Symfony\Component\OptionsResolver\OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => null, 'csrf_protection' => true]);
    }
}
