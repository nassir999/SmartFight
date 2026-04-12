<?php

namespace App\Form;

use App\Entity\Reclamation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class ReclamationAdminType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En attente'    => 'PENDING',
                    'En traitement' => 'IN_REVIEW',
                    'Résolu'        => 'RESOLVED',
                    'Rejeté'        => 'REJECTED',
                ],
                'constraints' => [new NotBlank(['message' => 'Le statut est obligatoire.'])],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('adminResponse', TextareaType::class, [
                'label' => "Réponse de l'administrateur",
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 5,
                    'placeholder' => 'Votre réponse à la réclamation...',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reclamation::class,
        ]);
    }
}
