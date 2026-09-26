-- Script SQL pour insérer 20 produits WordPress dans le CPT "produit"
-- Exemple d’exécution :
-- docker compose exec -T db mysql --default-character-set=utf8mb4 -u root -prootpassword wordpress < scripts/insert_20_produits.sql

USE wordpress;
SET NAMES utf8mb4;
SET character_set_client = utf8mb4;
SET character_set_results = utf8mb4;
SET collation_connection = 'utf8mb4_unicode_ci';

SET @term_visage = NULL;
SET @term_corps = NULL;
SET @term_detox = NULL;
SET @term_energie = NULL;
SET @term_relaxation = NULL;
SET @product_id = (SELECT COALESCE(MAX(ID), 0) + 1 FROM wp_posts);

-- Catégories
INSERT INTO wp_terms (name, slug, term_group)
VALUES
  ('Soin du visage', 'soin-du-visage', 0),
  ('Soin du corps', 'soin-du-corps', 0),
  ('Détox & digestion', 'detox-digestion', 0),
  ('Immunité & énergie', 'immunite-energie', 0),
  ('Bien-être & relaxation', 'bien-etre-relaxation', 0)
ON DUPLICATE KEY UPDATE name = VALUES(name);

SELECT @term_visage := term_id FROM wp_terms WHERE slug = 'soin-du-visage' LIMIT 1;
SELECT @term_corps := term_id FROM wp_terms WHERE slug = 'soin-du-corps' LIMIT 1;
SELECT @term_detox := term_id FROM wp_terms WHERE slug = 'detox-digestion' LIMIT 1;
SELECT @term_energie := term_id FROM wp_terms WHERE slug = 'immunite-energie' LIMIT 1;
SELECT @term_relaxation := term_id FROM wp_terms WHERE slug = 'bien-etre-relaxation' LIMIT 1;

INSERT INTO wp_term_taxonomy (term_id, taxonomy, description, parent, count)
VALUES
  (@term_visage, 'categorie_produit', '', 0, 0),
  (@term_corps, 'categorie_produit', '', 0, 0),
  (@term_detox, 'categorie_produit', '', 0, 0),
  (@term_energie, 'categorie_produit', '', 0, 0),
  (@term_relaxation, 'categorie_produit', '', 0, 0)
ON DUPLICATE KEY UPDATE taxonomy = taxonomy;

SET @tt_visage = (SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = @term_visage AND taxonomy = 'categorie_produit' LIMIT 1);
SET @tt_corps = (SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = @term_corps AND taxonomy = 'categorie_produit' LIMIT 1);
SET @tt_detox = (SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = @term_detox AND taxonomy = 'categorie_produit' LIMIT 1);
SET @tt_energie = (SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = @term_energie AND taxonomy = 'categorie_produit' LIMIT 1);
SET @tt_relaxation = (SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = @term_relaxation AND taxonomy = 'categorie_produit' LIMIT 1);

-- Produit 1
INSERT INTO wp_posts (
  ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt,
  post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged,
  post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order,
  post_type, post_mime_type, comment_count
)
VALUES (
  @product_id, 1, NOW(), UTC_TIMESTAMP(),
  '<p>Huile végétale riche en oméga 9 et en vitamine E, idéale pour hydrater et nourrir la peau en douceur.</p>',
  'Huile d\'Argan Bio', 'Huile végétale nourrissante pour le visage et les cheveux.',
  'publish', 'closed', 'closed', '', 'huile-d-argan-bio', '', '',
  NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0
);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '18.90'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Huile végétale nourrissante pour le visage et les cheveux.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Argania spinosa'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Maroc'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 30 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_visage);
SET @product_id = @product_id + 1;

-- Produit 2
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Sérum souple aux actifs botaniques pour lisser les ridules et tonifier l\'épiderme.</p>', 'Sérum anti-âge à la rose musquée', 'Sérum régénérant pour un teint éclatant.', 'publish', 'closed', 'closed', '', 'serum-anti-age-rose-musquee', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '26.50'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Sérum régénérant pour un teint éclatant.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Rosa damascena'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'France'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 30 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_visage);
SET @product_id = @product_id + 1;

