<?php

namespace App\Controller\Admin;

use App\Entity\Concert;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

class ConcertCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Concert::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Concert')->setEntityLabelInPlural('Concerts')
            ->setDefaultSort(['startsAt' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield DateTimeField::new('startsAt', 'Date et heure');
        yield TextField::new('city', 'Ville');
        yield TextField::new('country', 'Pays');
        yield TextField::new('venue', 'Lieu / église');
        yield TextField::new('organizer', 'Organisateur')->hideOnIndex();
        yield UrlField::new('ticketUrl', 'Lien billetterie')->hideOnIndex();
        yield ImageField::new('flyerImage', 'Affiche')->setBasePath('uploads')->setUploadDir('public/uploads')->setUploadedFileNamePattern('[slug]-[randomhash].[extension]')->hideOnIndex();
        yield BooleanField::new('published', 'En ligne');
    }
}
