# ALI · thème WordPress

Thème de blocs pour la nouvelle web de l'ALI (association de parents du Lycée français de Madrid).
Ce dépôt contient **uniquement le thème** (`wp-content/themes/ali`).

Preuve de concept : la home (`templates/front-page.html`) construite avec des patterns de blocs,
modifiable par les bénévoles sans toucher à la mise en page.

## Versions

| Composant | Version |
|---|---|
| WordPress | 7.1.4 (minimum 6.8) |
| PHP | 8.3.36 (minimum 8.1) |
| Base de données | MariaDB 10.6.23 (compatible MySQL 5.7+ / 8) |
| Environnement local | LocalWP (Windows) |

## Règles du thème

- Blocs natifs de WordPress uniquement. Aucune extension, aucun page builder.
- Aucune dépendance, aucun build : on édite les fichiers, c'est tout.
- On ne touche jamais au cœur de WordPress.
- Texte toujours en bleu marine `#1F2A44` sur les fonds pastel (contraste AA, voir plus bas).

## Arborescence

```
style.css        En-tête du thème + petites règles CSS (focus, couleurs par catégorie, cartes)
theme.json       Palette, typographie système, espacements, largeurs, styles des blocs
functions.php    Charge style.css (site + éditeur) et déclare la catégorie de patterns « ALI »
templates/       front-page, home, index, single, page, archive, 404
parts/           header.html, footer.html
patterns/        Un fichier par bloc de la home
assets/images/   Image de remplacement (SVG)
tools/seed.php   Données d'exemple (WP-CLI)
docs/            Références de conception
```

## Palette et contraste (bleu marine sur…)

| Couleur | Slug | Hex | Contraste |
|---|---|---|---|
| Blanc | `base` | #FFFFFF | 14.3:1 |
| ALI et communauté | `ali-communaute` | #F3EAD8 | 11.9:1 |
| Infos pratiques | `infos-pratiques` | #F7DE79 | 10.7:1 |
| Éducation | `education` | #BFE0F5 | 10.3:1 |
| Solidarité | `solidarite` | #BFE6B4 | 10.3:1 |
| Accompagnement | `accompagnement` | #F6C6D8 | 9.5:1 |
| Événements | `evenements` | #DCD0F2 | 9.7:1 |

Le gris texte `muted` (#4A5366) donne 7.7:1 sur blanc.

## Installation (LocalWP)

1. Cloner ce dépôt dans `wp-content/themes/ali` et activer le thème « ALI ».
2. Dans LocalWP : clic droit sur le site → **Open site shell**, puis :

   ```bash
   wp eval-file wp-content/themes/ali/tools/seed.php
   ```

   Le script crée les 6 catégories, l'étiquette `projet`, les pages du menu, 9 articles
   d'exemple (dont 1 épinglé) avec des images générées, active les permaliens `/%postname%/`
   et définit les pages Accueil / Actualités. On peut le relancer sans créer de doublons.
3. Réglages › Général › Langue du site : **Français** (sinon les textes de WordPress,
   comme « Open menu » ou les dates, restent en anglais).

### Environnement (garde du seed)

`tools/seed.php` refuse de s'exécuter si `wp_get_environment_type()` ne vaut pas `local`,
`development` ou `staging`. LocalWP définit `local` tout seul. Sur le staging, ajouter dans
`wp-config.php`, au-dessus de la ligne « That's all, stop editing » :

```php
define( 'WP_ENVIRONMENT_TYPE', 'staging' );
```

Sans cette ligne, WordPress se considère en production et le seed ne se lance pas. Ne jamais
la mettre à `staging` sur le site définitif.

## Comment fonctionne la home

La home est le **contenu de la page « Accueil »** (Pages › Accueil), que les bénévoles modifient
comme n'importe quelle page. `templates/front-page.html` = en-tête + contenu de la page + pied de
page. Le seed remplit la page avec les 8 patterns ci-dessous, une seule fois : s'il est relancé, le
contenu déjà modifié n'est jamais écrasé.

| # | Pattern | Contenu | Comment le modifier |
|---|---|---|---|
| 1 | `home-featured` | Projet à la une (un seul, sans carrousel) | **Épingler** l'article à mettre en avant |
| 2 | `home-about` | Qu'est-ce que l'ALI ? + vidéo | Texte, bouton et vidéo modifiables |
| 3 | `home-banner` | Message institutionnel | Texte modifiable |
| 4 | `home-projects` | 3 projets | Ajouter / retirer l'étiquette **projet** sur un article |
| 5 | `home-areas` | 6 domaines + avantages + adhésion | Textes et liens modifiables |
| 6 | `home-team` | Qui sommes-nous ? | Photo, texte, bouton |
| 7 | `home-news` | 3 derniers articles (hors projets) | Automatique |
| 8 | `home-downloads` | Documents PDF | Remplacer le lien de chaque bouton par le PDF |

Pour les personnes sans le droit de modifier le thème (rôle Éditeur), la page d'accueil est
verrouillée en **contentOnly** : elles changent textes, images et liens, mais ne peuvent ni
ajouter, ni déplacer, ni supprimer les sections (`functions.php`). Les administrateurs ne sont pas
limités.

**Attention** : le contenu de la page vit dans la base de données. Si on modifie un fichier de
`patterns/`, la page déjà créée ne change pas ; il faut remplacer la section dans l'éditeur ou
recréer la page.

### Couleur par catégorie

WordPress ajoute la classe `category-<slug>` à chaque article d'une Query Loop et au `<body>`
des archives. `style.css` associe chaque classe à la variable `--ali-cat`, lue par les cartes,
le projet à la une et l'en-tête des archives. **Une seule catégorie par article.**

Slugs : `ali-communaute`, `infos-pratiques`, `education`, `solidarite`, `accompagnement`, `evenements`.

## Limites connues de la preuve de concept

- **ES | FR** : liens provisoires. Le multilingue demandera une décision (extension ou deux sites).
- **Newsletter** : sans extension, le bouton mène à la page Contact.
- **Liens** : les menus utilisent des URL relatives (`/category/…/`) ; le site doit être à la
  racine du domaine avec des permaliens activés.
- L'article par défaut « Hello world! » apparaît dans les actualités tant qu'il n'est pas supprimé.
