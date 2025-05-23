<?php class Controller
{
    public function view($layout = '', $view = '', $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile) && file_exists($viewFile)) {
            include $layoutFile;
        } else {
            http_response_code(500);
            echo "ไม่พบ layout หรือ view: $layout/$view";
        }
    }

    public function viewAdmin($view = '', $data = [])
    {
        $layout = 'admin';
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile) && file_exists($viewFile)) {
            include $layoutFile;
        } else {
            http_response_code(500);
            echo "ไม่พบ layout หรือ view: $layout/$view";
        }
    }

    public function renderPartial($viewPath, $data = [])
    {
        extract($data);
        require __DIR__ . '/../views/' . $viewPath . '.php';
    }
}
