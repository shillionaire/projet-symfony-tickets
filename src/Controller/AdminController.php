<?php
namespace App\Controller;
use App\Entity\{Category, Status, Assignee};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
class AdminController extends AbstractController
{
    private const TYPES = ['categories' => Category::class, 'etats' => Status::class, 'responsables' => Assignee::class];

    #[Route('/admin/{type}', name: 'reference_list', requirements: ['type' => 'categories|etats|responsables'])]
    public function index(string $type, EntityManagerInterface $em): Response
    {
        return $this->render('references.html.twig', ['type' => $type, 'items' => $em->getRepository(self::TYPES[$type])->findAll()]);
    }
    #[Route('/admin/{type}/edit/{id}', name: 'reference_edit', requirements: ['type' => 'categories|etats|responsables', 'id' => '\d+'], defaults: ['id' => 0])]
    public function edit(string $type, int $id, Request $request, EntityManagerInterface $em): Response
    {
        $class = self::TYPES[$type];
        $item = $id ? $em->find($class, $id) : new $class();
        if (!$item) {
            throw $this->createNotFoundException();
        }
        $form = $this->createFormBuilder($item)
            ->add('name', TextType::class, ['label' => 'Libellé'])
            ->getForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Libellé enregistré.');
            return $this->redirectToRoute('reference_list', ['type' => $type]);
        }
        return $this->render('edit.html.twig', ['form' => $form, 'title' => 'Gestion : '.$type]);
    }
}
