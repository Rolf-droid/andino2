<?php
namespace App\Models;

use App\Core\Model;

class CarouselModel extends Model {
    protected $table = 'carousel_slides';
    
    public function getActiveSlides() {
        return $this->findAll(['is_active' => 1], 'order_index ASC');
    }
    
    public function getAllSlides() {
        return $this->findAll([], 'order_index ASC');
    }
}
