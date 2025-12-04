<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    public function __construct(
        private ApiClient $apiClient,
        private RequestStack $requestStack
    ) {}

    #[Route('/', name: 'app_dashboard')]
    public function index(): Response
    {
        // Check if user is authenticated
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $session = $this->requestStack->getSession();
        $userData = $session->get('user_data', []);

        // Get statistics from API
        $companies = $this->apiClient->get('/companies');
        $users = $this->apiClient->get('/users');
        $branches = $this->apiClient->get('/branches');
        $news = $this->apiClient->get('/news');
        $properties = $this->apiClient->get('/properties');

        $stats = [
            'companies' => $companies['success'] ? count($companies['data']['hydra:member'] ?? []) : 0,
            'users' => $users['success'] ? count($users['data']['hydra:member'] ?? []) : 0,
            'branches' => $branches['success'] ? count($branches['data']['hydra:member'] ?? []) : 0,
            'news' => $news['success'] ? count($news['data']['hydra:member'] ?? []) : 0,
            'properties' => $properties['success'] ? count($properties['data']['hydra:member'] ?? []) : 0,
        ];

        return $this->render('dashboard/index.html.twig', [
            'user' => $userData,
            'stats' => $stats,
        ]);
    }
}
