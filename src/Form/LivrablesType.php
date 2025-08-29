<?php

namespace App\Form;

use App\Entity\Livrables;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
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
                'required' => true
            ])
            ->add('fichiers', FileType::class, [
                'label' => 'Fichiers',
                'multiple' => true,
                'mapped' => false,
                'required' => true,
                'constraints' => [
                    new All([
                        new File([
                            'maxSize' => '100M',
                            'mimeTypes' => [
                                'application/pdf',
                                'application/vnd.ms-powerpoint', // .ppt
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx
                                'application/vnd.ms-excel', // .xls
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
                                'application/msword', // .doc
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                                'image/png',
                                'image/jpeg',
                                'application/zip',
                                'application/x-zip-compressed',
                            ],
                            'mimeTypesMessage' => 'Veuillez uploader un fichier valide (PDF, PPT, XLS, XLSX, DOC, DOCX, PNG, JPG, ZIP).',
                        ]),
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livrables::class,
        ]);
    }
}