<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/companies')]
class CompanyController extends AbstractController
{
    public function __construct(
        private ApiClient $apiClient
    ) {}

    #[Route('', name: 'app_company_index', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/companies');

        $companies = [];
        if ($result['success']) {
            $companies = $result['data']['hydra:member'] ?? [];
        } else {
            $this->addFlash('danger', 'Error al cargar las empresas: ' . ($result['error'] ?? 'Error desconocido'));
        }

        return $this->render('company/index.html.twig', [
            'companies' => $companies,
        ]);
    }

    #[Route('/new', name: 'app_company_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        if ($request->isMethod('POST')) {
            $data = [
                'name' => $request->request->get('name'),
                'slug' => $request->request->get('slug'),
                'logo' => $request->request->get('logo'),
                'isActive' => $request->request->get('isActive') === '1',
            ];

            $result = $this->apiClient->post('/companies', $data);

            if ($result['success']) {
                $this->addFlash('success', 'Empresa creada exitosamente');
                return $this->redirectToRoute('app_company_index');
            } else {
                $this->addFlash('danger', 'Error al crear la empresa: ' . ($result['error'] ?? 'Error desconocido'));
            }
        }

        return $this->render('company/new.html.twig');
    }

    #[Route('/{id}', name: 'app_company_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/companies/' . $id);

        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la empresa');
            return $this->redirectToRoute('app_company_index');
        }

        return $this->render('company/show.html.twig', [
            'company' => $result['data'],
        ]);
    }

    #[Route('/{id}/edit', name: 'app_company_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        // Get current company data
        $result = $this->apiClient->get('/companies/' . $id);
        
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la empresa');
            return $this->redirectToRoute('app_company_index');
        }

        $company = $result['data'];

        if ($request->isMethod('POST')) {
            $data = [
                'name' => $request->request->get('name'),
                'slug' => $request->request->get('slug'),
                'logo' => $request->request->get('logo'),
                'isActive' => $request->request->get('isActive') === '1',
            ];

            $updateResult = $this->apiClient->put('/companies/' . $id, $data);

            if ($updateResult['success']) {
                $this->addFlash('success', 'Empresa actualizada exitosamente');
                return $this->redirectToRoute('app_company_index');
            } else {
                $this->addFlash('danger', 'Error al actualizar la empresa: ' . ($updateResult['error'] ?? 'Error desconocido'));
            }
        }

        return $this->render('company/edit.html.twig', [
            'company' => $company,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_company_delete', methods: ['POST'])]
    public function delete(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->delete('/companies/' . $id);

        if ($result['success']) {
            $this->addFlash('success', 'Empresa eliminada exitosamente');
        } else {
            $this->addFlash('danger', 'Error al eliminar la empresa: ' . ($result['error'] ?? 'Error desconocido'));
        }

        return $this->redirectToRoute('app_company_index');
    }
}
