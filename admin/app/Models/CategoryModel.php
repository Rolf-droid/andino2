<?php
namespace App\Models;

use App\Core\Model;

class CategoryModel extends Model {
    protected $table = 'categories';
    
    public function getActiveCategories() {
        return $this->findAll(['is_active' => 1], 'order_index ASC');
    }
    
    public function getAllCategories() {
        return $this->findAll([], 'order_index ASC');
    }
}
