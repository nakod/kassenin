<?php

namespace App\Controller\Admin;

use App\Entity\Album;
use App\Enum\ReleaseType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

class AlbumCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Album::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Sortie')->setEntityLabelInPlural('Albums & singles')
            ->setDefaultSort(['releaseDate' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield ImageField::new('coverImage', 'Pochette')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]');
        yield TextField::new('title', 'Titre');
        yield SlugField::new('slug')->setTargetFieldName('title')->hideOnIndex();
        yield ChoiceField::new('type', 'Type')->setChoices(array_combine(
            array_map(fn (ReleaseType $t) => $t->label(), ReleaseType::cases()), ReleaseType::cases()
        ));
        yield DateField::new('releaseDate', 'Date de sortie');
        yield TextField::new('label', 'Label')->hideOnIndex();
        yield TextareaField::new('description', 'Présentation')->hideOnIndex();
        yield BooleanField::new('featured', 'Mis en avant');
        yield BooleanField::new('published', 'En ligne');
        yield FormField::addFieldset('Liens d\'écoute');
        yield UrlField::new('spotifyUrl', 'Spotify')->hideOnIndex();
        yield UrlField::new('appleMusicUrl', 'Apple Music')->hideOnIndex();
        yield UrlField::new('youtubeMusicUrl', 'YouTube / YouTube Music')->hideOnIndex();
        yield UrlField::new('deezerUrl', 'Deezer')->hideOnIndex();
        yield UrlField::new('boomplayUrl', 'Boomplay')->hideOnIndex();
        yield FormField::addFieldset('Titres');
        yield CollectionField::new('tracks', 'Titres')->useEntryCrudForm(TrackCrudController::class)->onlyOnForms();
    }
}
