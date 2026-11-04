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
