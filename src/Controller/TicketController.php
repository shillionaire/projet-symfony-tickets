<?php
namespace App\Controller;
use App\Entity\{Ticket, Status};
use App\Form\TicketType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
class TicketController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET', 'POST'])]
    public function home(Request $request, EntityManagerInterface $em): Response
    {
        $ticket = new Ticket();
        $ticket->status = $em->getRepository(Status::class)->findOneBy(['code' => 'new']);
        $form = $this->createForm(TicketType::class, $ticket);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($ticket);
            $em->flush();
            $this->addFlash('success', 'Votre ticket a été enregistré.');
            return $this->redirectToRoute('home');
        }
        return $this->render('home.html.twig', ['form' => $form]);
    }
    #[Route('/tickets', name: 'tickets')]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('tickets.html.twig', ['tickets' => $em->getRepository(Ticket::class)->findBy([], ['id' => 'DESC'])]);
    }
    #[Route('/tickets/{id}', name: 'ticket_show', requirements: ['id' => '\d+'])]
    public function show(Ticket $ticket): Response
    {
        return $this->render('show.html.twig', ['ticket' => $ticket]);
    }
    #[Route('/tickets/{id}/status', name: 'ticket_status')]
    public function status(Ticket $ticket, Request $request, EntityManagerInterface $em): Response
    {
        return $this->edit($ticket, $request, $em, 'status');
    }
    #[Route('/admin/tickets/new', name: 'ticket_new')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        return $this->edit(new Ticket(), $request, $em, 'admin');
    }
    #[Route('/admin/tickets/{id}/edit', name: 'ticket_edit')]
    public function update(Ticket $ticket, Request $request, EntityManagerInterface $em): Response
    {
        return $this->edit($ticket, $request, $em, 'admin');
    }
    private function edit(Ticket $ticket, Request $request, EntityManagerInterface $em, string $mode): Response
    {
        $form = $this->createForm(TicketType::class, $ticket, ['mode' => $mode]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $ticket->updateClosure();
            $em->persist($ticket);
            $em->flush();
            $this->addFlash('success', 'Ticket enregistré.');
            return $this->redirectToRoute('tickets');
        }
        return $this->render('edit.html.twig', ['form' => $form, 'title' => 'Gestion du ticket']);
    }
}