-- Produit 3
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Nettoyant doux qui élimine les impuretés sans assécher la peau.</p>', 'Nettoyant doux aux aloe vera', 'Nettoyant doux et apaisant.', 'publish', 'closed', 'closed', '', 'nettoyant-doux-aloe-vera', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '14.80'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Nettoyant doux et apaisant.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Aloe vera'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Madagascar'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 100 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_visage);
SET @product_id = @product_id + 1;

-- Produit 4
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Crème réparatrice à la calendula pour apaiser et réconforter les peaux sensibles.</p>', 'Crème réparatrice au calendula', 'Crème apaisante pour peaux sensibles.', 'publish', 'closed', 'closed', '', 'creme-reparatrice-calendula', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '22.40'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Crème apaisante pour peaux sensibles.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Calendula officinalis'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Espagne'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Pot 50 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_visage);
SET @product_id = @product_id + 1;

-- Produit 5
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Huile de coco vierge pour hydrater et adoucir la peau du corps en profondeur.</p>', 'Huile de coco vierge', 'Hydratation intense pour tout le corps.', 'publish', 'closed', 'closed', '', 'huile-de-coco-vierge', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '16.20'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Hydratation intense pour tout le corps.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Cocos nucifera'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Philippines'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Bouteille 200 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_corps);
SET @product_id = @product_id + 1;

-- Produit 6
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Baume corporel tonifiant qui aide à lisser et raffermir la silhouette.</p>', 'Baume amincissant à la cire d\'abeille', 'Baume tonifiant pour le corps.', 'publish', 'closed', 'closed', '', 'baume-amincissant-cire-abeille', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '24.10'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Baume tonifiant pour le corps.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Apis mellifera'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'France'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Pot 200 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_corps);
SET @product_id = @product_id + 1;

-- Produit 7
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Beurre corporel nourrissant à la mangue pour un toucher doux et velouté.</p>', 'Beurre corporel à la mangue', 'Hydratation douce et enveloppante.', 'publish', 'closed', 'closed', '', 'beurre-corporel-mangue', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '19.90'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Hydratation douce et enveloppante.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Mangifera indica'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Afrique'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Tube 150 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_corps);
SET @product_id = @product_id + 1;

-- Produit 8
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Exfoliant fin aux sels marins pour révéler une peau douce et lumineuse.</p>', 'Exfoliant aux sels marins', 'Gommage doux et purifiant.', 'publish', 'closed', 'closed', '', 'exfoliant-sels-marins', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '21.30'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Gommage doux et purifiant.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Sel marin'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Atlantique'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Pot 150 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_corps);
SET @product_id = @product_id + 1;

-- Produit 9
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Infusion douce aux plantes pour accompagner la digestion au quotidien.</p>', 'Infusion detox aux plantes', 'Boisson digestive naturelle.', 'publish', 'closed', 'closed', '', 'infusion-detox-aux-plantes', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '12.40'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Boisson digestive naturelle.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Mentha piperita'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'France'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Sachet 20 g'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_detox);
SET @product_id = @product_id + 1;

-- Produit 10
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Tisane digestive aux feuilles de fenouil pour apaiser le ventre.</p>', 'Tisane digestive au fenouil', 'Tisane naturelle pour le confort digestif.', 'publish', 'closed', 'closed', '', 'tisane-digestive-fenouil', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '11.60'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Tisane naturelle pour le confort digestif.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Foeniculum vulgare'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Italie'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Sachet 20 g'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_detox);
SET @product_id = @product_id + 1;

-- Produit 11
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Complexe minceur naturel à base de garcinia et de feuilles de thé vert.</p>', 'Complexe minceur à la garcinia', 'Aide au bien-être minceur naturel.', 'publish', 'closed', 'closed', '', 'complexe-minceur-garcinia', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '27.90'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Aide au bien-être minceur naturel.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Garcinia cambogia'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Indonésie'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Boîte 60 capsules'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_detox);
SET @product_id = @product_id + 1;

-- Produit 12
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Mélange à base de plantes pour apaiser les ballonnements et favoriser le confort digestif.</p>', 'Mélange anti-ballonnements', 'Confort intestinal et digestion apaisée.', 'publish', 'closed', 'closed', '', 'melange-anti-ballonnements', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '13.70'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Confort intestinal et digestion apaisée.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Carum carvi'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Allemagne'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Sac 50 g'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_detox);
SET @product_id = @product_id + 1;

