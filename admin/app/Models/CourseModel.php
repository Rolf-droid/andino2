<?php
namespace App\Models;

use App\Core\Model;

class CourseModel extends Model {
    protected $table = 'courses';
    
    public function getActiveCourses() {
        return $this->findAll(['is_active' => 1], 'order_index ASC');
    }
    
    public function getByCategory($category) {
        return $this->findAll(['category' => $category, 'is_active' => 1], 'order_index ASC');
    }
    
    public function getAllCourses() {
        return $this->findAll([], 'order_index ASC');
    }
}
