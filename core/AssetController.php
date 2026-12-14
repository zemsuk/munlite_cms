<?php
namespace Zems;

use App\Controller;

class AssetController extends Controller
{
    public function index()
    {
        require __DIR__ . '/Assets.php';
    }
}