-- Produit 13
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Vitamine C bio pour soutenir le système immunitaire et la vitalité.</p>', 'Vitamine C bio', 'Soutien naturel de l\'immunité.', 'publish', 'closed', 'closed', '', 'vitamine-c-bio', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '18.30'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Soutien naturel de l\'immunité.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Citrus sinensis'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Espagne'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Boîte 60 gélules'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_energie);
SET @product_id = @product_id + 1;

-- Produit 14
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Énergie douce au ginseng pour retrouver dynamisme et équilibre au quotidien.</p>', 'Énergie douce au ginseng', 'Dynamisme naturel et équilibre quotidien.', 'publish', 'closed', 'closed', '', 'energie-douce-ginseng', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '23.80'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Dynamisme naturel et équilibre quotidien.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Panax ginseng'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Corée'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Boîte 60 capsules'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_energie);
SET @product_id = @product_id + 1;

-- Produit 15
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Complexe minéraux au magnésium pour favoriser le sommeil et la récupération.</p>', 'Complexe minéraux au magnésium', 'Aide au sommeil et au bien-être quotidien.', 'publish', 'closed', 'closed', '', 'complexe-mineraux-magnesium', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '20.10'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Aide au sommeil et au bien-être quotidien.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Magnesium citrate'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Allemagne'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Pot 90 capsules'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_energie);
SET @product_id = @product_id + 1;

-- Produit 16
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Boisson adaptogène au maca pour soutenir la vitalité et l\'équilibre mental.</p>', 'Boisson adaptogène au maca', 'Vitalité naturelle et équilibre psychique.', 'publish', 'closed', 'closed', '', 'boisson-adaptogene-maca', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '25.50'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Vitalité naturelle et équilibre psychique.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Lepidium meyenii'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Pérou'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 250 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_energie);
SET @product_id = @product_id + 1;

-- Produit 17
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Huile essentielle de lavande pour apaiser et détendre l\'esprit.</p>', 'Huile essentielle de lavande', 'Relaxation et apaisement naturel.', 'publish', 'closed', 'closed', '', 'huile-essentielle-lavande', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '15.20'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Relaxation et apaisement naturel.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Lavandula angustifolia'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'France'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 10 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_relaxation);
SET @product_id = @product_id + 1;

-- Produit 18
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Bougie relaxante au santal pour créer une ambiance douce et apaisante.</p>', 'Bougie relaxante au santal', 'Ambiance douce et apaisante.', 'publish', 'closed', 'closed', '', 'bougie-relaxante-santal', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '17.60'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Ambiance douce et apaisante.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Santalum album'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Inde'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Bougie 250 g'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_relaxation);
SET @product_id = @product_id + 1;

-- Produit 19
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Mélange de tisanes relaxantes pour une fin de journée sereine.</p>', 'Mélange de tisanes relaxantes', 'Tisane pour une fin de journée apaisée.', 'publish', 'closed', 'closed', '', 'melange-tisanes-relaxantes', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '12.90'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Tisane pour une fin de journée apaisée.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Camomille romaine'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Belgique'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Sachet 20 g'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_relaxation);
SET @product_id = @product_id + 1;

-- Produit 20
INSERT INTO wp_posts (ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES (@product_id, 1, NOW(), UTC_TIMESTAMP(), '<p>Spray de sommeil à la camomille pour favoriser le repos et l\'apaisement.</p>', 'Spray de sommeil à la camomille', 'Aide à la relaxation avant le sommeil.', 'publish', 'closed', 'closed', '', 'spray-sommeil-camomille', '', '', NOW(), UTC_TIMESTAMP(), '', 0, '', 0, 'produit', '', 0);
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
  (@product_id, 'prix', '19.40'),
  (@product_id, '_prix', 'field_prix'),
  (@product_id, 'description_courte', 'Aide à la relaxation avant le sommeil.'),
  (@product_id, '_description_courte', 'field_description_courte'),
  (@product_id, 'nom_botanique', 'Matricaria chamomilla'),
  (@product_id, '_nom_botanique', 'field_nom_botanique'),
  (@product_id, 'origine', 'Allemagne'),
  (@product_id, '_origine', 'field_origine'),
  (@product_id, 'conditionnement', 'Flacon 50 ml'),
  (@product_id, '_conditionnement', 'field_conditionnement');
INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES (@product_id, @tt_relaxation);
