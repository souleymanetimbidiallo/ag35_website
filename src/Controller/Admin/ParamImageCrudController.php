<?php

namespace App\Controller\Admin;

use App\Entity\ParamImage;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ParamImageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ParamImage::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInPlural('Partenaires')
            ->setEntityLabelInSingular('Partenaire')

            ->setPageTitle("index", "AG35 - Administration des Partenaires & Sponsors")

            ->setPaginatorPageSize(10)
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig');
    }


    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('imageName');
        yield ImageField::new('imageName')
            ->setBasePath('/img/ag35') // Chemin de base pour afficher l'image
            ->setUploadDir('public/img/ag35')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setLabel('Photo') // Libellé du champ
            ->onlyOnForms(); // Afficher le champ uniquement sur les formulaires
    }
}
