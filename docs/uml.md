# Modélisation UML — Souk Noix

Les diagrammes sont en Mermaid : ils s'affichent directement sur GitHub, dans VS Code (extension « Markdown Preview Mermaid ») ou sur https://mermaid.live pour exporter en PNG/SVG et les coller dans votre PowerPoint.

## 1. Cas d'utilisation

```mermaid
flowchart LR
  V([Visiteur]):::actor
  C([Client]):::actor
  A([Administrateur]):::actor

  subgraph FO[Front office]
    U1(Consulter le catalogue)
    U2(Voir le détail d'un produit)
    U3(Rechercher / filtrer / voir les promotions)
    U4(S'inscrire)
    U5(Se connecter)
    U6(Gérer le panier)
    U7(Passer une commande)
    U8(Suivre mes commandes)
  end
  subgraph BO[Back office]
    B1(S'authentifier)
    B2(Gérer les produits)
    B3(Gérer les catégories)
    B4(Suivre les commandes)
    B5(Valider une commande)
    B6(Envoyer un e-mail au client)
  end

  V --> U1 & U2 & U3 & U4 & U5 & U6
  C --> U1 & U2 & U3 & U6 & U7 & U8
  A --> B1 & B2 & B3 & B4 & B5
  B5 -. include .-> B6
  U7 -. include .-> U5
  classDef actor fill:#eef0e9,stroke:#3e5c3a
```

## 2. Diagramme de classes (conception MVC)

```mermaid
classDiagram
  class User { +int id +string name +string email +string passwordHash +string phone +string address +string role }
  class Category { +int id +string code +string name +string description }
  class Product { +int id +string reference +string designation +string description +decimal price +int stock +string format +string photo +bool isAvailable +bool isPromo +int promoPercent +finalPrice() decimal }
  class Order { +int id +decimal total +string status +date deliveryDate +string address +string phone +datetime createdAt }
  class OrderItem { +int id +string designation +decimal unitPrice +int quantity }
  class Cart { +add(id, qty) +set(id, qty) +remove(id) +summary() array }

  Category "1" --> "0..*" Product : contient
  User "1" --> "0..*" Order : passe
  Order "1" *-- "1..*" OrderItem : se compose de
  Product "1" <-- "0..*" OrderItem : référence
  Cart ..> Product : lit les prix

  class Controller
  class ShopController
  class CartController
  class ApiController
  class OrderController
  class AuthController
  class AdminProductController
  class AdminCategoryController
  class AdminOrderController
  Controller <|-- ShopController
  Controller <|-- CartController
  Controller <|-- ApiController
  Controller <|-- OrderController
  Controller <|-- AuthController
  Controller <|-- AdminProductController
  Controller <|-- AdminCategoryController
  Controller <|-- AdminOrderController
```

## 3. Modèle de données (MCD / ER)

```mermaid
erDiagram
  USERS ||--o{ ORDERS : passe
  CATEGORIES ||--o{ PRODUCTS : contient
  ORDERS ||--|{ ORDER_ITEMS : contient
  PRODUCTS ||--o{ ORDER_ITEMS : "est commandé dans"

  USERS { int id PK string name string email UK string password_hash string phone string address enum role }
  CATEGORIES { int id PK string code UK string name text description }
  PRODUCTS { int id PK string reference UK string designation text description int category_id FK decimal price int stock string format string photo bool is_available bool is_promo int promo_percent }
  ORDERS { int id PK int user_id FK decimal total enum status date delivery_date string address string phone }
  ORDER_ITEMS { int id PK int order_id FK int product_id FK string designation decimal unit_price int quantity }
```

## 4. Séquence — passer et valider une commande

```mermaid
sequenceDiagram
  actor C as Client
  participant JS as app.js (fetch)
  participant API as ApiController
  participant OC as OrderController
  participant DB as MySQL
  actor A as Administrateur
  participant AO as AdminOrderController
  participant M as Mailer

  C->>JS: Clique « Ajouter au panier »
  JS->>API: POST /api/cart/items {id, qty}
  API->>DB: Vérifie produit et stock
  API-->>JS: 201 panier JSON
  C->>OC: POST /checkout (adresse, téléphone)
  OC->>DB: Transaction : commande + lignes + stock − qté
  OC-->>C: Commande n° enregistrée
  A->>AO: POST /admin/orders/{id}/validate (date)
  AO->>DB: statut = validée, date de livraison
  AO->>M: E-mail au client (date de livraison)
  M-->>C: « Votre commande est validée »
```

## 5. États d'une commande

```mermaid
stateDiagram-v2
  [*] --> en_attente
  en_attente --> validee : l'admin valide (e-mail envoyé)
  en_attente --> annulee : annulation (stock remis)
  validee --> livree : livraison effectuée
  validee --> annulee : annulation (stock remis)
  livree --> [*]
  annulee --> [*]
```
