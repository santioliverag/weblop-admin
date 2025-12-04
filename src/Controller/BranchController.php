<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/branches')]
class BranchController extends AbstractController
{
    public function __construct(private ApiClient $apiClient) {}

    #[Route('', name: 'app_branch_index', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/branches');
        $branches = $result['success'] ? ($result['data']['hydra:member'] ?? []) : [];

        return $this->render('branch/index.html.twig', ['branches' => $branches]);
    }

    #[Route('/{id}', name: 'app_branch_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/branches/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la sucursal');
            return $this->redirectToRoute('app_branch_index');
        }

        return $this->render('branch/show.html.twig', ['branch' => $result['data']]);
    }

    #[Route('/new', name: 'app_branch_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'name' => $request->request->get('name'),
                'address' => $request->request->get('address'),
                'phone' => $request->request->get('phone'),
                'email' => $request->request->get('email'),
                'company' => '/api/companies/' . $request->request->get('company'),
            ];

            $result = $this->apiClient->post('/branches', $data);

            if ($result['success']) {
                $this->addFlash('success', 'Sucursal creada exitosamente');
                return $this->redirectToRoute('app_branch_index');
            } else {
                $this->addFlash('danger', 'Error al crear la sucursal');
            }
        }

        return $this->render('branch/new.html.twig', ['companies' => $companies]);
    }

    #[Route('/{id}/edit', name: 'app_branch_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/branches/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la sucursal');
            return $this->redirectToRoute('app_branch_index');
        }

        $branch = $result['data'];
        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'name' => $request->request->get('name'),
                'address' => $request->request->get('address'),
                'phone' => $request->request->get('phone'),
                'email' => $request->request->get('email'),
            ];

            $updateResult = $this->apiClient->put('/branches/' . $id, $data);

            if ($updateResult['success']) {
                $this->addFlash('success', 'Sucursal actualizada exitosamente');
                return $this->redirectToRoute('app_branch_index');
            } else {
                $this->addFlash('danger', 'Error al actualizar la sucursal');
            }
        }

        return $this->render('branch/edit.html.twig', [
            'branch' => $branch,
            'companies' => $companies,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_branch_delete', methods: ['POST'])]
    public function delete(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->delete('/branches/' . $id);

        if ($result['success']) {
            $this->addFlash('success', 'Sucursal eliminada exitosamente');
        } else {
            $this->addFlash('danger', 'Error al eliminar la sucursal');
        }

        return $this->redirectToRoute('app_branch_index');
    }
}
