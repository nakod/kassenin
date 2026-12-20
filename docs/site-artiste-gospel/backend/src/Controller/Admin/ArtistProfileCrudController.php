<?php

namespace App\Controller\Admin;

use App\Entity\ArtistProfile;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TelephoneField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

class ArtistProfileCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return ArtistProfile::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Profil')->setEntityLabelInPlural('Profil de l\'artiste');
    }

    public function configureActions(Actions $actions): Actions
    {
        // Une seule fiche : on interdit la suppression.
        return $actions->disable(Action::DELETE);
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Textes');
        yield TextField::new('name', 'Nom de scène');
        yield TextField::new('tagline', 'Phrase d\'accroche (en-tête)')->hideOnIndex();
        yield TextField::new('bioTitle', 'Titre de la biographie')->hideOnIndex();
        yield TextareaField::new('shortBio', 'Biographie courte')->hideOnIndex();
        yield TextareaField::new('longBio', 'Biographie complète')->hideOnIndex();
        yield TextField::new('origin', 'Origine')->hideOnIndex();
        yield IntegerField::new('debutYear', 'Année des débuts')->hideOnIndex();
        yield TextField::new('languages', 'Langues chantées')->hideOnIndex();
        yield TextareaField::new('quote', 'Verset / citation (bandeau)')->hideOnIndex();
        yield TextField::new('quoteReference', 'Référence')->hideOnIndex();
        yield FormField::addTab('Images & fichiers');
        yield ImageField::new('heroImage', 'Photo plein écran (en-tête)')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->hideOnIndex();
        yield ImageField::new('portraitImage', 'Portrait (biographie)')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->hideOnIndex();
        yield ImageField::new('bandImage', 'Photo de concert (bandeau)')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->hideOnIndex();
        yield ImageField::new('pressKitFile', 'Kit presse (PDF)')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->setFileConstraints(new \Symfony\Component\Validator\Constraints\File(mimeTypes: ['application/pdf']))->hideOnIndex();
        yield ColorField::new('accentColor', 'Couleur d\'accent');
        yield FormField::addTab('Contacts & réseaux');
        yield EmailField::new('bookingEmail', 'E-mail de booking');
        yield TelephoneField::new('phone', 'Téléphone / WhatsApp')->hideOnIndex();
        yield UrlField::new('instagramUrl', 'Instagram')->hideOnIndex();
        yield UrlField::new('facebookUrl', 'Facebook')->hideOnIndex();
        yield UrlField::new('youtubeUrl', 'YouTube')->hideOnIndex();
        yield UrlField::new('tiktokUrl', 'TikTok')->hideOnIndex();
    }
}
