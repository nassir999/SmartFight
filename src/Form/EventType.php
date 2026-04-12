<?php

namespace App\Form;

use App\Entity\Discipline;
use App\Entity\Event;
use App\Entity\Venue;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\Range;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => "Nom de l'événement",
                'constraints' => [
                    new NotBlank(['message' => 'Le nom est obligatoire.']),
                    new Length([
                        'min' => 3, 'minMessage' => 'Minimum 3 caractères.',
                        'max' => 200, 'maxMessage' => 'Maximum 200 caractères.',
                    ]),
                ],
                'attr' => ['class' => 'form-control', 'placeholder' => "Nom de l'événement"],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 4],
            ])
            ->add('startDate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'constraints' => [
                    new NotBlank(['message' => 'La date de début est obligatoire.']),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('endDate', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'constraints' => [
                    new NotBlank(['message' => 'La date de fin est obligatoire.']),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Planifié'  => 'SCHEDULED',
                    'En cours'  => 'ONGOING',
                    'Terminé'   => 'COMPLETED',
                    'Annulé'    => 'CANCELLED',
                ],
                'constraints' => [new NotBlank(['message' => 'Le statut est obligatoire.'])],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('visibility', ChoiceType::class, [
                'label' => 'Visibilité',
                'choices' => ['Public' => 'PUBLIC', 'Privé' => 'PRIVATE'],
                'constraints' => [new NotBlank()],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('capacity', IntegerType::class, [
                'label' => 'Capacité (nb. combattants)',
                'constraints' => [
                    new NotBlank(['message' => 'La capacité est obligatoire.']),
                    new Positive(['message' => 'La capacité doit être positive.']),
                    new Range(['min' => 1, 'max' => 10000]),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('venue', EntityType::class, [
                'class' => Venue::class,
                'choice_label' => function (Venue $venue) { return (string) $venue; },
                'label' => 'Lieu (Venue)',
                'placeholder' => '-- Sélectionner un lieu --',
                'constraints' => [new NotNull(['message' => 'Le lieu est obligatoire.'])],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('discipline', EntityType::class, [
                'class' => Discipline::class,
                'choice_label' => 'name',
                'label' => 'Discipline sportive',
                'placeholder' => '-- Sélectionner une discipline --',
                'constraints' => [new NotNull(['message' => 'La discipline est obligatoire.'])],
                'attr' => ['class' => 'form-control'],
            ]);

        // Custom callback: endDate >= startDate
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            $data = $event->getData();

            if ($data instanceof Event) {
                $start = $data->getStartDate();
                $end   = $data->getEndDate();
                if ($start && $end && $end < $start) {
                    $form->get('endDate')->addError(
                        new FormError('La date de fin doit être supérieure ou égale à la date de début.')
                    );
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}
