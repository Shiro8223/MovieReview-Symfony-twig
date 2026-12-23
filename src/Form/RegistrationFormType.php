<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

/**
 * @extends AbstractType<User>
 */
final class RegistrationFormType extends AbstractType
{
    /**
     * Password policy: 9+ characters with at least one letter, one digit and one special character.
     * Each rule is a separate constraint so the error names the exact rule that failed, and the same rules
     * drive the live checklist under the field (password_rules_controller.js).
     */
    public const PASSWORD_MIN_LENGTH = 9;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, ['attr' => ['autocomplete' => 'email']])
            ->add('displayName', TextType::class, [
                'help' => 'Shown next to your reviews.',
                'attr' => ['autocomplete' => 'nickname'],
            ])
            // Not mapped: the plain password is hashed in the controller and never stored.
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'invalid_message' => 'The two passwords do not match.',
                'first_options' => [
                    'label' => 'Password',
                    'help' => 'At least 9 characters, including a letter, a number and a special character (for example ! ? # or @).',
                    'attr' => ['autocomplete' => 'new-password', 'minlength' => self::PASSWORD_MIN_LENGTH],
                ],
                'second_options' => ['label' => 'Repeat password', 'attr' => ['autocomplete' => 'new-password']],
                'constraints' => [
                    new NotBlank(message: 'Please enter a password.'),
                    new Length(min: self::PASSWORD_MIN_LENGTH, max: 4096, minMessage: 'Your password must be at least {{ limit }} characters long.'),
                    new Regex(pattern: '/[A-Za-z]/', message: 'Your password must contain at least one letter (A to Z).'),
                    new Regex(pattern: '/[0-9]/', message: 'Your password must contain at least one number (0 to 9).'),
                    new Regex(pattern: '/[^A-Za-z0-9]/', message: 'Your password must contain at least one special character, such as ! ? # or @.'),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                // The link to /terms is added in the template (label_html), opening in a new tab so nothing typed is lost.
                'label' => 'I agree to the Terms and Conditions and Privacy Notice, and to write honest reviews',
                'constraints' => [new IsTrue(message: 'You need to accept the Terms and Conditions to create an account.')],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class]);
    }
}
