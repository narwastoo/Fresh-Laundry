<?php
/**
 * Fresh Laundry POS - Front Controller & Application Router
 */

class App
{
    protected object|string $controller = 'DashboardController';
    protected string        $method     = 'index';
    protected array         $params     = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1. Tentukan Controller
        $controllerName = 'DashboardController';
        if (!empty($url[0])) {
            $candidate = ucfirst(strtolower($url[0])) . 'Controller';
            if (file_exists(__DIR__ . '/../controllers/' . $candidate . '.php')) {
                $controllerName = $candidate;
                unset($url[0]);
            }
        }

        require_once __DIR__ . '/../controllers/' . $controllerName . '.php';

        // Jika rute yang dipanggil bukan RekapController,
        // otomatis batalkan otentikasi konfirmasi rekapitulasi kasir
        if ($controllerName !== 'RekapController' && session_status() === PHP_SESSION_ACTIVE) {
            unset($_SESSION['rekap_authenticated']);
        }

        $this->controller = new $controllerName();

        // 2. Tentukan Method
        if (!empty($url[1])) {
            $candidateMethod = strtolower($url[1]);
            if (method_exists($this->controller, $candidateMethod)) {
                $this->method = $candidateMethod;
                unset($url[1]);
            }
        }

        // 3. Ambil parameter URL yang tersisa
        $this->params = $url ? array_values($url) : [];

        // 4. Jalankan controller dan method
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Parsing URL dari request path atau query param ?url=
     */
    private function parseUrl(): array
    {
        // Cara 1: dari parameter GET 'url' (bila menggunakan .htaccess rewrite)
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }

        // Cara 2: parsing dari REQUEST_URI secara mandiri jika tanpa .htaccess
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        
        // Buang base directory path dari BASE_URL atau SCRIPT_NAME
        $basePath = defined('BASE_URL') ? (parse_url(BASE_URL, PHP_URL_PATH) ?? '') : '';
        if ($basePath !== '' && $basePath !== '/' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        } else {
            $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
            if ($scriptDir !== '/' && $scriptDir !== '\\' && str_starts_with($path, $scriptDir)) {
                $path = substr($path, strlen($scriptDir));
            }
        }

        // Buang 'index.php' jika ada di URL
        $path = preg_replace('#^/index\.php#i', '', $path);
        $path = trim($path, '/');

        if ($path !== '') {
            return explode('/', filter_var($path, FILTER_SANITIZE_URL));
        }

        return [];
    }
}
