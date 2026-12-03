<?php
namespace App\Form;
use App\Entity\{Ticket, Category, Status, Assignee};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{EmailType, TextareaType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
class TicketType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['mode'] !== 'status') {
            $builder
                ->add('author', EmailType::class, ['label' => 'Adresse e-mail'])
                ->add('description', TextareaType::class, ['label' => 'Description', 'attr' => ['rows' => 5, 'minlength' => 20, 'maxlength' => 250]])
                ->add('category', EntityType::class, ['class' => Category::class, 'label' => 'Catégorie']);
        }
        if ($options['mode'] !== 'public') {
            $builder->add('status', EntityType::class, ['class' => Status::class, 'label' => 'État']);
        }
        if ($options['mode'] === 'admin') {
            $builder->add('assignee', EntityType::class, ['class' => Assignee::class, 'label' => 'Responsable', 'required' => false]);
        }
    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Ticket::class, 'mode' => 'public']);
        $resolver->setAllowedValues('mode', ['public', 'status', 'admin']);
    }
}
