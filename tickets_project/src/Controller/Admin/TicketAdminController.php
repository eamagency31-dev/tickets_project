<?php
namespace App\Controller\Admin;

use App\Entity\Ticket;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/tickets")
 */
class TicketAdminController extends AbstractController
{
    /**
     * @Route("/", name="admin_ticket_list")
     */
    public function list(EntityManagerInterface $em)
    {
        $this->denyAccessUnlessGranted('ROLE_STAFF');
        $tickets = $em->getRepository(Ticket::class)->findBy([], ['openedAt' => 'DESC']);

        return $this->render('admin/ticket/list.html.twig', ['tickets' => $tickets]);
    }

    /**
     * @Route("/show/{id}", name="admin_ticket_show")
     */
    public function show(Ticket $ticket)
    {
        $this->denyAccessUnlessGranted('ROLE_STAFF');

        return $this->render('admin/ticket/show.html.twig', ['ticket' => $ticket]);
    }

    /**
     * @Route("/edit/{id}", name="admin_ticket_edit")
     */
    public function edit(Ticket $ticket, Request $request, EntityManagerInterface $em)
    {
        $this->denyAccessUnlessGranted('ROLE_STAFF');

        $form = $this->createFormBuilder($ticket)
            ->add('status', null, ['choice_label' => 'name'])
            ->add('responsible', null, ['choice_label' => 'fullName', 'required' => false])
            ->add('category', null, ['choice_label' => 'name'])
            ->add('closedAt')
            ->getForm();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Ticket mis à jour.');
            return $this->redirectToRoute('admin_ticket_list');
        }

        return $this->render('admin/ticket/edit.html.twig', ['form' => $form->createView(), 'ticket' => $ticket]);
    }
}
