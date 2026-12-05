<?php
class AdminDashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->view('admin/dashboard', [
            'title'    => 'Tableau de bord',
            'stats'    => Order::stats(),
            'products' => Product::count(),
            'low'      => Product::lowStock(),
            'recent'   => array_slice(Order::all(), 0, 5),
        ], 'layouts/admin');
    }
}
