<?php
namespace App\Models;

use App\Core\Model;

class TestimonialModel extends Model {
    protected $table = 'testimonials';
    
    public function getActiveTestimonials() {
        return $this->findAll(['is_active' => 1], 'order_index ASC');
    }
    
    public function getAllTestimonials() {
        return $this->findAll([], 'order_index ASC');
    }
}
