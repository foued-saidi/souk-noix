<?php
class ShopController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q'        => trim($_GET['q'] ?? ''),
            'category' => (int)($_GET['category'] ?? 0),
            'promo'    => !empty($_GET['promo']),
            'sort'     => $_GET['sort'] ?? '',
        ];
        $this->view('shop/index', [
            'title'      => 'Boutique',
            'filters'    => $filters,
            'categories' => Category::all(),
            'products'   => Product::search($filters),
        ]);
    }

    public function show(string $id): void
    {
        $p = Product::find((int)$id);
        if (!$p || !$p['is_available']) { http_response_code(404); $this->notFound(); return; }
        $this->view('shop/show', [
            'title'   => $p['designation'],
            'p'       => $p,
            'related' => Product::related((int)$p['category_id'], (int)$p['id']),
        ]);
    }
}
