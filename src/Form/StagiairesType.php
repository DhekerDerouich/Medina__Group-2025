<?php

namespace App\Form;

use App\Entity\Stagiaires;
use App\Entity\Stages;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Repository\StagesRepository;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;



class StagiairesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => true,
            ])
            ->add('telephone', TextType::class, [
                'label' => 'Téléphone',
                'required' => true,
                #'attr' => ['pattern' => '\d{10}', 'placeholder' => 'Ex: 0123456789'],
            ])
            ->add('etablissement', TextType::class, [
                'label' => 'Établissement',
                'required' => true,
            ])
            ->add('stage', EntityType::class, [
                'class' => Stages::class, // Changé de Stage::class à Stages::class
                'choice_label' => 'titre',
                'placeholder' => 'Sélectionnez un stage',
                'required' => true,
            ])



            ->add('remarque', TextType::class, [
                'label' => 'Remarque',
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Actif' => 'actif',
                    'Inactif' => 'inactif',
                ],
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Stagiaires::class,
        ]);
    }
}
