<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AdminCreateUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add("username")
            ->add(
                "password",
                RepeatedType::class,
                [
                    "type" => PasswordType::class,
                    "invalid_message" => "Hasła muszą być tożsame",
                    'options' => ['attr' => ['class' => 'password-field']],
                    'required' => true,
                    'first_options'  => ['label' => 'Hasło'],
                    'second_options' => ['label' => 'Powtórz hasło'],
                ]
            )
            ->add("roles", ChoiceType::class, [
                "choices" => [
                    "Administrator" => "ROLE_ADMIN",
                    "Użytkownik" => "ROLE_USER",
                ],
                "multiple" => true,
                "expanded" => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
