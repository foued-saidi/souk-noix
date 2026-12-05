<?php
class AdminProductController extends Controller
{
    private const BLANK = ['reference' => '', 'designation' => '', 'description' => '', 'category_id' => '', 'price' => '', 'stock' => 0,
        'format' => '', 'photo' => null, 'is_available' => 1, 'is_promo' => 0, 'promo_percent' => 10];

    private function data(?string $oldPhoto): array
    {
        return [
            'reference'     => strtoupper(trim($_POST['reference'] ?? '')),
            'designation'   => trim($_POST['designation'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
            'category_id'   => (int)($_POST['category_id'] ?? 0),
            'price'         => str_replace(',', '.', trim($_POST['price'] ?? '')),
            'stock'         => (int)($_POST['stock'] ?? 0),
            'format'        => trim($_POST['format'] ?? ''),
            'photo'         => $oldPhoto,
            'is_available'  => isset($_POST['is_available']) ? 1 : 0,
            'is_promo'      => isset($_POST['is_promo']) ? 1 : 0,
            'promo_percent' => max(0, min(90, (int)($_POST['promo_percent'] ?? 0))),
        ];
    }

    private function validate(array $d, int $id = 0): array
    {
        $e = [];
        if (!preg_match('/^[A-Z0-9-]{2,20}$/', $d['reference'])) $e['reference'] = 'Lettres, chiffres et tirets (2 à 20).';
        elseif (Product::referenceExists($d['reference'], $id)) $e['reference'] = 'Cette référence existe déjà.';
        if (mb_strlen($d['designation']) < 2)                   $e['designation'] = 'La désignation est obligatoire.';
        if (!Category::find($d['category_id']))                 $e['category_id'] = 'Choisissez une catégorie.';
        if (!is_numeric($d['price']) || $d['price'] <= 0)       $e['price'] = 'Prix invalide.';
        if ($d['stock'] < 0)                                    $e['stock'] = 'Le stock ne peut pas être négatif.';
        if ($d['is_promo'] && $d['promo_percent'] < 1)          $e['promo_percent'] = 'Indiquez un pourcentage de remise.';
        return $e;
    }

    /** Valide et enregistre la photo envoyée. Retourne le nom du fichier (ou l'ancien). */
    private function upload(?string $old): ?string
    {
        $f = $_FILES['photo'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return $old;
        if ($f['error'] !== UPLOAD_ERR_OK)  throw new RuntimeException('Échec du téléversement de la photo.');
        if ($f['size'] > 2 * 1024 * 1024)   throw new RuntimeException('Photo trop lourde (2 Mo maximum).');
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])] ?? null;
        if (!$ext) throw new RuntimeException('Format de photo accepté : JPG, PNG ou WebP.');
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], ROOT . '/public/uploads/' . $name);
        if ($old) @unlink(ROOT . '/public/uploads/' . $old);
        return $name;
    }

    private function form(string $title, array $p, array $errors, string $action): void
    {
        $this->view('admin/products/form', ['title' => $title, 'p' => $p, 'errors' => $errors, 'action' => $action, 'categories' => Category::all()], 'layouts/admin');
    }

    public function index(): void
    {
        $this->requireAdmin();
        $f = ['q' => trim($_GET['q'] ?? ''), 'category' => (int)($_GET['category'] ?? 0)];
        $this->view('admin/products/index', [
            'title' => 'Produits', 'products' => Product::search($f, false), 'categories' => Category::all(), 'f' => $f,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->form('Nouveau produit', self::BLANK, [], url('admin/products'));
    }

    public function store(): void
    {
        $this->requireAdmin();
        $d = $this->data(null);
        $errors = $this->validate($d);
        if (!$errors) {
            try { $d['photo'] = $this->upload(null); } catch (RuntimeException $e) { $errors['photo'] = $e->getMessage(); }
        }
        if ($errors) { $this->form('Nouveau produit', $d, $errors, url('admin/products')); return; }
        Product::create($d);
        flash('success', 'Produit ajouté.');
        redirect('/admin/products');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $p = Product::find((int)$id) ?? redirect('/admin/products');
        $this->form('Modifier le produit', $p, [], url("admin/products/$id"));
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $current = Product::find((int)$id) ?? redirect('/admin/products');
        $d = $this->data($current['photo']);
        $errors = $this->validate($d, (int)$id);
        if (!$errors) {
            try { $d['photo'] = $this->upload($current['photo']); } catch (RuntimeException $e) { $errors['photo'] = $e->getMessage(); }
        }
        if ($errors) { $this->form('Modifier le produit', $d, $errors, url("admin/products/$id")); return; }
        Product::update((int)$id, $d);
        flash('success', 'Produit modifié.');
        redirect('/admin/products');
    }

    public function destroy(string $id): void
    {
        $this->requireAdmin();
        if ($p = Product::find((int)$id)) {
            Product::delete((int)$id);
            if ($p['photo']) @unlink(ROOT . '/public/uploads/' . $p['photo']);
            flash('success', 'Produit supprimé.');
        }
        redirect('/admin/products');
    }
}
