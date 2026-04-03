<?php
namespace Ncc\Wp\Categories;

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryLoader $catLoader,
    )
    {
    }
    public function show($slug)
    {
        $data = $this->catLoader->loader($slug);
        return view('wp-view::category', ['data'=>$data]);
    }
}