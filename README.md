# Souk Noix — boutique de fruits secs et boissons

Projet Techniques et Langages Internet 2 (GI2, ENIS). HTML, CSS, JavaScript, Bootstrap 5, PHP 8.1+ (PDO), MySQL, fetch + API REST JSON, architecture MVC.

## Installation

1. Créer la base : importer `database/schema.sql` puis `database/seed.sql` (phpMyAdmin ou `mysql -u root < database/schema.sql`).
2. Adapter `app/config/config.php` (utilisateur et mot de passe MySQL).
3. Lancer le site :
   - **PHP intégré** : `php -S localhost:8000 -t public` puis ouvrir http://localhost:8000
   - **XAMPP/WAMP** : copier le dossier dans `htdocs`, ouvrir http://localhost/souk-noix/
4. Le dossier `public/uploads` et `storage` doivent être accessibles en écriture.

| Espace | Adresse | Compte |
|---|---|---|
| Boutique | `/` | client@souknoix.tn / client123 |
| Administration | `/admin` | admin@souknoix.tn / admin123 |

Les e-mails sont envoyés avec `mail()` et toujours copiés dans `storage/mail.log`, pour la démo sans serveur SMTP. Pour un vrai envoi, configurez `sendmail_path` / SMTP dans `php.ini`.

## Structure (MVC)

```
public/            point d'entrée (index.php), assets/css, assets/js, uploads/
app/config/        config.php, routes.php
app/core/          Router, Controller, Model, Database, Auth, Cart, Mailer, helpers
app/models/        Product, Category, User, Order      (accès base de données, PDO)
app/controllers/   front office, API REST, back office
app/views/         pages PHP : layouts/, partials/, shop/, cart/, orders/, admin/
database/          schema.sql, seed.sql
docs/uml.md        cas d'utilisation, classes, ER, séquence, états
```

## API REST (JSON)

| Méthode | URL | Rôle |
|---|---|---|
| GET | `/api/products?q=&category=&promo=1&sort=` | liste filtrée |
| GET | `/api/products/{id}` | détail |
| GET | `/api/cart` | contenu du panier et total |
| POST | `/api/cart/items` `{id, qty}` | ajouter |
| PUT | `/api/cart/items/{id}` `{qty}` | changer la quantité |
| DELETE | `/api/cart/items/{id}` | retirer |

## Sécurité intégrée

Requêtes préparées PDO, mots de passe hachés (`password_hash`), jeton CSRF sur tous les POST/PUT/DELETE, échappement systématique des sorties (`e()`), validation du type MIME des photos, prix et stock toujours relus en base, commande en transaction avec contrôle du stock.

## Correspondance avec la fiche d'évaluation

| Critère | Où |
|---|---|
| Login admin | `AdminAuthController`, `/admin/login` |
| Gestion produits / catégories | `AdminProductController`, `AdminCategoryController` |
| Suivi des commandes + e-mail | `AdminOrderController::validate`, `Mailer` |
| Inscription / connexion client | `AuthController` |
| Catalogue + détail | `ShopController`, `shop/` |
| Recherche (catégorie, promo, texte, tri) | `Product::search`, `/api/products` |
| Panier et commande | `Cart`, `ApiController`, `OrderController` |
| UML + BD | `docs/uml.md`, `database/schema.sql` |
