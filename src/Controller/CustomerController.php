<?php

namespace App\Controller;

use App\Entity\Customer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route("/customer")]
class CustomerController extends AbstractController
{
    #[Route(name: "create_customer")]
    public function createCustomer(EntityManagerInterface $entityManager): Response
    {
        $customer = new Customer();
        $customer->setName("Juan Lopez");
        $customer->setEmail("juanlopez|email.com");
        $customer->setPassword("abcde");

        $entityManager->persist($customer);
        $entityManager->flush();

        return new Response('saved new customer with id ' . $customer->getId());
    }
}
