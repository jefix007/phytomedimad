# PhytoMedimad

Thème WordPress dédié à une boutique/présence de phytothérapie avec :

- CPT `produit`
- Taxonomie `categorie_produit`
- Fiches produits avec champs ACF
- Pages statiques : accueil, phytothérapie, bibliographie, à propos, contact
- archive produits et taxonomy-categorie_produit
- rendu minimaliste, responsive et prêt à personnaliser

## Structure

- `inc/` : enregistrement CPT, taxonomies, ACF, SEO, sécurité et assets
- `template-parts/` : composants réutilisables tels que hero, cartes produits, contact
- `assets/js/` : scripts UI

## Installation

1. Copier le dossier `phytomedimad` dans `wp-content/themes/`
2. Activer le thème depuis l’admin WordPress
3. Installer ACF Pro ou ACF gratuit si nécessaire
4. Créer les pages de contenu : Accueil, Phytothérapie, Bibliographie, À propos, Contact
5. Assigner les templates associés si nécessaire
6. Importer le catalogue depuis les images (voir la section ci-dessous)

## Importer le catalogue depuis les images

Depuis la racine du dépôt, lancer `bash scripts/sync_catalogue.sh`. Le script copie
les pages sources référencées dans le manifeste, puis crée ou met à jour les fiches,
catégories et images mises en avant via WP-CLI. Les fiches de démonstration absentes
du catalogue sont archivées en brouillon ; aucun prix n’est importé, car les pages
sources ne fournissent pas de tarifs.

## Remarques

Le thème est conçu pour rester compatible avec une évolution plus tardive vers une page bibliographie dédiée en CPT ou une version headless.
