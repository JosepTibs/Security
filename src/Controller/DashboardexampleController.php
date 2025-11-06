<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardexampleController
{
    #[Route('/dashboard', name: 'dashboard')]
    public function dashboard(): Response
    {
        return new Response("Welcome to the dashboard! (protected area)");
    }
}
