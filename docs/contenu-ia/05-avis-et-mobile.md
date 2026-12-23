# Avis Google et correctif mobile

## Avis (`tools/fill-avis.php`)

Les 4 avis déjà saisis par Caroline (J2 Location, Mario, Zaza M., Virginie M.) ne sont pas modifiés.

**Ajoutés (FR, 5 étoiles, texte tel qu'écrit sur Google)**

| Voyageur | Voyage | Fiche liée |
|---|---|---|
| Didier G. | mai 2023 | Maroc |
| Céline N. | février 2022 | Îles Canaries (Tenerife) |
| Anne W. | janvier 2022 | aucune (destination non précisée) |
| Hervé G. | mai 2020 | aucune |

Chaque avis est daté du mois du voyage : l'accueil continue donc d'afficher en premier les avis les plus récents de Caroline.

**Écartés** : l'avis de Léa Lz (2 étoiles), ainsi que les 9 avis sans texte (Franck Dainotto, Mathilde Giraud, etc.).

**Avis mis en avant sur les fiches** (elles n'en avaient aucun) : Maroc → Zaza M., Martinique → Mario, Dubaï → Virginie M., Îles Canaries → Céline N.

**À vérifier par Caroline**
1. Les dates de voyage qu'elle a saisies ne correspondent pas à Google :
   - Mario : mars 2026, Google indique juillet 2024 ;
   - Virginie M. : août 2024, Google indique novembre 2023 ;
   - Zaza M. : août 2024, Google indique mai 2023 ;
   - J2 Location : mars 2026, Google indique janvier.

   Non modifiées.
2. « noel celine » est devenu « Céline N. » en supposant que Céline est le prénom.
3. Les fautes des textes Google sont conservées (« rein », « Revenons d un séjour », « çà »), comme sur Google.

## Défilement horizontal sur mobile

- **Menu** : fermé, le panneau du menu mobile était décalé hors de l'écran, à droite. Le `overflow-x: clip` posé sur `html` ne suffit
  pas sur les navigateurs mobiles, qui élargissent la page. Le header rogne désormais lui-même ce panneau
  (`assets/src/scss/layout/_header.scss`).
- **Qui sommes-nous** : en mobile, le 3e polaroïd dépassait de 5 % à droite. Il est maintenant calé sur le bord droit
  (`blocks/founder-story/style.scss`).

Vérifié en émulation téléphone (375 px) sur l'accueil, les Gîtes, Qui sommes-nous, Contact, Devis, l'archive, deux
fiches et les mentions légales : aucune page plus large que l'écran, et le menu ouvert reste entièrement visible et cliquable.
