<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    public function __construct(
        private ApiClient $apiClient
    ) {}

    #[Route('/login', name: 'app_login')]
    public function login(Request $request): Response
    {
        // If already logged in, redirect to dashboard
        if ($this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $username = $request->request->get('username');
            $password = $request->request->get('password');

            $result = $this->apiClient->login($username, $password);

            if ($result['success']) {
                $this->addFlash('success', 'Bienvenido al panel de administración');
                return $this->redirectToRoute('app_dashboard');
            } else {
                $error = 'Credenciales inválidas. Por favor, intenta nuevamente.';
            }
        }

        return $this->render('security/login.html.twig', [
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): Response
    {
        $this->apiClient->logout();
        $this->addFlash('info', 'Has cerrado sesión correctamente');
        return $this->redirectToRoute('app_login');
    }
}
