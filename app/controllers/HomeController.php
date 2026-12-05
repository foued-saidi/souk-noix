<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title'      => 'Fruits secs et boissons',
            'categories' => Category::all(),
            'promos'     => array_slice(Product::search(['promo' => 1]), 0, 4),
            'latest'     => array_slice(Product::search(['sort' => '']), 0, 8),
        ]);
    }
}
