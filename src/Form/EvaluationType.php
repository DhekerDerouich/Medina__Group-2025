<?php

namespace App\Form;

use App\Entity\Evaluation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;

class EvaluationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ponctualite', RangeType::class, [
                'label' => 'Ponctualité et assiduité',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La ponctualité est obligatoire.']),
                ],
            ])
            ->add('motivation', RangeType::class, [
                'label' => 'Motivation et implication',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La motivation est obligatoire.']),
                ],
            ])
            ->add('capacite', RangeType::class, [
                'label' => 'Capacité d\'adaptation',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La capacité est obligatoire.']),
                ],
            ])
            ->add('autonomie', RangeType::class, [
                'label' => 'Autonomie et initiative',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'L\'autonomie est obligatoire.']),
                ],
            ])
            ->add('competence', RangeType::class, [
                'label' => 'Compétences techniques',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La compétence est obligatoire.']),
                ],
            ])
            ->add('equipe', RangeType::class, [
                'label' => 'Esprit d\'équipe et communication',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le travail d\'équipe est obligatoire.']),
                ],
            ])
            ->add('qualite', RangeType::class, [
                'label' => 'Qualité du travail fourni',
                'attr' => [
                    'min' => 1,
                    'max' => 5,
                    'step' => 1,
                    'class' => 'form-range',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La qualité est obligatoire.']),
                ],
            ])
            ->add('remarque', TextareaType::class, [
                'label' => 'Remarque',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 5,
                    'placeholder' => 'Entrez vos remarques ici...',
                ],
                'constraints' => [
                    new Length(['max' => 500, 'maxMessage' => 'La remarque ne peut pas dépasser {{ limit }} caractères.']),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evaluation::class,
        ]);
    }
}