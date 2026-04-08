<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Api extends ResourceController
{
    public function get_stats()
    {
        return $this->respond([
            'total' => 999,
            'active' => 777
        ]);
    }
}