<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/properties')]
class PropertyController extends AbstractController
{
    public function __construct(private ApiClient $apiClient) {}

    #[Route('', name: 'app_property_index', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/properties');
        $properties = $result['success'] ? ($result['data']['hydra:member'] ?? []) : [];

        return $this->render('property/index.html.twig', ['properties' => $properties]);
    }

    #[Route('/{id}', name: 'app_property_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/properties/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la propiedad');
            return $this->redirectToRoute('app_property_index');
        }

        return $this->render('property/show.html.twig', ['property' => $result['data']]);
    }

    #[Route('/new', name: 'app_property_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'title' => $request->request->get('title'),
                'description' => $request->request->get('description'),
                'price' => (float) $request->request->get('price'),
                'type' => $request->request->get('type'),
                'address' => $request->request->get('address'),
                'company' => '/api/companies/' . $request->request->get('company'),
            ];

            $result = $this->apiClient->post('/properties', $data);

            if ($result['success']) {
                $this->addFlash('success', 'Propiedad creada exitosamente');
                return $this->redirectToRoute('app_property_index');
            } else {
                $this->addFlash('danger', 'Error al crear la propiedad');
            }
        }

        return $this->render('property/new.html.twig', ['companies' => $companies]);
    }

    #[Route('/{id}/edit', name: 'app_property_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/properties/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la propiedad');
            return $this->redirectToRoute('app_property_index');
        }

        $property = $result['data'];
        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'title' => $request->request->get('title'),
                'description' => $request->request->get('description'),
                'price' => (float) $request->request->get('price'),
                'type' => $request->request->get('type'),
                'address' => $request->request->get('address'),
            ];

            $updateResult = $this->apiClient->put('/properties/' . $id, $data);

            if ($updateResult['success']) {
                $this->addFlash('success', 'Propiedad actualizada exitosamente');
                return $this->redirectToRoute('app_property_index');
            } else {
                $this->addFlash('danger', 'Error al actualizar la propiedad');
            }
        }

        return $this->render('property/edit.html.twig', [
            'property' => $property,
            'companies' => $companies,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_property_delete', methods: ['POST'])]
    public function delete(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->delete('/properties/' . $id);

        if ($result['success']) {
            $this->addFlash('success', 'Propiedad eliminada exitosamente');
        } else {
            $this->addFlash('danger', 'Error al eliminar la propiedad');
        }

        return $this->redirectToRoute('app_property_index');
    }
}
