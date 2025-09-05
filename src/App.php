<?php

namespace App;

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

class App
{
    private RouteCollection $routes;
    private Request $request;

    public function __construct()
    {
        $this->routes = new RouteCollection();
        $this->request = Request::createFromGlobals();
        $this->setupRoutes();
    }

    private function setupRoutes(): void
    {
        // Public routes
        $this->routes->add('home', new Route('/', ['controller' => HomeController::class, 'action' => 'index']));
        $this->routes->add('pricing', new Route('/pricing', ['controller' => HomeController::class, 'action' => 'pricing']));
        $this->routes->add('login', new Route('/login', ['controller' => AuthController::class, 'action' => 'login']));
        $this->routes->add('register', new Route('/register', ['controller' => AuthController::class, 'action' => 'register']));
        $this->routes->add('logout', new Route('/logout', ['controller' => AuthController::class, 'action' => 'logout']));

        // Auth routes
        $this->routes->add('auth_google', new Route('/auth/google', ['controller' => AuthController::class, 'action' => 'googleLogin']));
        $this->routes->add('auth_google_callback', new Route('/auth/google/callback', ['controller' => AuthController::class, 'action' => 'googleCallback']));

        // Protected routes
        $this->routes->add('dashboard', new Route('/dashboard', [
            'controller' => DashboardController::class,
            'action' => 'index',
            'middleware' => [AuthMiddleware::class]
        ]));

        // Premium content (requires paid subscription)
        $this->routes->add('premium', new Route('/premium', [
            'controller' => DashboardController::class,
            'action' => 'premium',
            'middleware' => [AuthMiddleware::class, RoleMiddleware::class],
            'roles' => [ROLE_USER, ROLE_ADMIN]
        ]));

        // Admin routes
        $this->routes->add('admin_dashboard', new Route('/admin', [
            'controller' => AdminController::class,
            'action' => 'dashboard',
            'middleware' => [AuthMiddleware::class, RoleMiddleware::class],
            'roles' => [ROLE_ADMIN]
        ]));

        $this->routes->add('admin_users', new Route('/admin/users', [
            'controller' => AdminController::class,
            'action' => 'users',
            'middleware' => [AuthMiddleware::class, RoleMiddleware::class],
            'roles' => [ROLE_ADMIN]
        ]));
    }

    public function run(): void
    {
        try {
            $context = new RequestContext();
            $context->fromRequest($this->request);

            $matcher = new UrlMatcher($this->routes, $context);
            $parameters = $matcher->match($this->request->getPathInfo());

            $controller = $parameters['controller'];
            $action = $parameters['action'];
            $middleware = $parameters['middleware'] ?? [];
            $roles = $parameters['roles'] ?? [];

            // Execute middleware
            foreach ($middleware as $middlewareClass) {
                $middlewareInstance = new $middlewareClass();
                $response = $middlewareInstance->handle($this->request, $roles);
                if ($response) {
                    $response->send();
                    return;
                }
            }

            // Execute controller action
            $controllerInstance = new $controller();
            $response = $controllerInstance->$action($this->request, $parameters);

            if ($response instanceof Response) {
                $response->send();
            } else {
                echo $response;
            }

        } catch (ResourceNotFoundException $e) {
            $this->handle404();
        } catch (MethodNotAllowedException $e) {
            $this->handle405();
        } catch (Exception $e) {
            $this->handle500($e);
        }
    }

    private function handle404(): void
    {
        http_response_code(404);
        echo $this->renderTemplate('errors/404');
    }

    private function handle405(): void
    {
        http_response_code(405);
        echo $this->renderTemplate('errors/405');
    }

    private function handle500(Exception $e): void
    {
        http_response_code(500);
        if (APP_ENV === 'development') {
            echo $this->renderTemplate('errors/500', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        } else {
            echo $this->renderTemplate('errors/500');
        }
    }

    private function renderTemplate(string $template, array $data = []): string
    {
        extract($data);
        ob_start();
        include BASE_PATH . "/templates/{$template}.php";
        return ob_get_clean();
    }
}
