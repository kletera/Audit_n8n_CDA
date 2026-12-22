<?php

namespace App\Form;

use App\Entity\Book;
use App\Entity\Category;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Url;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du livre',
                'attr' => ['placeholder' => 'titre'],
                'required' => true
            ])
            ->add('resume', TextareaType::class, [
                'label' => 'résumé du livre',
                'attr' => ['placeholder' => 'resumé'],
                'required' => true

            ])
            ->add('publishAt', DateType::class, [
                'widget' => 'single_text',
                'input'  => 'datetime_immutable',
                'required' => true
            ])
            ->add('author', TextType::class, [
                'label' => 'Auteur du livre',
                'attr' => ['placeholder' => 'auteur'],
                'required' => true
            ])
            ->add('categories', EntityType::class, [
                // looks for choices from this entity
                'class' => Category::class,
                // used to render a select box, check boxes or radios
                'multiple' => true,
                'expanded' => false,
            ])
            ->add('cover', FileType::class, [
                'label'=> 'Importer une image de couverture',
                // Facultatif si la couverture peut venir de l'API
                'required' => !$options['allow_cover_url'],
            ])
            ->add('save', SubmitType::class, [
                'label' => $options['label_save_edit'],
                'attr' => ['class' => 'btn mt-2']
            ])
        ;
         if ($options['allow_cover_url']) {
            $builder->add('coverUrl', HiddenType::class, [
                'mapped' => false,
                'required' => false,
                // Affiche l'erreur près du champ et non en haut du formulaire
                'error_bubbling' => false,
                'constraints' => [
                    new Url(protocols: ['http', 'https'], message: 'L\'adresse de la couverture n\'est pas valide.'),
                    new Length(max: 255, maxMessage: 'L\'adresse de la couverture dépasse {{ limit }} caractères.'),
                ],
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
            'label_save_edit' => 'Ajouter',
            'allow_cover_url' => false,
        ]);
         $resolver->setAllowedTypes('label_save_edit', 'string');
         $resolver->setAllowedTypes('allow_cover_url', 'bool');
    }
}