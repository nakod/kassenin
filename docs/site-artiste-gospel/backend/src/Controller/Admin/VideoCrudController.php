<?php

namespace App\Controller\Admin;

use App\Entity\Video;
use App\Enum\VideoCategory;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class VideoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Video::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Vidéo')->setEntityLabelInPlural('Vidéos')
            ->setDefaultSort(['position' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre');
        yield TextField::new('youtubeId', 'ID YouTube')->setHelp('La partie après « v= » dans l\'adresse de la vidéo.');
        yield ChoiceField::new('category', 'Catégorie')->setChoices([
            'Clip officiel' => VideoCategory::Clip,
            'Live' => VideoCategory::Live,
            'Coulisses' => VideoCategory::BehindTheScenes,
            'Témoignage' => VideoCategory::Testimony,
        ]);
        yield BooleanField::new('featured', 'Mise en avant');
        yield DateField::new('publishedAt', 'Date');
        yield IntegerField::new('position', 'Ordre');
    }
}
