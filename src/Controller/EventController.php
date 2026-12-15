<?php

namespace App\Controller;


use App\Repository\MesImageRepository;


use App\Repository\EvenementRepository;

use App\Service\MenuService;
use App\Service\ParameterService;
use App\Service\TexteService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Evenement;
use App\Entity\Inscription;
use App\Form\InscriptionType;
use App\Service\AgendaEvenement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class EventController extends AbstractController
{
/**
 * @Route("/evenement/{id}", name="app_evenement_details")
 */
public function show(EvenementRepository $evenementRepository, ParameterService $parameterService, MenuService $menuService, MesImageRepository $mesImageRepository, Request $request, EntityManagerInterface $manager, $id): Response
{
    $parametres = [
        'site_name' => $parameterService->getSiteName(),
        'nom_association' => $parameterService->getParametreByName("nom_association"),
        'address' => $parameterService->getSiteAdresse(),
        'email' => $parameterService->getSiteEmail(),
        'telephone' => $parameterService->getSiteTelephone(),
        'lien_page_fb' => $parameterService->getLienPageFb(),
        'lien_groupe_fb' => $parameterService->getLienGroupeFb(),
        'lien_whatsApp' => $parameterService->getLienWhatsApp(),
        'menu_accueil' => $menuService->getAccueil(),
        'menu_apropos' => $menuService->getApropos(),
        'menu_activite' => $menuService->getActivite(),
        'menu_multimedia' => $menuService->getMultimedia(),
        'menu_donation' => $menuService->getDonation(),
        'menu_adhesion' => $menuService->getAdhesion(),
        'menu_hebergement' => $menuService->getHebergement(),
        'menu_contact' => $menuService->getContact(),
        'menu_evenement' => $menuService->getEvenement(),
        'menu_actualite' => $menuService->getActualite(),
        'menu_guide' => $menuService->getGuide(),
        'menu_volontariat' => $menuService->getVolontariat(),
        'nos_valeurs' => $parameterService->getParametreByName("nos_valeurs"),
        'texte_nos_valeurs' => $parameterService->getParametreByName("texte_nos_valeurs"),
        'nos_gouvernances' => $parameterService->getParametreByName("nos_gouvernances"),
        'texte_nos_gouvernances' => $parameterService->getParametreByName("texte_nos_gouvernances"),
        'nos_partenaires' => $parameterService->getParametreByName("nos_partenaires"),
        'texte_nos_partenaires' => $parameterService->getParametreByName("texte_nos_partenaires"),
        'nous_sommes' => $parameterService->getParametreByName("site_nous_sommes"),
        'lien_donation' => $parameterService->getParametreByName('lien_donation'),
        'lien_billeterie' => $parameterService->getParametreByName('lien_billeterie')
    ];

    $images = $mesImageRepository->findAll();
    $evenement = $evenementRepository->find($id);
    if (!$evenement) {
        throw $this->createNotFoundException();
    }

    // Inscription sur le site : seulement pour un événement à venir sans billetterie externe
    $form = null;
    if ($evenement->getDateDebut() > new \DateTime() && !$evenement->getLienBilleterie()) {
        $inscription = (new Inscription())->setEvenement($evenement);
        $form = $this->createForm(InscriptionType::class, $inscription);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($inscription);
            $manager->flush();
            $this->addFlash('inscription', 'Merci ' . $inscription->getPrenom() . ', votre inscription est enregistrée. À bientôt !');

            return $this->redirect($this->generateUrl('app_evenement_details', ['id' => $evenement->getId()]) . '#inscription');
        }
    }

    $url = $this->generateUrl('app_evenement_details', ['id' => $evenement->getId()], UrlGeneratorInterface::ABSOLUTE_URL);

    return $this->render('details_event.html.twig', [
        'current_menu' => 'evenements',
        'form' => $form ? $form->createView() : null,
        'lien_google_agenda' => AgendaEvenement::lienGoogle($evenement, $url),
        'parametres' => $parametres,
        'images' => $images,
        'evenement' => $evenement
    ]);
}




/**
 * @Route("/evenement/{id<\d+>}/agenda.ics", name="app_evenement_ics")
 */
public function ics(Evenement $evenement): Response
{
    $url = $this->generateUrl('app_evenement_details', ['id' => $evenement->getId()], UrlGeneratorInterface::ABSOLUTE_URL);

    return new Response(AgendaEvenement::ics($evenement, $url), 200, [
        'Content-Type' => 'text/calendar; charset=utf-8',
        'Content-Disposition' => 'attachment; filename="ag35-evenement-' . $evenement->getId() . '.ics"',
    ]);
}

/**
 * @Route("/evenements", name="app_evenements")
 */
public function index(ParameterService $parameterService, MenuService $menuService, MesImageRepository $mesImageRepository, EvenementRepository $evenementRepository): Response
{
    $parametres = [
        'site_name' => $parameterService->getSiteName(),
        'nom_association' => $parameterService->getParametreByName("nom_association"),
        'address' => $parameterService->getSiteAdresse(),
        'email' => $parameterService->getSiteEmail(),
        'telephone' => $parameterService->getSiteTelephone(),
        'lien_page_fb' => $parameterService->getLienPageFb(),
        'lien_groupe_fb' => $parameterService->getLienGroupeFb(),
        'lien_whatsApp' => $parameterService->getLienWhatsApp(),
        'menu_accueil' => $menuService->getAccueil(),
        'menu_apropos' => $menuService->getApropos(),
        'menu_activite' => $menuService->getActivite(),
        'menu_multimedia' => $menuService->getMultimedia(),
        'menu_donation' => $menuService->getDonation(),
        'menu_adhesion' => $menuService->getAdhesion(),
        'menu_hebergement' => $menuService->getHebergement(),
        'menu_contact' => $menuService->getContact(),
        'menu_evenement' => $menuService->getEvenement(),
        'menu_actualite' => $menuService->getActualite(),
        'menu_guide' => $menuService->getGuide(),
        'menu_volontariat' => $menuService->getVolontariat(),
        'nos_valeurs' => $parameterService->getParametreByName("nos_valeurs"),
        'texte_nos_valeurs' => $parameterService->getParametreByName("texte_nos_valeurs"),
        'nos_gouvernances' => $parameterService->getParametreByName("nos_gouvernances"),
        'texte_nos_gouvernances' => $parameterService->getParametreByName("texte_nos_gouvernances"),
        'nos_partenaires' => $parameterService->getParametreByName("nos_partenaires"),
        'texte_nos_partenaires' => $parameterService->getParametreByName("texte_nos_partenaires"),
        'nous_sommes' => $parameterService->getParametreByName("site_nous_sommes"),
        'lien_donation' => $parameterService->getParametreByName('lien_donation'),
        'lien_billeterie' => $parameterService->getParametreByName('lien_billeterie')
    ];

    $images = $mesImageRepository->findAll();

    $evenements_a_venir = $evenementRepository->findUpcomingEvents();
    $tous_les_evenements = $evenementRepository->findAll();

    return $this->render('event.html.twig', [
        'current_menu' => 'evenements',
        'parametres' => $parametres,
        'images' => $images,
        'evenements_a_venir' => $evenements_a_venir,
        'tous_les_evenements' => $tous_les_evenements,
    ]);
}

}
