<?php

namespace App\Form;

use App\Entity\Formation;
use App\Entity\Participant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParticipantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('email')
            ->add('isSubscribe')
            ->add('fonction')
            ->add('formation', EntityType::class, [
                'class' => Formation::class,
                'choice_label' => 'titre',
            ])
            ->add('telephone');

        if ($options['include_password']) {
            $builder->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
            ]);
        }

        $builder
            ->add('submit', SubmitType::class, [
                'label' => 'Ajouter',
            ])  
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Participant::class,
            'include_password' => true,
        ]);
        $resolver->setAllowedTypes('include_password', 'bool');
    }
}
