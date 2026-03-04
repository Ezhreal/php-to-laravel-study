<?php 

namespace core\library;

class Router 
{

    protected array $routes=[];
    protected ?string $controller = null;
    protected string $action;

    public function add(
        string $method,
        string $uri,
        array $route
    ) {
        $this->routes[$method][$uri] = $route;
    }

    public function execute(){

        foreach ($this->routes as $request => $routes) {
            if($request === $_SERVER['REQUEST_METHOD']){
                return $this->handleUri($routes);
            }
        }
    }

    private function handleUri(array $routes) {
        $this->controller = null;

        foreach ($routes as $uri => $route) {
            if ($uri === $_SERVER['REQUEST_URI']) {
                [$this->controller, $this->action] = $route;
                break;
            }

            $pattern = str_replace('/', '\/', $uri);
            if ($uri !== '/' && preg_match("/^$pattern$/", $_SERVER['REQUEST_URI'], $matches)) {
                [$this->controller, $this->action] = $route;
                unset($matches[0]);
                break;
            }
        }

        if ($this->controller !== null) {
            return $this->handleController();
        }

        return $this->handleNotFound();
    }

    private function handleController()
    {
        dump('Found');
    }

    private function handleNotFound()
    {
        dump('Not Found');
    }
}