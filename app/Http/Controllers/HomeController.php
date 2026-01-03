<?php
// php artisan make:controller HomeController

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index($name = null): string {
        return '안녕 from HomeController 이름? '.$name;
    }
}
