<?php

namespace App\Form;

use App\Entity\Livrables;
use App\Entity\Stages;
use App\Entity\Stagiaires;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\File;

class LivrablesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre du livrable',
            ])
            ->add('dateAjout', DateType::class, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('typeFichier', ChoiceType::class, [
                'choices' => [
                    'PDF' => 'pdf',
                    'PowerPoint' => 'ppt',
                    'Word Document' => 'doc',
                    'Image PNG' => 'png',
                    'Image JPG' => 'jpg',
                ],
                'placeholder' => 'Choisir un type de fichier',
                'required' => true,
            ])
            ->add('fichiers', FileType::class, [
                'label' => 'Fichiers',
                'multiple' => true,
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new All([
                        new File([
                            'maxSize' => '50M',
                            'mimeTypes' => [
                                'application/pdf',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'image/png',
                                'image/jpeg',
                            ],
                            'mimeTypesMessage' => 'Veuillez uploader un fichier valide (PDF, PPT, DOC,PDF,PNG).',
                        ]),
                    ]),
                ],
            ])
            ->add('stagiaire', EntityType::class, [
                'class' => Stagiaires::class,
                'choice_label' => 'nom',
                'placeholder' => 'Sélectionnez un stagiaire',
            ])
            ->add('stage', EntityType::class, [
                'class' => Stages::class,
                'choice_label' => 'titre',
                'placeholder' => 'Sélectionnez un stage',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livrables::class,
        ]);
    }
}