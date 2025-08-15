<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType; // <-- Ajoutez cette ligne
use Symfony\Component\Form\Extension\Core\Type\PasswordType;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
{
    $builder
        ->add('email')
        ->add('roles', ChoiceType::class, [
            'choices' => [
                'Administrateur' => 'ROLE_ADMIN',
                
            ],
            'multiple' => true,
            'expanded' => true,
            'data' => ['ROLE_ADMIN'], // Rôle coché par défaut
            'choice_attr' => function($choice) {
                // Désactive uniquement la case "Administrateur"
                return $choice === 'ROLE_ADMIN' ? ['disabled' => 'disabled'] : [];
            },
        ])
        ->add('password', PasswordType::class)
        ->add('nom')
        ->add('prenom');
  
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}