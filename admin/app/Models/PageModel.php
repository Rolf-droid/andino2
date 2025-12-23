<?php
namespace App\Models;

use App\Core\Model;

class PageModel extends Model {
    protected $table = 'pages';
    
    public function getByPageAndSection($pageName, $sectionName = null) {
        $sql = "SELECT * FROM {$this->table} WHERE page_name = ?";
        $params = [$pageName];
        
        if ($sectionName) {
            $sql .= " AND section_name = ?";
            $params[] = $sectionName;
        }
        
        $sql .= " ORDER BY order_index ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function saveOrUpdate($pageName, $sectionName, $data) {
        // Verificar si existe
        $sql = "SELECT id FROM {$this->table} 
                WHERE page_name = ? AND section_name = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pageName, $sectionName]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Actualizar
            $data['updated_at'] = date('Y-m-d H:i:s');
            return $this->update($existing['id'], $data);
        } else {
            // Crear
            $data['page_name'] = $pageName;
            $data['section_name'] = $sectionName;
            return $this->create($data);
        }
    }
}
