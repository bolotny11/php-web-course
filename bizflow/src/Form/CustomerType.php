<?php

declare(strict_types=1);

namespace App\Form;

use App\Domain\CustomerData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CustomerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Имя',
                'attr' => ['maxlength' => CustomerData::NAME_MAX_LENGTH, 'autocomplete' => 'name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['maxlength' => CustomerData::EMAIL_MAX_LENGTH, 'autocomplete' => 'email'],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Телефон',
                'required' => false,
                'attr' => ['maxlength' => CustomerData::PHONE_MAX_LENGTH, 'autocomplete' => 'tel'],
            ])
            ->add('company', TextType::class, [
                'label' => 'Компания',
                'required' => false,
                'attr' => ['maxlength' => CustomerData::COMPANY_MAX_LENGTH, 'autocomplete' => 'organization'],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Комментарий',
                'required' => false,
                'attr' => ['maxlength' => CustomerData::COMMENT_MAX_LENGTH, 'rows' => 5],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CustomerData::class,
            'csrf_message' => 'Недействительный токен формы. Обновите страницу и отправьте форму ещё раз.',
            'extra_fields_message' => 'Форма содержит лишние поля.',
        ]);
    }
}
