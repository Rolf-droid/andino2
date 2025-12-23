<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\PageModel;
use App\Models\CarouselModel;
use App\Middleware\AuthMiddleware;
use App\Helpers\UploadHelper;

class HomeController extends Controller {
    private $pageModel;
    private $carouselModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->pageModel = new PageModel();
        $this->carouselModel = new CarouselModel();
    }
    
    public function index() {
        // Manejar subida de imagen
        if ($this->isPost() && isset($_FILES['image']) && $this->input('upload')) {
            $page = $this->input('page', 'home');
            $section = $this->input('section', '');
            $result = UploadHelper::upload($_FILES['image'], $page, $section);
            $this->json($result);
        }
        
        // Obtener carousel slides
        if ($this->isGet() && $this->input('get') === 'carousel') {
            $slides = $this->carouselModel->getAllSlides();
            $this->json(['success' => true, 'data' => $slides]);
        }
        
        // Guardar carousel
        if ($this->isPost() && $this->input('save') === 'carousel') {
            $data = [
                'title' => $this->input('title'),
                'subtitle' => $this->input('subtitle'),
                'description' => $this->input('description'),
                'image_url' => $this->input('image_url'),
                'button1_text' => $this->input('button1_text'),
                'button1_link' => $this->input('button1_link'),
                'button2_text' => $this->input('button2_text'),
                'button2_link' => $this->input('button2_link'),
                'order_index' => (int)$this->input('order_index', 0),
                'is_active' => (int)$this->input('is_active', 1)
            ];
            
            $id = $this->input('id');
            
            if ($id) {
                $this->carouselModel->update($id, $data);
            } else {
                $this->carouselModel->create($data);
            }
            
            $this->json(['success' => true, 'message' => 'Slide guardado correctamente']);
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
        
        // Obtener contenido existente
        $carouselSlides = $this->carouselModel->getAllSlides();
        $aboutSection = $this->pageModel->getByPageAndSection('home', 'about');
        $servicesSection = $this->pageModel->getByPageAndSection('home', 'services');
        
        $this->view('pages/home', [
            'title' => 'Gestión - Página Inicio',
            'currentPage' => 'home',
            'carouselSlides' => $carouselSlides,
            'aboutSection' => $aboutSection[0] ?? null,
            'servicesSection' => $servicesSection
        ]);
    }
}
