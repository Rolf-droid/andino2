<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseModel;
use App\Models\CategoryModel;
use App\Middleware\AuthMiddleware;
use App\Helpers\UploadHelper;

class CourseController extends Controller {
    private $courseModel;
    private $categoryModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->courseModel = new CourseModel();
        $this->categoryModel = new CategoryModel();
    }
    
    public function index() {
        // Manejar subida de imagen
        if ($this->isPost() && isset($_FILES['image']) && $this->input('upload')) {
            $page = $this->input('page', 'courses');
            $section = $this->input('section', '');
            $result = UploadHelper::upload($_FILES['image'], $page, $section);
            $this->json($result);
        }
        
        // Obtener cursos
        if ($this->isGet() && $this->input('get') === 'courses') {
            $courses = $this->courseModel->getAllCourses();
            $this->json(['success' => true, 'data' => $courses]);
        }
        
        // Guardar curso
        if ($this->isPost() && $this->input('save') === 'course') {
            $data = [
                'title' => $this->input('title'),
                'description' => $this->input('description'),
                'price' => $this->input('price'),
                'image_url' => $this->input('image_url'),
                'instructor' => $this->input('instructor'),
                'duration' => $this->input('duration'),
                'students_count' => (int)$this->input('students_count', 0),
                'rating' => (float)$this->input('rating', 0),
                'category' => $this->input('category'),
                'order_index' => (int)$this->input('order_index', 0),
                'is_active' => (int)$this->input('is_active', 1)
            ];
            
            $id = $this->input('id');
            
            if ($id) {
                $this->courseModel->update($id, $data);
            } else {
                $this->courseModel->create($data);
            }
            
            $this->json(['success' => true, 'message' => 'Curso guardado correctamente']);
        }
        
        // Eliminar curso
        if ($this->isPost() && $this->input('delete') === 'course') {
            $id = $this->input('id');
            $this->courseModel->delete($id);
            $this->json(['success' => true, 'message' => 'Curso eliminado']);
        }
        
        $courses = $this->courseModel->getAllCourses();
        $categories = $this->categoryModel->getAllCategories();
        
        $this->view('pages/courses', [
            'title' => 'Gestión - Cursos',
            'currentPage' => 'courses',
            'courses' => $courses,
            'categories' => $categories
        ]);
    }
}
