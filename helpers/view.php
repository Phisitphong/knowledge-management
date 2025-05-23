<?php
function loadView($layout = '', $view = '', $data = [])
{
    extract($data);

    $viewFile = __DIR__ . '/../views/' . $view . '.php';

    if (!file_exists($viewFile)) {
        http_response_code(500);
        echo "ไม่พบ view: $view";
        return;
    }

    if ($layout) {
        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            http_response_code(500);
            echo "ไม่พบ layout: $layout";
            return;
        }

        include $layoutFile;
    } else {
        // แสดง view ตรง ๆ ถ้าไม่มี layout
        include $viewFile;
    }
}
