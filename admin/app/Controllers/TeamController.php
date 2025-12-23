<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\TeamModel;
use App\Middleware\AuthMiddleware;
use App\Helpers\UploadHelper;

class TeamController extends Controller {
    private $teamModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->teamModel = new TeamModel();
    }
    
    public function index() {
        // Manejar subida de imagen
        if ($this->isPost() && isset($_FILES['image']) && $this->input('upload')) {
            $page = $this->input('page', 'team');
            $section = $this->input('section', '');
            $result = UploadHelper::upload($_FILES['image'], $page, $section);
            $this->json($result);
        }
        
        // Obtener miembros
        if ($this->isGet() && $this->input('get') === 'members') {
            $members = $this->teamModel->getAllMembers();
            $this->json(['success' => true, 'data' => $members]);
        }
        
        // Guardar miembro
        if ($this->isPost() && $this->input('save') === 'member') {
            $data = [
                'name' => $this->input('name'),
                'designation' => $this->input('designation'),
                'image_url' => $this->input('image_url'),
                'facebook' => $this->input('facebook'),
                'twitter' => $this->input('twitter'),
                'instagram' => $this->input('instagram'),
                'order_index' => (int)$this->input('order_index', 0),
                'is_active' => (int)$this->input('is_active', 1)
            ];
            
            $id = $this->input('id');
            
            if ($id) {
                $this->teamModel->update($id, $data);
            } else {
                $this->teamModel->create($data);
            }
            
            $this->json(['success' => true, 'message' => 'Miembro guardado correctamente']);
        }
        
        // Eliminar miembro
        if ($this->isPost() && $this->input('delete') === 'member') {
            $id = $this->input('id');
            $this->teamModel->delete($id);
            $this->json(['success' => true, 'message' => 'Miembro eliminado']);
        }
        
        $members = $this->teamModel->getAllMembers();
        
        $this->view('pages/team', [
            'title' => 'Gestión - Equipo',
            'currentPage' => 'team',
            'members' => $members
        ]);
    }
}
