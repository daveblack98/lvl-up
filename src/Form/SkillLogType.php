<?php

namespace App\Form;

use App\Entity\Skill;
use App\Entity\SkillLog;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SkillLogType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('duration')
            ->add('content')
            ->add('loggedAt', null, [
                'widget' => 'single_text',
            ])
            ->add('skill', EntityType::class, [
                'class' => Skill::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SkillLog::class,
        ]);
    }
}
