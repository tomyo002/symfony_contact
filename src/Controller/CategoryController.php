<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAllAlphabeticallWithContactCount();
        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('category/{id}', name: 'app_category_show', requirements: ['times' => '\d+'])]
    public function show(CategoryRepository $categoryRepository, ContactRepository $contactRepository, int $id): Response
    {
        $category = $categoryRepository->find($id);
        $lstContacts = $contactRepository->findby([], ['lastname' => 'asc', 'firstname' => 'asc']);
        $contacts = [];
        foreach ($lstContacts as $contact) {
            if ($contact->getCategory() === $category) {
                $contacts[] = $contact;
            }
        }

        return $this->render('contact/index.html.twig', [
            'contacts' => $contacts,
            'show_category' => false,
        ]);
    }
}
