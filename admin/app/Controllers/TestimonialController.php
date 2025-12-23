<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\TestimonialModel;
use App\Middleware\AuthMiddleware;
use App\Helpers\UploadHelper;

class TestimonialController extends Controller {
    private $testimonialModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->testimonialModel = new TestimonialModel();
    }
    
    public function index() {
        // Manejar subida de imagen
        if ($this->isPost() && isset($_FILES['image']) && $this->input('upload')) {
            $page = $this->input('page', 'testimonials');
            $section = $this->input('section', '');
            $result = UploadHelper::upload($_FILES['image'], $page, $section);
            $this->json($result);
        }
        
        // Obtener testimonios
        if ($this->isGet() && $this->input('get') === 'testimonials') {
            $testimonials = $this->testimonialModel->getAllTestimonials();
            $this->json(['success' => true, 'data' => $testimonials]);
        }
        
        // Guardar testimonio
        if ($this->isPost() && $this->input('save') === 'testimonial') {
            $data = [
                'client_name' => $this->input('client_name'),
                'profession' => $this->input('profession'),
                'testimonial' => $this->input('testimonial'),
                'image_url' => $this->input('image_url'),
                'rating' => (int)$this->input('rating', 5),
                'order_index' => (int)$this->input('order_index', 0),
                'is_active' => (int)$this->input('is_active', 1)
            ];
            
            $id = $this->input('id');
            
            if ($id) {
                $this->testimonialModel->update($id, $data);
            } else {
                $this->testimonialModel->create($data);
            }
            
            $this->json(['success' => true, 'message' => 'Testimonio guardado correctamente']);
        }
        
        // Eliminar testimonio
        if ($this->isPost() && $this->input('delete') === 'testimonial') {
            $id = $this->input('id');
            $this->testimonialModel->delete($id);
            $this->json(['success' => true, 'message' => 'Testimonio eliminado']);
        }
        
        $testimonials = $this->testimonialModel->getAllTestimonials();
        
        $this->view('pages/testimonials', [
            'title' => 'Gestión - Testimonios',
            'currentPage' => 'testimonials',
            'testimonials' => $testimonials
        ]);
    }
}
