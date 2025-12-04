<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/news')]
class NewsController extends AbstractController
{
    public function __construct(private ApiClient $apiClient) {}

    #[Route('', name: 'app_news_index', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/news');
        $news = $result['success'] ? ($result['data']['hydra:member'] ?? []) : [];

        return $this->render('news/index.html.twig', ['news' => $news]);
    }

    #[Route('/{id}', name: 'app_news_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/news/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la novedad');
            return $this->redirectToRoute('app_news_index');
        }

        return $this->render('news/show.html.twig', ['news' => $result['data']]);
    }

    #[Route('/new', name: 'app_news_new', methods: ['GET', 'POST'])]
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
                'content' => $request->request->get('content'),
                'type' => $request->request->get('type'),
                'company' => '/api/companies/' . $request->request->get('company'),
            ];

            if ($request->request->get('price')) {
                $data['price'] = (float) $request->request->get('price');
            }

            $result = $this->apiClient->post('/news', $data);

            if ($result['success']) {
                $this->addFlash('success', 'Novedad creada exitosamente');
                return $this->redirectToRoute('app_news_index');
            } else {
                $this->addFlash('danger', 'Error al crear la novedad');
            }
        }

        return $this->render('news/new.html.twig', ['companies' => $companies]);
    }

    #[Route('/{id}/edit', name: 'app_news_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->get('/news/' . $id);
        if (!$result['success']) {
            $this->addFlash('danger', 'Error al cargar la novedad');
            return $this->redirectToRoute('app_news_index');
        }

        $newsItem = $result['data'];
        $companiesResult = $this->apiClient->get('/companies');
        $companies = $companiesResult['success'] ? ($companiesResult['data']['hydra:member'] ?? []) : [];

        if ($request->isMethod('POST')) {
            $data = [
                'title' => $request->request->get('title'),
                'content' => $request->request->get('content'),
                'type' => $request->request->get('type'),
            ];

            if ($request->request->get('price')) {
                $data['price'] = (float) $request->request->get('price');
            }

            $updateResult = $this->apiClient->put('/news/' . $id, $data);

            if ($updateResult['success']) {
                $this->addFlash('success', 'Novedad actualizada exitosamente');
                return $this->redirectToRoute('app_news_index');
            } else {
                $this->addFlash('danger', 'Error al actualizar la novedad');
            }
        }

        return $this->render('news/edit.html.twig', [
            'news' => $newsItem,
            'companies' => $companies,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_news_delete', methods: ['POST'])]
    public function delete(string $id): Response
    {
        if (!$this->apiClient->isAuthenticated()) {
            return $this->redirectToRoute('app_login');
        }

        $result = $this->apiClient->delete('/news/' . $id);

        if ($result['success']) {
            $this->addFlash('success', 'Novedad eliminada exitosamente');
        } else {
            $this->addFlash('danger', 'Error al eliminar la novedad');
        }

        return $this->redirectToRoute('app_news_index');
    }
}
