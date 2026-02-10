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
        return view($view, $data);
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

    protected function compileGlass($content)
    {
        // 1. Compile {{ $var }} -> pake htmlspecialchars biar aman dari XSS (Pro Step!)
        $content = preg_replace('/\{\{\s*(.+?)\s*\}\}/', '<?php echo htmlspecialchars($1, ENT_QUOTES); ?>', $content);

        // 2. Compile @if, @elseif, @else, @endif
        $content = preg_replace('/@if\s*\((.*?)\)/', '<?php if($1): ?>', $content);
        $content = preg_replace('/@elseif\s*\((.*?)\)/', '<?php elseif($1): ?>', $content);
        $content = preg_replace('/@else/', '<?php else: ?>', $content);
        $content = preg_replace('/@endif/', '<?php endif; ?>', $content);

        // 3. Compile @foreach, @endforeach
        $content = preg_replace('/@foreach\s*\((.*?)\)/', '<?php foreach($1): ?>', $content);
        $content = preg_replace('/@endforeach/', '<?php endforeach; ?>', $content);

        // 4. Compile @csrf
        $content = str_replace('@csrf', '<?php echo csrf_field(); ?>', $content);

        // 5. Compile @auth ... @endauth
        // Mengecek apakah ada session 'user'
        $content = preg_replace('/@auth/', '<?php if((new \Hexa\Core\Session())->get("user")): ?>', $content);
        $content = preg_replace('/@endauth/', '<?php endif; ?>', $content);

        // 6. Compile @guest ... @endguest
        // Mengecek apakah TIDAK ada session 'user'
        $content = preg_replace('/@guest/', '<?php if(!(new \Hexa\Core\Session())->get("user")): ?>', $content);
        $content = preg_replace('/@endguest/', '<?php endif; ?>', $content);

        // 7. Tambahan: @include('nama.view')
        // Biar bisa pecah-pecah file (misal: header, footer)
        $content = preg_replace('/@include\s*\(\'(.+?)\'\)/', '<?php echo $this->renderOnlyView("$1", get_defined_vars()["data"] ?? []); ?>', $content);

        // 8. Tambahan @error ... @enderror
        $content = preg_replace('/@error\s*\(\'(.+?)\'\)/', '<?php if($errors["$1"] ?? false): ?>', $content);
        $content = preg_replace('/@enderror/', '<?php endif; ?>', $content);

        return $content;
    }

    protected function renderOnlyView($view, $data)
    {
        $viewPath = __DIR__ . "/../resources/views/$view.glass.php";

        if (!file_exists($viewPath)) {
            die("View $view tidak ditemukan.");
        }

        // Buat folder cache kalau belum ada
        $cachePath = __DIR__ . "/../storage/framework/views/";
        if (!is_dir($cachePath))
            mkdir($cachePath, 0777, true);

        // Nama file cache berdasarkan nama view (MD5 agar unik)
        $cacheFile = $cachePath . md5($view) . ".php";

        // Cek apakah file asli berubah? Kalau iya, compile ulang.
        if (!file_exists($cacheFile) || filemtime($viewPath) > filemtime($cacheFile)) {
            $content = file_get_contents($viewPath);
            $content = $this->compileGlass($content);
            file_put_contents($cacheFile, $content);
        }

        // Sekarang tinggal include file cache-nya
        extract($data);
        ob_start();
        include $cacheFile;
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