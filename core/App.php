<?php

class App
{
    protected $routes;

    public function __construct()
    {
        $this->routes = Router::$routes;
    }

    public function run()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $pattern => $route) {
            $handler = $route['handler'];

            $match = false;
            if (strpos($pattern, '#') === 0) {
                // regex route
                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches);
                    $match = true;
                }
            } elseif ($pattern === $uri) {
                // static route
                $matches = [];
                $match = true;
            }

            if ($match) {
                // 🔒 เช็คสิทธิ์ก่อนเรียก Controller
                if (
                    str_starts_with($uri, '/dashboard') ||
                    str_starts_with($uri, '/manage-users') ||
                    str_starts_with($uri, '/manage-books') ||
                    str_starts_with($uri, '/logs')
                ) {
                    require_once __DIR__ . '/../helpers/auths.php';
                    checkPermission($uri);
                }

                [$controllerName, $method] = $handler;
                $controller = $this->resolveController($controllerName);
                return call_user_func_array([$controller, $method], $matches);
            }
        }

        // ไม่เจอ Route
        require './assets/includes/404.php';
        exit;
    }


    private function resolveController($controllerName)
    {
        // สร้าง dependencies
        $database = new Database();
        $db = $database->conn;

        $logModel = new LogModel($db);
        $logService = new LogService($logModel);

        $authModel = new AuthModel($db);
        $authService = new AuthService($authModel, $logService);

        $userModel = new UserModel($db);
        $userService = new UserService($userModel, $logService);

        $breadcrumbService = new BreadcrumbService($authService);

        $bookModel = new BookModel($db);
        $bookService = new BookService($bookModel, $logService);

        $dashboardModel = new DashboardModel($db); // ถ้าใช้ DI แบบ Model รับ $db
        $dashboardService = new DashboardService($dashboardModel);


        // ตรวจสอบว่า controller ไหนต้องการ dependencies
        if ($controllerName === 'HomeController') {
            return new HomeController($authService, $userService, $bookService, $breadcrumbService);
        }

        if ($controllerName === 'AdminController') {
            return new AdminController(
                $authService,
                $userService,
                $bookService,
                $breadcrumbService,
                $dashboardService // เพิ่ม dependency
            );
        }


        if ($controllerName === 'BookController') {
            return new BookController($bookService);
        }

        // ถ้า controller อื่น ๆ ไม่ได้ต้องการ dependencies แบบนี้
        return new $controllerName();
    }
}
