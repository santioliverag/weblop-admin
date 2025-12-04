<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/users')]
class UserController extends AbstractController
{
    public function __construct(
        private ApiClient $apiClient
    ) {}

    #[Route('', name: 'app_user_index', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/users');
        $users = $result['success'] ? ($result['data']['hydra:member'] ?? []) : [];

        return $this->render('user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/{id}', name: 'app_user_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/users/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar el usuario');
            return $this->redirectToRoute('app_user_index');
        }

        return $this->render('user/show.html.twig', ['user' => $result['data']]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        // Get companies for the dropdown
        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'email' => $request->request->get('email'),
                'password' => $request->request->get('password'),
                'roles' => [$request->request->get('role')],
                'company' => '/api/companies/' . $request->request->get('company'),
            ];

            $result = $this->apiClient->post('/users', $data);

            if ($result['success']) {
                $this->addFlash('success', 'Usuario creado exitosamente');
                return $this->redirectToRoute('app_user_index');
            } else {
                $this->addFlash('danger', 'Error al crear el usuario: ' . ($result['error'] ?? 'Error desconocido'));
            }
        }

        return $this->render('user/new.html.twig', [
            'companies' => $companies,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/users/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar el usuario');
            return $this->redirectToRoute('app_user_index');
        }

        $user = $result['data'];
        
        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'email' => $request->request->get('email'),
                'roles' => [$request->request->get('role')],
            ];

            if ($request->request->get('password')) {
                $data['password'] = $request->request->get('password');
            }

            if ($request->request->get('company')) {
                $data['company'] = '/api/companies/' . $request->request->get('company');
            }

            $updateResult = $this->apiClient->put('/users/' . $id, $data);

            if ($updateResult['success']) {
                $this->addFlash('success', 'Usuario actualizado exitosamente');
                return $this->redirectToRoute('app_user_index');
            } else {
                $this->addFlash('danger', 'Error al actualizar el usuario');
            }
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'companies' => $companies,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_user_delete', methods: ['POST'])]
    public function delete(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->delete('/users/' . $id);

        if ($result['success']) {
            $this->addFlash('success', 'Usuario eliminado exitosamente');
        } else {
            $this->addFlash('danger', 'Error al eliminar el usuario');
        }

        return $this->redirectToRoute('app_user_index');
    }
}
