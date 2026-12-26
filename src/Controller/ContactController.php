<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Repository\MesImageRepository;
use App\Service\MenuService;
use App\Service\ParameterService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\ServiceRepository;
use App\Service\TexteService;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactController extends AbstractController
{
    /**
     * @Route("/contact", name="app_contact")
     */
    public function index(
        ParameterService $parameterService,
        Request $request,
        EntityManagerInterface $manager,
        ServiceRepository $serviceRepository,
        MenuService $menuService,
        MesImageRepository $mesImageRepository,
        TexteService $texteService,
        LoggerInterface $logger,
        MailerInterface $mailer
    ): Response {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, null, [
            'service_repository' => $serviceRepository,
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $contact = $form->getData();
            $manager->persist($contact);
            $manager->flush();

            // Contenu de l'email
            $messageContent = $contact->getMessage() . "\n\n" .
                            "Nom: " . $contact->getNom() . "\n" .
                            "Prénom: " . $contact->getPrenom() . "\n" .
                            "Téléphone: " . $contact->getTelephone();

            // Le message est déjà enregistré (admin > Contacts) : un échec d'envoi ne doit pas afficher d'erreur au visiteur
            try {
                // Gmail refuse d'expédier au nom du visiteur : son adresse va dans « Répondre à »
                $mailer->send((new Email())
                    ->from($parameterService->getSiteEmail())
                    ->to($parameterService->getSiteEmail())
                    ->replyTo($contact->getEmail())
                    ->subject($contact->getTitre())
                    ->text($messageContent));
            } catch (\Throwable $e) {
                $logger->error('Envoi du message de contact impossible', ['exception' => $e]);
            }

            $this->addFlash('contact', 'Merci, nous avons bien reçu votre message. Nous vous répondrons dans les plus brefs délais.');

            return $this->redirectToRoute('app_contact');
        }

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
            'lien_donation' => $texteService->getParametreByName('lien_donation')
        ];

        $choices = $serviceRepository->findAllTitres();
        $images = $mesImageRepository->findAll();

        return $this->render('contact.html.twig', [
            'current_menu' => 'contact',
            'parametres'   => $parametres,
            'form' => $form->createView(),
            'choices' => $choices,
            'images' => $images,
        ]);
    }
}
