<?php
namespace App\Form;

use App\Entity\Ticket;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;

class TicketType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('authorEmail', EmailType::class, [
                'label' => "Votre e-mail",
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => "Description",
                'required' => true,
                'constraints' => [
                    new Length(['min' => 20, 'max' => 250])
                ],
                'attr' => ['rows' => 6],
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir une catégorie',
                'label' => 'Catégorie',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => Ticket::class]);
    }
}
