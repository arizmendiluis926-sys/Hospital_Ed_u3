<?php
class FrontController {
    private string $route = '/';

    /** @return array<string, array> */
    private function routes(): array {
        return [
            '/'                    => ['view', 'home', false],
            '/servicios'           => ['view', 'services', false],
            '/contacto'            => ['view', 'contact', false],

            '/login'               => ['ControllerUser', 'login', false],
            '/registro'            => ['ControllerUser', 'register', false],
            '/logout'              => ['ControllerUser', 'logout', false],

            '/especialidades'      => ['ControllerSpecialty', 'main', false],
            '/especialidades/new'  => ['ControllerSpecialty', 'form', true],
            '/especialidades/edit' => ['ControllerSpecialty', 'form', true],
            '/especialidades/save' => ['ControllerSpecialty', 'saveAction', true],
            '/especialidades/delete' => ['ControllerSpecialty', 'delete', true],

            '/doctores'            => ['ControllerDoctor', 'main', true],
            '/doctores/new'        => ['ControllerDoctor', 'form', true],
            '/doctores/edit'       => ['ControllerDoctor', 'form', true],
            '/doctores/save'       => ['ControllerDoctor', 'saveAction', true],
            '/doctores/delete'     => ['ControllerDoctor', 'delete', true],

            '/usuarios'            => ['ControllerUser', 'main', true],
            '/usuarios/new'        => ['ControllerUser', 'form', true],
            '/usuarios/edit'       => ['ControllerUser', 'form', true],
            '/usuarios/save'       => ['ControllerUser', 'saveAction', true],
            '/usuarios/delete'     => ['ControllerUser', 'delete', true],
        ];
    }

    public function getCurrentRoute(): string {
        return $this->route;
    }

    private function resolveRoute(): string {
        $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
        foreach ([SCRIPT_DIR, BASE_URL] as $prefix) {
            if ($prefix !== '' && str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
                break;
            }
        }
        if ($path === '/index.php') $path = '/';
        $path = '/' . trim($path, '/');
        return $path;
    }

    public function dispatch(): void {
        $this->route = $this->resolveRoute();
        $routes = $this->routes();

        if (!isset($routes[$this->route])) {
            http_response_code(404);
            require ROOT_PATH . '/view/notFound.php';
            return;
        }

        [$target, $action, $needsAuth] = $routes[$this->route];

        if ($needsAuth) {
            Auth::requireLogin();
        }

        if ($target === 'view') {
            require ROOT_PATH . '/view/' . $action . '.php';
            return;
        }

        try {
            $target::getInstance()->$action();
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error("Error en la ruta", [
                "ruta" => $this->route, "error" => $ex->getMessage()
            ]);
            http_response_code(500);
            echo '<div class="container py-5"><div class="alert alert-danger">Ocurrió un error inesperado. Intenta de nuevo.</div></div>';
        }
    }
}
