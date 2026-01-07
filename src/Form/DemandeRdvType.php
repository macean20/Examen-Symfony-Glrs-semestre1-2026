<?php
namespace App\Form;

use App\Entity\DemandeRdv;
use App\Enum\Prestation;
use App\Enum\Specialite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

class DemandeRdvType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialite', ChoiceType::class, [
                'choices' => Specialite::cases(),
                'choice_label' => fn(Specialite $s) => $s->label(),
                'choice_value' => fn(?Specialite $s) => $s?->value,
            ])
            ->add('prestation', ChoiceType::class, [
                'choices' => Prestation::cases(),
                'choice_label' => fn(Prestation $p) => $p->label(),
                'choice_value' => fn(?Prestation $p) => $p?->value,
            ])
            ->add('dateSouhaitee', DateType::class, ['widget' => 'single_text'])
            ->add('heureSouhaitee', TimeType::class, ['widget' => 'single_text'])
            ->add('motif', TextareaType::class, ['required' => false]);
    }
}
