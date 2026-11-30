<?php

namespace App\Controller\Admin;

use App\Config\GameStatus;
use App\Entity\Game;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;

class GameCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Game::class;
    }
    
    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('id', 'UUID')
            ->hideOnForm();

        yield IntegerField::new('score');

        yield ChoiceField::new('gameStatus')->setChoices(GameStatus::cases());

        yield DateTimeField::new('startDateTime');

        yield DateTimeField::new('endDateTime');
    }
}
