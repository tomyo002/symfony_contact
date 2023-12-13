<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(ContactRepository $contactRepository, Request $request): Response
    {
        $search = $request->query->get('search', '');
        $contacts = $contactRepository->search($search);

        return $this->render('contact/index.html.twig', ['contacts' => $contacts, 'search' => $search]);
    }

    #[Route('/contact/create', name: 'app_contact_create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isGranted('IS_AUTHENTICATED_FULLY')) {
            $contact = new Contact();
            $form = $this->createForm(ContactType::class, $contact);
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $entityManager->persist($contact);
                $entityManager->flush();

                return $this->redirectToRoute('app_contact');
            }

            return $this->render('contact/create.html.twig', ['form' => $form]);
        }

        return $this->redirectToRoute('app_contact');
    }

    #[Route('/contact/{id}', name: 'app_contact_show', requirements: ['times' => '\d+'])]
    public function show(
        #[MapEntity(expr: 'repository.findWithCategory(id)')]
        Contact $contact
    ): Response {
        return $this->render('contact/show.html.twig', ['contact' => $contact]);
    }

    #[Route('/contact/{id}/update', name: 'app_contact_update', requirements: ['times' => '\d+'])]
    public function update(Contact $contact, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            $form = $this->createForm(ContactType::class, $contact);
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $entityManager->flush();

                return $this->redirectToRoute('app_contact_show', ['id' => $contact->getId()]);
            }

            return $this->render('contact/update.html.twig', ['contact' => $contact, 'form' => $form]);
        }
        return $this->redirectToRoute('app_contact');
    }

    #[Route('/contact/{id}/delete', name: 'app_contact_delete', requirements: ['times' => '\d+'])]
    public function delete(Contact $contact, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            $form = $this->createFormBuilder($contact)
                ->add('delete', SubmitType::class)
                ->add('cancel', SubmitType::class)
                ->getForm();
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->getClickedButton() === $form->get('delete')) {
                $entityManager->remove($contact);
                $entityManager->flush();

                return $this->redirectToRoute('app_contact');
            }
            if ($form->isSubmitted() && $form->getClickedButton() === $form->get('cancel')) {
                return $this->redirectToRoute('app_contact_show', ['id' => $contact->getId()]);
            }

            return $this->render('contact/delete.html.twig', ['contact' => $contact, 'form' => $form]);
        }
        return $this->redirectToRoute('app_contact');
    }
}
