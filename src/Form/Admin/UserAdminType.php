<?php

declare(strict_types=1);

namespace App\Form\Admin;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Administrator form for one account: its role level and suspension status.
 * "role" is unmapped because User stores a list of roles; the controller turns the single choice
 * into that list (the hierarchy in security.yaml grants the lower roles automatically).
 *
 * @extends AbstractType<User>
 */
final class UserAdminType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('role', ChoiceType::class, [
                'label' => 'Role',
                'mapped' => false,
                'choices' => User::ASSIGNABLE_ROLES,
                'expanded' => true,
                'data' => $options['current_role'],
            ])
            ->add('banned', CheckboxType::class, [
                'label' => 'Suspend this account (the user can no longer log in)',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'current_role' => User::ROLE_USER,
        ]);
        $resolver->setAllowedValues('current_role', array_values(User::ASSIGNABLE_ROLES));
    }
}
