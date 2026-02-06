<?php
namespace Hexa\Core;

class Controller
{

    public $session;

    public function __construct()
    {
        $this->session = new \Hexa\Core\Session();
    }

    // Fungsi Render View (yang sudah kita buat sebelumnya)
    public function render($view, $data = [])
    {
        $viewContent = $this->renderOnlyView($view, $data);
        $layoutContent = $this->layoutContent();
        return str_replace('{{content}}', $viewContent, $layoutContent);
    }

    // --- FITUR BARU: REDIRECT ---
    public function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    // Redirect sambil bawa pesan (Flash Message)
    public function redirectWith($url, $key, $message)
    {
        $this->session->setFlash($key, $message);
        return $this->redirect($url);
    }

    protected function layoutContent()
    {
        ob_start();
        include_once __DIR__ . "/../resources/views/layouts/main.php";
        return ob_get_clean();
    }

    protected function renderOnlyView($view, $data)
    {
        foreach ($data as $key => $value) {
            $$key = $value; // Bikin variabel dinamis dari array
        }
        ob_start();
        include_once __DIR__ . "/../resources/views/$view.php";
        return ob_get_clean();
    }

    public function validate($request, $rules)
    {
        $validator = new \Hexa\Core\Validator();
        if (!$validator->validate($request->getBody(), $rules)) {
            // Jika gagal, kita bisa lempar error (nanti bisa di-improve ke session/redirect)
            header('Content-Type: application/json');
            echo json_encode(['errors' => $validator->getErrors()]);
            exit;
        }
        return $request->getBody();
    }
}