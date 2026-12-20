<?php

namespace App\Controller\Admin;

use App\Entity\BookingRequest;
use App\Enum\BookingStatus;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TelephoneField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/** Les demandes arrivent du site : ici on les lit et on change leur statut. */
class BookingRequestCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return BookingRequest::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Demande')->setEntityLabelInPlural('Demandes d\'invitation')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions->disable(Action::NEW)->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        yield DateTimeField::new('createdAt', 'Reçue le')->setFormTypeOption('disabled', true);
        yield TextField::new('name', 'Nom')->setFormTypeOption('disabled', true);
        yield TextField::new('organization', 'Église / organisation')->setFormTypeOption('disabled', true);
        yield EmailField::new('email', 'E-mail')->setFormTypeOption('disabled', true);
        yield TelephoneField::new('phone', 'Téléphone')->hideOnIndex()->setFormTypeOption('disabled', true);
        yield ChoiceField::new('eventType', 'Type')->setChoices(BookingRequest::EVENT_TYPES)->setFormTypeOption('disabled', true);
        yield TextField::new('dateAndCity', 'Date et ville')->setFormTypeOption('disabled', true);
        yield TextareaField::new('message', 'Message')->hideOnIndex()->setFormTypeOption('disabled', true);
        yield ChoiceField::new('status', 'Statut')->setChoices([
            'Nouvelle' => BookingStatus::New,
            'En cours' => BookingStatus::InProgress,
            'Acceptée' => BookingStatus::Accepted,
            'Refusée' => BookingStatus::Declined,
        ])->renderAsBadges([
            BookingStatus::New->value => 'warning',
            BookingStatus::InProgress->value => 'info',
            BookingStatus::Accepted->value => 'success',
            BookingStatus::Declined->value => 'secondary',
        ]);
    }
}
