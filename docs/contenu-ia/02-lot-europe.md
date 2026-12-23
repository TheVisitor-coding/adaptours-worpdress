# Lot Europe : 12 fiches complétées + Londres

Appliqué en local par `tools/fill-destination-content.php` (données : `tools/data/destination-content.php`).
Mêmes règles que les pilotes. Toutes les sources sont dans `tools/data/legacy/destinations/`.

## Ce qui a été rempli

Sur chaque fiche, et seulement là où c'était vide : la phrase manuscrite, la carte du voyage (lien Maps
de l'ancien site et « Temps de vol moyen », sur le modèle des fiches de la cliente), 3 ou 4 cartes
Accessibilité, une galerie de 4 à 6 photos d'extérieur (dossier de la cliente), « Nos incontournables »,
les infos pratiques et 3 suggestions.

| Fiche | Phrase manuscrite | Incontournables | Suggestions |
|---|---|---|---|
| Espagne (Andalousie) | tapas et siesta | Séville, Grenade, Cordoue, Malaga | Barcelone, Baléares, Portugal |
| Espagne Barcelone | bienvenida a España | Cœur de ville, Camp Nou, Salou, Tarragone | Espagne, Baléares, Italie |
| Îles Baléares | une destination d'exception | Palma, Valldemossa et Deià, criques | Canaries, Malte, Sicile |
| Îles Canaries | l'archipel de l'accessibilité | Tenerife, Lanzarote, Gran Canaria, Fuerteventura | Baléares, Madère, Malte |
| Italie | en fauteuil, c'est possible | Rome, Florence, Toscane | Sicile, Malte, Crète |
| Italie Sicile | entre merveilles et accessibilité | Palerme, Catane et l'Etna, Ragusa, Taormine et Modica | Malte, Crète, Chypre |
| Malte | un archipel envoûtant | La Valette, Sliema, Mdina, Gozo | Sicile, Crète, Chypre |
| Pays-Bas | Laten we gaan ! | Amsterdam, villages, littoral | Londres, Jersey, Barcelone |
| Portugal Madère | c'est le Portugal ! | Madère, Lisbonne et Porto, Algarve, Douro | Espagne, Canaries, Baléares |
| Jersey | l'île aux fleurs | Saint-Hélier, plages et jardins, esprit anglo-normand | Londres, Pays-Bas, Corse |
| Corse | l'île de Beauté | Bastia, Ajaccio, montagne en joëlette | Baléares, Sicile, Malte |
| Chypre | entre orient et occident | (celles de la cliente) | Crète, Malte, Sicile |
| Londres | (vide) | (celles de la cliente) | Jersey, Pays-Bas, Barcelone |

## Fiches où la cliente avait déjà écrit

Vérifié par script contre la préprod : **aucun texte de la cliente n'a changé** (Londres, Chypre, Italie, Albanie).
- **Chypre** : sa carte, son programme et sa carte « Langue & culture » sont conservés. J'ai complété l'accessibilité,
  la galerie, les 5 autres infos pratiques, et retiré l'étape vide en fin de programme.
- **Italie** : son titre de carte « Rome, à la Toscane... » est conservé.
- **Londres** : fiche complète, seules les suggestions manquaient.

## À regarder en particulier

1. **Barcelone, Camp Nou** : l'ancien site disait « le stade actuellement en travaux ». Je ne l'ai pas repris
   (c'est daté), mais si tu veux appliquer strictement la règle « on garde l'info du site », je l'ajoute.
2. **Portugal** : noms corrigés (Villamoura → Vilamoura, Portimoa → Portimão). L'ancien site mentionnait aussi
   les activités montgolfière, parachute et kayak : reprises telles quelles.
3. **Jersey** : la carte « Vol » s'appelle « Traversée » (ferry). Le visa reprend la valeur déjà en fiche (ETA).
4. **Corse** : pas de prix ni de durée sur l'ancien site, ces champs restent vides dans l'en-tête.
5. **Pays-Bas, Italie** : peu de photos dans le dossier de la cliente. Deux visuels font moins de 700 px de large,
   gardés faute de mieux.
