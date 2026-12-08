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
- Texte toujours en pétrole (`petrol`) sur les fonds doux, la moutarde et la sarcelle ; texte blanc uniquement sur les accents foncés (voir plus bas).

## Arborescence

```
style.css        En-tête du thème + petites règles CSS (focus, couleurs par catégorie, cartes)
theme.json       Palette, typographie (Archivo), espacements, largeurs, styles des blocs
functions.php    Charge style.css (site + éditeur) et déclare la catégorie de patterns « ALI »
templates/       front-page, home, index, single, page, archive, 404
parts/           header.html, footer.html
patterns/        Un fichier par bloc de la home
assets/images/   Image de remplacement (SVG)
assets/fonts/    Archivo (woff2 + licence OFL)
assets/shapes/   Dune, tache et vague (SVG) utilisées comme masques dans l'en-tête de page
tools/seed.php   Données d'exemple (WP-CLI)
docs/            Références de conception
```

## Palette et contraste

Jetons définis dans `theme.json` (source : kit de la designer, `00_Kit.pdf`). Contraste minimum AA : 4.5:1.

**Texte pétrole `#0F3A47` sur…**

| Couleur | Slug | Hex | Contraste |
|---|---|---|---|
| Crème (fond de page) | `cream` | #FBF7F0 | 11.5:1 |
| Blanc | `base` | #FFFFFF | 12.2:1 |
| Sable | `surface` | #ECE4D6 | 9.7:1 |
| Informations | `infos-pratiques` | #F6DE95 | 9.2:1 |
| Éducation | `education` | #DCD3F2 | 8.5:1 |
| Solidarité | `solidarite` | #CFDECB | 8.7:1 |
| Accompagnement | `accompagnement` | #F3C9D7 | 8.2:1 |
| Événements | `evenements` | #F8D5C6 | 8.9:1 |
| Accent moutarde | `accent-mustard` | #EDB23F | 6.4:1 |
| Accent sarcelle | `accent-teal` | #7FA6A0 | 4.6:1 |

**Texte blanc sur…** violet `accent-violet` #5B4BB7 (6.7:1), vert `accent-green` #3F7A5A (5.1:1), framboise `accent-raspberry` #C4175C (5.8:1), orange `accent-orange` #CC4A28 (4.6:1), pétrole (12.2:1).

**Titres de l'en-tête de page** (80 px, texte grand, minimum 3:1 autorisé par CLAUDE.md) : mot d'accent sur le fond de l'en-tête. Pétrole 6.4, Violet 5.0, Lavande 4.7 (passent aussi 4.5) ; Framboise 4.4, Jaune clair 4.4, Vert 3.8, Orange 3.5, Moutarde 3.1 (seulement 3:1). Le sur-titre (13 px) doit passer 4.5 : sur ces fonds il garde la couleur du texte.

**Audit du 8 décembre 2026** (toutes les combinaisons réellement utilisées : en-têtes de page, boutons et survols, cartes, sur-titres, pied de page). Tout passe 4.5:1 pour le texte courant et 3:1 pour les titres, sauf deux points corrigés : le survol des boutons d'en-tête moutarde, lavande et jaune (framboise sur transparent : 3.1, 4.0, 4.4) devient pétrole/blanc, et l'anneau de focus clavier prend la couleur du texte de l'en-tête (pétrole sur pétrole était invisible). Marges faibles à ne pas dégrader : sur-titre framboise sur sable 4.6 et sur « communauté » 4.55 ; texte blanc sur orange 4.6.

**Interdit** : texte blanc sur moutarde (1.9:1) ou sur sarcelle (2.7:1) ; accents foncés en couleur de texte sur crème sauf violet, framboise et vert ; l'orange (4.3:1 sur crème) est réservé aux fonds.

Le gris texte `muted` (#3F5A63) sert aux dates et métadonnées.

**Police** : Archivo (variable, OFL), hébergée dans `assets/fonts/`. Source : `colores_tipografia_medidas.css` de la designer.
Titres h1 (84 px, mobile 44), h2 (54 / 34), h3 (44 / 28) en majuscules, graisse 900. Texte 18 px (mobile 16), graisse 500.
Boutons : pilule, 52 px de haut, framboise avec texte blanc ; variante *Outline* en pétrole.
Coins : carte 24/24/24/8, bloc 26, photo d'en-tête 120/28/160/28, photo latérale 28/140/28/28 (classes `ali-block`, `ali-photo-header`, `ali-photo-side`).
Largeurs : 1280 px, marges 48 px, conteneur 1184 px.
L'antetítulo (`ali-eyebrow`) est framboise (5.4:1 sur crème) ; sur les tons doux de catégorie il prend la couleur du texte.

## Installation (LocalWP)

1. Cloner ce dépôt dans `wp-content/themes/ali` et activer le thème « ALI ».
2. Dans LocalWP : clic droit sur le site → **Open site shell**, puis :

   ```bash
   wp eval-file wp-content/themes/ali/tools/seed.php
   ```

   Le script crée les 5 catégories, l'étiquette `projet`, les pages du menu, 9 articles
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

Cinq catégories, comme dans le design (Événements, Éducation, Solidarité, Accompagnement, Informations). Slugs : `infos-pratiques`, `education`, `solidarite`, `accompagnement`, `evenements`.

## Limites connues de la preuve de concept

- **ES | FR** : liens provisoires. Le multilingue demandera une décision (extension ou deux sites).
- **Newsletter** : sans extension, le bouton mène à la page Contact.
- **Liens** : les menus utilisent des URL relatives (`/category/…/`) ; le site doit être à la
  racine du domaine avec des permaliens activés.
- L'article par défaut « Hello world! » apparaît dans les actualités tant qu'il n'est pas supprimé.
