<?php

namespace App\Form;

use App\Entity\Livrables;
use App\Entity\Stages;
use App\Entity\Stagiaires;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LivrablesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('date_ajout')
            ->add('url')
            ->add('stagiaire', EntityType::class, [
                'class' => Stagiaires::class,
                'choice_label' => 'id',
            ])
            ->add('stage', EntityType::class, [
                'class' => Stages::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livrables::class,
        ]);
    }
}
