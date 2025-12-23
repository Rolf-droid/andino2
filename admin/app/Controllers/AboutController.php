<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\PageModel;
use App\Middleware\AuthMiddleware;
use App\Helpers\UploadHelper;

class AboutController extends Controller {
    private $pageModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->pageModel = new PageModel();
    }
    
    public function index() {
        // Manejar subida de imagen
        if ($this->isPost() && isset($_FILES['image']) && $this->input('upload')) {
            $page = $this->input('page', 'about');
            $section = $this->input('section', '');
            $result = UploadHelper::upload($_FILES['image'], $page, $section);
            $this->json($result);
        }
        
        // Guardar sección
        if ($this->isPost() && $this->input('save') === 'section') {
            $pageName = $this->input('page_name');
            $sectionName = $this->input('section_name');
            
            $data = [
                'content' => $this->input('content'),
                'content_type' => $this->input('content_type', 'text'),
                'image_url' => $this->input('image_url'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->pageModel->saveOrUpdate($pageName, $sectionName, $data);
            $this->json(['success' => true, 'message' => 'Contenido guardado correctamente']);
        }
        
        // Obtener contenido
        $sections = $this->pageModel->getByPageAndSection('about');
        
        $this->view('pages/about', [
            'title' => 'Gestión - Acerca de',
            'currentPage' => 'about',
            'sections' => $sections
        ]);
    }
}
