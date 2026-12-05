<?php
class AdminCategoryController extends Controller
{
    private function validate(array $d, int $id = 0): array
    {
        $e = [];
        if (!preg_match('/^[A-Z0-9]{2,10}$/', $d['code'])) $e['code'] = '2 à 10 lettres majuscules ou chiffres.';
        elseif (Category::codeExists($d['code'], $id))     $e['code'] = 'Ce code existe déjà.';
        if (mb_strlen($d['name']) < 2)                     $e['name'] = 'Le nom est obligatoire.';
        return $e;
    }

    private function data(): array
    {
        return [
            'code' => strtoupper(trim($_POST['code'] ?? '')),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/index', ['title' => 'Catégories', 'categories' => Category::all()], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/form', ['title' => 'Nouvelle catégorie', 'c' => ['code' => '', 'name' => '', 'description' => ''], 'errors' => [], 'action' => url('admin/categories')], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $d = $this->data();
        if ($errors = $this->validate($d)) {
            $this->view('admin/categories/form', ['title' => 'Nouvelle catégorie', 'c' => $d, 'errors' => $errors, 'action' => url('admin/categories')], 'layouts/admin');
            return;
        }
        Category::create($d);
        flash('success', 'Catégorie ajoutée.');
        redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $c = Category::find((int)$id) ?? redirect('/admin/categories');
        $this->view('admin/categories/form', ['title' => 'Modifier la catégorie', 'c' => $c, 'errors' => [], 'action' => url("admin/categories/$id")], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $d = $this->data();
        if ($errors = $this->validate($d, (int)$id)) {
            $this->view('admin/categories/form', ['title' => 'Modifier la catégorie', 'c' => $d, 'errors' => $errors, 'action' => url("admin/categories/$id")], 'layouts/admin');
            return;
        }
        Category::update((int)$id, $d);
        flash('success', 'Catégorie modifiée.');
        redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        $this->requireAdmin();
        try {
            Category::delete((int)$id);
            flash('success', 'Catégorie supprimée.');
        } catch (PDOException $e) {
            flash('danger', 'Impossible : cette catégorie contient encore des produits.');
        }
        redirect('/admin/categories');
    }
}
