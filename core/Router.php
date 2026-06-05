<?php

namespace Core;

/**
 * Laramu Framework - Router
 * 
 * Menangani pendaftaran rute (GET/POST) dan dispatching request.
 * Mendukung:
 * - Parameter dinamis via {namaParam}
 * - Middleware (auth, admin, dsb.)
 * - Callback dan Controller action
 */
class Router
{
    private $routes = [];

    /**
     * Daftarkan rute GET
     */
    public function get($uri, $action, $middleware = [])
    {
        $this->addRoute('GET', $uri, $action, $middleware);
    }

    /**
     * Daftarkan rute POST
     */
    public function post($uri, $action, $middleware = [])
    {
        $this->addRoute('POST', $uri, $action, $middleware);
    }

    /**
     * Simpan rute ke dalam registry
     */
    private function addRoute($method, $uri, $action, $middleware)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middleware' => (array) $middleware
        ];
    }

    /**
     * Cocokkan URI request dengan rute yang terdaftar, lalu jalankan aksinya.
     */
    public function dispatch($uri, $method)
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method) {
                // Konversi {param} menjadi regex named group
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $route['uri']);
                $pattern = "#^" . $pattern . "$#";

                if (preg_match($pattern, $uri, $matches)) {
                    // Ambil named parameters saja
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                    // Jalankan Middleware
                    foreach ($route['middleware'] as $mw) {
                        $mwClass = "\\App\\Middleware\\" . ucfirst($mw) . "Middleware";
                        if (class_exists($mwClass)) {
                            $middlewareInstance = new $mwClass();
                            $middlewareInstance->handle();
                        }
                    }

                    // Jika action berupa callable (closure)
                    if (is_callable($route['action'])) {
                        return call_user_func_array($route['action'], $params);
                    }

                    // Jika action berupa array [Controller::class, 'method']
                    if (is_array($route['action'])) {
                        $controllerName = $route['action'][0];
                        $methodName = $route['action'][1];

                        if (class_exists($controllerName)) {
                            $controller = new $controllerName();
                            if (method_exists($controller, $methodName)) {
                                return call_user_func_array([$controller, $methodName], $params);
                            }
                        }
                    }
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }
}
