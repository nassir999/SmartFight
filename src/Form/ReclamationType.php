<?php

namespace App\Form;

use App\Entity\Reclamation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ReclamationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'constraints' => [
                    new NotBlank(['message' => 'Le sujet est obligatoire.']),
                    new Length([
                        'min' => 5, 'minMessage' => 'Minimum 5 caractères.',
                        'max' => 200, 'maxMessage' => 'Maximum 200 caractères.',
                    ]),
                ],
                'attr' => ['class' => 'form-control', 'placeholder' => 'Sujet de votre réclamation'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description détaillée',
                'constraints' => [
                    new NotBlank(['message' => 'La description est obligatoire.']),
                    new Length([
                        'min' => 10, 'minMessage' => 'Minimum 10 caractères.',
                        'max' => 2000,
                    ]),
                ],
                'attr' => ['class' => 'form-control', 'rows' => 6],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reclamation::class,
        ]);
    }
}
