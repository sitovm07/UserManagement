<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AdvancedMiddleware;
use Illuminate\Http\Request;

class AdminController extends Controller
{



public function __construct() {
    
    $this->middleware(AdminMiddleware::class); 
        
        
    
    }

public function index() {
    return view ('admin.index');
}
}
