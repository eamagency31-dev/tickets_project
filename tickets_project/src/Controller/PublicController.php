<?php
namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PublicController extends AbstractController
{
    /**
     * @Route("/", name="homepage")
     */
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $ticket = new Ticket();
        $form = $this->createForm(TicketType::class, $ticket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $status = $em->getRepository('App:Status')->findOneBy(['name' => 'Nouveau']);
            if (!$status) {
                throw $this->createNotFoundException('Status "Nouveau" introuvable. Charger les fixtures.');
            }
            $ticket->setStatus($status);
            $em->persist($ticket);
            $em->flush();

            $this->addFlash('success', 'Ticket envoyé, merci — nous reviendrons vers vous.');
            return $this->redirectToRoute('homepage');
        }

        return $this->render('public/home.html.twig', [
            'ticketForm' => $form->createView()
        ]);
    }
}
