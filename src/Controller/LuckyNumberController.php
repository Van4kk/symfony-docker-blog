<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LuckyNumberController extends AbstractController
{
    #[Route('/lucky/number', name: 'luckyNumber')]
    public function index(): Response
    {
        return $this->render('luckyNumber.html.twig', [
            'luckyNumber' => random_int(1, 10000),
        ]);
    }
}
