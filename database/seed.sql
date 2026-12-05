-- Données de démonstration. Comptes :
--   admin  : admin@souknoix.tn  / admin123
--   client : client@souknoix.tn / client123
USE souk_noix;

INSERT INTO users (name, email, password_hash, phone, address, role) VALUES
('Administrateur', 'admin@souknoix.tn',  '$2b$12$fH7uUyuD5JSE70UZiPJIPuXPduJ5J.3e8ES3bsXEOBG3DCOP1OluW', '71000000', 'Sfax',  'admin'),
('Sana Ben Ali',   'client@souknoix.tn', '$2b$12$Uxn3H.vIx0XGrJSN95elYOB9AxOS2N6rWg60M0kAZe9ElXd7HM6zC', '22123456', 'Rue Habib Bourguiba, Sfax 3000', 'client');

INSERT INTO categories (code, name, description) VALUES
('FRS', 'Fruits secs',        'Dattes, figues, abricots et raisins séchés au soleil.'),
('NOI', 'Noix et graines',    'Amandes, pistaches, noix de cajou et noisettes, grillées ou nature.'),
('CHA', 'Boissons chaudes',   'Thés, infusions et cafés moulus.'),
('FRO', 'Boissons fraîches',  'Jus pressés, limonades et sirops du pays.');

INSERT INTO products (reference, designation, description, category_id, price, stock, format, is_available, is_promo, promo_percent) VALUES
('FRS-001', 'Dattes Deglet Nour',      'Dattes de Tozeur, charnues et mielleuses. Idéales avec un thé.', 1, 14.500, 40, '500 g', 1, 0, 0),
('FRS-002', 'Dattes Medjool',          'Grosses dattes très moelleuses, saveur de caramel.',              1, 28.000, 25, '500 g', 1, 1, 15),
('FRS-003', 'Figues sèches',           'Figues séchées au soleil, tendres et sucrées.',                   1,  9.800, 30, '400 g', 1, 0, 0),
('FRS-004', 'Abricots secs',           'Abricots sans sucre ajouté, légèrement acidulés.',                1, 12.900, 18, '300 g', 1, 0, 0),
('FRS-005', 'Raisins secs blonds',     'Raisins sultanines, parfaits pour les pâtisseries.',              1,  6.500, 50, '250 g', 1, 1, 10),
('NOI-001', 'Amandes décortiquées',    'Amandes entières, croquantes, nature.',                           2, 22.000, 35, '500 g', 1, 0, 0),
('NOI-002', 'Pistaches grillées',      'Pistaches grillées légèrement salées.',                           2, 34.000, 12, '250 g', 1, 0, 0),
('NOI-003', 'Noix de cajou',           'Noix de cajou entières, grillées à sec.',                         2, 29.500,  8, '250 g', 1, 1, 20),
('NOI-004', 'Noisettes',               'Noisettes décortiquées, riches en parfum.',                       2, 26.000, 15, '250 g', 1, 0, 0),
('NOI-005', 'Mélange apéro',           'Amandes, noix de cajou, raisins secs et noisettes.',              2, 18.000,  4, '300 g', 1, 0, 0),
('CHA-001', 'Thé vert à la menthe',    'Thé vert gunpowder avec feuilles de menthe séchées.',             3,  7.800, 60, '200 g', 1, 0, 0),
('CHA-002', 'Infusion de verveine',    'Verveine citronnée, douce et apaisante.',                         3,  5.500, 45, '100 g', 1, 0, 0),
('CHA-003', 'Café moulu à la cardamome','Café torréfié à la tunisienne, parfumé à la cardamome.',         3, 15.000, 22, '250 g', 1, 1, 10),
('FRO-001', 'Jus de grenade',          'Pur jus pressé, sans sucre ajouté.',                              4,  8.500, 28, '1 L',   1, 0, 0),
('FRO-002', 'Jus d''orange pressé',    'Oranges de Cap Bon pressées le jour même.',                       4,  6.900, 20, '1 L',   1, 0, 0),
('FRO-003', 'Sharbat d''amande',       'Boisson fraîche à l''amande, servie bien froide.',                4,  7.200,  0, '1 L',   1, 0, 0),
('FRO-004', 'Citronnade à la menthe',  'Citrons frais, menthe et un peu de miel.',                        4,  5.900, 33, '1 L',   1, 1, 15);
