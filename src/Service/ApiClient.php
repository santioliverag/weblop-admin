<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class ApiClient
{
    private string $baseUrl;
    private HttpClientInterface $httpClient;
    private RequestStack $requestStack;

    public function __construct(
        HttpClientInterface $httpClient,
        RequestStack $requestStack,
        string $apiBaseUrl
    ) {
        $this->httpClient = $httpClient;
        $this->requestStack = $requestStack;
        $this->baseUrl = rtrim($apiBaseUrl, '/');
        error_log('ApiClient initialized with URL: ' . $this->baseUrl);
    }

    /**
     * Get JWT token from session
     */
    private function getToken(): ?string
    {
        $session = $this->requestStack->getSession();
        return $session->get('jwt_token');
    }

    /**
     * Get default headers with JWT token
     */
    private function getHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $token = $this->getToken();
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        return $headers;
    }

    /**
     * Make a GET request to the API
     */
    public function get(string $endpoint, array $params = []): array
    {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
            
            $response = $this->httpClient->request('GET', $url, [
                'headers' => $this->getHeaders(),
                'query' => $params,
            ]);

            return [
                'success' => true,
                'data' => $response->toArray(),
                'statusCode' => $response->getStatusCode(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'statusCode' => $e->getCode(),
            ];
        }
    }

    /**
     * Make a POST request to the API
     */
    public function post(string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
            
            $response = $this->httpClient->request('POST', $url, [
                'headers' => $this->getHeaders(),
                'json' => $data,
            ]);

            return [
                'success' => true,
                'data' => $response->toArray(),
                'statusCode' => $response->getStatusCode(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'statusCode' => $e->getCode(),
            ];
        }
    }

    /**
     * Make a PUT request to the API
     */
    public function put(string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
            
            $response = $this->httpClient->request('PUT', $url, [
                'headers' => $this->getHeaders(),
                'json' => $data,
            ]);

            return [
                'success' => true,
                'data' => $response->toArray(),
                'statusCode' => $response->getStatusCode(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'statusCode' => $e->getCode(),
            ];
        }
    }

    /**
     * Make a PATCH request to the API
     */
    public function patch(string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
            
            $response = $this->httpClient->request('PATCH', $url, [
                'headers' => $this->getHeaders(),
                'json' => $data,
            ]);

            return [
                'success' => true,
                'data' => $response->toArray(),
                'statusCode' => $response->getStatusCode(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'statusCode' => $e->getCode(),
            ];
        }
    }

    /**
     * Make a DELETE request to the API
     */
    public function delete(string $endpoint): array
    {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
            
            $response = $this->httpClient->request('DELETE', $url, [
                'headers' => $this->getHeaders(),
            ]);

            return [
                'success' => true,
                'statusCode' => $response->getStatusCode(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'statusCode' => $e->getCode(),
            ];
        }
    }

    /**
     * Login and get JWT token
     */
    public function login(string $username, string $password): array
    {
        try {
            $response = $this->httpClient->request('POST', $this->baseUrl . '/login_check', [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'username' => $username,
                    'password' => $password,
                ],
            ]);

            $data = $response->toArray();
        
            if (isset($data['token'])) {
                // Store token in session
                $session = $this->requestStack->getSession();
                $session->set('jwt_token', $data['token']);
                
                // Decode JWT to get user data
                $tokenParts = explode('.', $data['token']);
                if (count($tokenParts) === 3) {
                    $payload = json_decode(base64_decode($tokenParts[1]), true);
                    if ($payload) {
                        $session->set('user_data', [
                            'email' => $payload['username'] ?? null,
                            'roles' => $payload['roles'] ?? [],
                        ]);
                    }
                }
            }

            return [
                'success' => true,
                'data' => $data,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get current user data from API
     */
    public function getUserData(): array
    {
        return $this->get('/users/me');
    }

    /**
     * Logout and clear session
     */
    public function logout(): void
    {
        $session = $this->requestStack->getSession();
        $session->remove('jwt_token');
        $session->remove('user_data');
        $session->invalidate();
    }

    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return $this->getToken() !== null;
    }
}
