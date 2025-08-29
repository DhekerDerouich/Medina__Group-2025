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
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\Length;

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
                'attr' => ['class' => 'form-control', 'pattern' => '[0-9]{8}', 'placeholder' => 'Ex: 01234567'],
                'constraints' => [
                    new NotBlank(['message' => 'Le numéro de téléphone est obligatoire.']),
                    new Length(['min' => 8, 'max' => 8, 'exactMessage' => 'Le téléphone doit contenir exactement {{ limit }} chiffres.']),
                ],
            ])
            ->add('cin', TextType::class, [
                'label' => 'CIN',
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(['message' => 'Le CIN est obligatoire.']),
                    new Length(['min' => 8, 'max' => 8, 'exactMessage' => 'Le CIN doit contenir exactement {{ limit }} caractères.']),
                ],
            ])
            ->add('etablissement', TextType::class, [
                'label' => 'Établissement',
                'required' => true,
            ])
            ->add('stage', EntityType::class, [
                'class' => Stages::class,
                'choice_label' => 'titre',
                'placeholder' => 'Sélectionnez stage(optionnel)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control select-stage'
                ]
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
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Stagiaires::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'stagiaire_item',
        ]);
    }
}