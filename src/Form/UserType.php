<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => 'Username',
                'attr' => [
                    'required' => true,
                    'minlength' => 3,
                    'maxlength' => 50,
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => [
                    'required' => true,
                ],
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Password',
                'required' => false, // Permet de ne pas forcer la saisie d'un mot de passe
                'mapped' => false, // Empêche Symfony de lier ce champ à l'entité
                'attr' => [
                    'required' => false,
                    'minlength' => 8,
                    'placeholder' => 'Leave blank to keep the current password',
                ],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'First Name'
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last Name'
            ])
            ->add('bio', TextareaType::class, [
                'label' => 'Bio',
                'required' => false
            ])
            ->add('avatar', TextType::class, [
                'label' => 'Avatar'
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'Roles',
                'choices' => [
                    'User' => 'ROLE_USER',
                    'Writer (Admin)' => 'ROLE_WRITER',
                ],
                'expanded' => true,
                'multiple' => true
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
