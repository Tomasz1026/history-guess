<?php

namespace App\Controller\Admin;

use App\Config\RoundStatus;
use App\Entity\GameRound;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

class GameRoundCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return GameRound::class;
    }
    
    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('id', 'UUID')
            ->hideOnForm();

        yield IntegerField::new('round');

        yield ChoiceField::new('roundStatus')->setChoices(RoundStatus::cases());

        yield IntegerField::new('attempts');
    }
}
