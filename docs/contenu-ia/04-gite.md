# Page Gîtes Adaptours

Appliquée en local avec `tools/fill-gite-content.php`. La source est `tools/data/legacy/pages/gite-adaptours-location-vacances-pmr.md` et les photos viennent du dossier « Gîte Adaptours » de la cliente.

## Ordre de la page

| # | Section | Origine |
|---|---|---|
| 1 | En-tête : titre, présentation, 3 étoiles, label Tourisme & Handicap | **cliente** (ajoutés : photo de la piscine, boutons « Demander un devis » et « Appeler ») |
| 2 | Chiffres : 10 chambres, 7 accessibles, 14 personnes, 3★ | ancien site |
| 3 | Période d'ouverture : ouvert toute l'année, piscine non chauffée (15 avril-15 septembre) | texte validé |
| 4 | Un gîte modulable, avec le plan du gîte | ancien site |
| 5 | Une accessibilité bien pensée, avec la liste complète du matériel médical | ancien site |
| 6 | 6 vignettes photo : piscine, matériel médical, salles de bain, sièges de douche, lève-personne, cuisine | les vignettes de l'ancien site |
| 7 | Un vrai lieu de vacances, puis la grande photo | **cliente**, sans modification |
| 8 | Visite virtuelle (Street View intérieur de l'ancien site) | ancien site |
| 9 | Galerie de 10 photos, extérieur d'abord | dossier cliente |
| 10 | Comment venir : carte et distances | ancien site |
| 11 | Réserver : venir en voiture ou organiser les transports, téléphone, e-mail gite@, devis | ancien site |

## Choix faits

1. **Retiré, faute de pouvoir l'afficher** : le calendrier Google des disponibilités. Aucun bloc du site ne sait
   l'intégrer, c'est pourquoi « (voir calendrier des disponibilités ci-dessous) » est enlevé. On peut ajouter ce bloc si besoin.
2. **Retirés car contradictoires avec le texte validé** : « Chauffée en saison » (vignette piscine de l'ancien site) et
   « Ouverture du 12 avril au 18 octobre 2026 ».
3. **Non repris** : le visuel « plan + prix » du dossier. Les tarifs n'apparaissent pas sur l'ancien site, seul le plan sans prix est utilisé.
4. **Photo du lève-personne** : le fichier s'appelle « Lève-personne ancien modèle ». À remplacer si le matériel a changé.
5. Un paragraphe vide laissé dans la page a été supprimé.

## Évolutions du thème nécessaires

- **En-tête de page** : photo facultative à droite du titre (panneau « Image »).
- **Texte + image** : réglage « Format de l'image ». En paysage, l'image s'affiche en entier, sans être recadrée, dans une colonne plus large que le texte.
- **Texte enrichi** : réglage « Disposition ». En côte à côte, le titre est à gauche et le texte à droite, ce qui occupe toute la largeur.

- Les blocs « Carte » et « Galerie » des fiches destination sont désormais aussi proposés dans les pages de contenu
(`inc/blocks.php`). La visionneuse de la galerie se charge sur toute page qui contient une galerie (`inc/enqueue.php`).
**Le thème doit donc être déployé avant de lancer l'outil en préprod.**
