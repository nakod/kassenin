<?php

namespace App\Controller\Admin;

use App\Entity\Track;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class TrackCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Track::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Titre')->setEntityLabelInPlural('Titres')
            ->setDefaultSort(['album' => 'ASC', 'position' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('album', 'Album')->hideWhenEmbedded();
        yield IntegerField::new('position', 'N°');
        yield TextField::new('title', 'Titre');
        yield IntegerField::new('duration', 'Durée (secondes)')->hideOnIndex();
        // Extrait audio : ImageField sert ici de simple champ d'upload de fichier.
        yield ImageField::new('previewFile', 'Extrait MP3')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->setFileConstraints(new \Symfony\Component\Validator\Constraints\File(mimeTypes: ['audio/mpeg']))->onlyOnForms();
        yield TextareaField::new('lyrics', 'Paroles')->hideOnIndex();
    }
}
