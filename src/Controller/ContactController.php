<?php

namespace App\Controller;

use App\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(ContactRepository $contactRepository): Response
    {
        $contacts = $contactRepository->findBy([], ['lastname' => 'asc', 'firstname' => 'asc']);

        return $this->render('contact/index.html.twig', ['contacts' => $contacts]);
    }

    #[Route('/contact/{contactId}', requirements: ['times' => '\d+'])]
    public function show(int $contactId, ContactRepository $contactRepository): Response
    {
        $contact = $contactRepository->find($contactId);
        if (null == $contact) {
            throw $this->createNotFoundException("le contact n'existe pas");
        }

        return $this->render('contact/show.twig',["contact"=>$contact]);
    }
}
