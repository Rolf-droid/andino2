<?php
namespace App\Models;

use App\Core\Model;

class TeamModel extends Model {
    protected $table = 'team_members';
    
    public function getActiveMembers() {
        return $this->findAll(['is_active' => 1], 'order_index ASC');
    }
    
    public function getAllMembers() {
        return $this->findAll([], 'order_index ASC');
    }
}
