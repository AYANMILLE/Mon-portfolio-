<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    public function indexAdmin(): Response
    {
        return $this->redirectToRoute('admin_contacts');
    }

    #[Route('/admin/contacts', name: 'admin_contacts')]
    public function index(
        Request $request,
        ContactRepository $contactRepository,
    ): Response {
        // Récupérer le texte recherché
        $search = trim($request->query->get('search', ''));

        // Récupérer le numéro de page
        $page = max(1, $request->query->getInt('page', 1));

        // Nombre de contacts par page
        $limit = 5;

        // Récupérer les contacts
        $contacts = $contactRepository->searchContacts(
            $search,
            $page,
            $limit
        );

        // Compter le nombre total de contacts
        $totalContacts = $contactRepository->countContacts($search);

        // Calculer le nombre total de pages
        $totalPages = max(
            1,
            (int) ceil($totalContacts / $limit)
        );

        // Si quelqu'un arrive sur une page qui n'existe pas
        if ($page > $totalPages) {
            $page = $totalPages;

            $contacts = $contactRepository->searchContacts(
                $search,
                $page,
                $limit
            );
        }

        return $this->render('admin/contacts.html.twig', [
            'contacts' => $contacts,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalContacts' => $totalContacts,
        ]);
    }

    #[Route('/admin/contacts/{id}', name: 'admin_contact_show')]
    public function show(Contact $contact): Response
    {
        return $this->render('admin/contact_show.html.twig', [
            'contact' => $contact,
        ]);
    }

    #[Route(
        '/admin/contacts/{id}/delete',
        name: 'admin_contact_delete',
        methods: ['POST']
    )]
    public function delete(
        Contact $contact,
        EntityManagerInterface $manager,
    ): Response {
        $contactName = $contact->getName();

        $manager->remove($contact);
        $manager->flush();

        $this->addFlash(
            'success',
            "Le contact de $contactName a bien été supprimé."
        );

        return $this->redirectToRoute('admin_contacts');
    }
}
