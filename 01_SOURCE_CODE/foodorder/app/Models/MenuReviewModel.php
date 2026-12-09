<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuReviewModel extends Model
{
    protected $table = 'menu_reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'menu_id', 'user_id', 'rating', 'comment', 'created_at'];
}
