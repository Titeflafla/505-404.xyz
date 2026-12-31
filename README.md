# YannOS ::php-v6-0:: 🧬🐷🔮

**Bit Fusion Phonetic CCV × TiteFlaflaQuantiqueOS**  
Version : `6.0.0-animated-mit` · PHP 8+ · Licence MIT

## Présentation

Encodeur et décodeur expérimental de texte UTF-8 en mots phonétiques **CCV** (deux consonnes et une voyelle), avec visualisation animée sur un cercle de phase. Le texte est transformé octet par octet : les accents, les retours à la ligne et les emojis sont conservés au décodage.

Ce projet est une interprétation autonome inspirée de **Bit Fusion** de YannOS. Il ne remplace pas automatiquement la classe historique `class.bit_fusion_.php`.

## Crédits ❤️

- **Yann Boily (YannOS)** : idée originale, univers YannOS, Bit Fusion, concept des blocs phonétiques CCV, direction créative et nom du projet.
- **TiteFlaflaQuantiqueOS** : nom et identité humoristique du module visuel. 🐷
- **Microsoft Copilot** : assistance à la rédaction et à l'implémentation du code PHP, de l'interface HTML/CSS/JavaScript, de la visualisation et de cette documentation, à partir des demandes de Yann.

Site du projet : [www.505-404.xyz](https://www.505-404.xyz)

## Contenu

- `Télécharger-YannOS-Bit-Fusion-v6.0.php` : application autonome (PHP 8, HTML, CSS, JavaScript), licence MIT incluse en en-tête.
- `Télécharger-YannOS-Bit-Fusion-v6.0.txt` : code source lisible sans execution
- `_Archive_Winrar_ZIP.sfx.part1.exe` tout ce que le dossier www contient avec comme mot de pass: 0000
- `index.php` et `ajax.php` sont actuelement utiliser et `index.old.html` pour l'Hommage à TiteFlafla::Flanelle <3
- `README.md` : ce document.

## Installation

1. Placer `yannos_bitfusion_v6_animated_MIT.php` sur un hébergement disposant de **PHP 8 ou plus récent**.
2. Ouvrir le fichier via son URL HTTP(S), et non comme un fichier local : PHP doit être exécuté par le serveur.
3. Choisir **Encoder** ou **Décoder**, saisir le texte, puis cliquer sur **Exécuter**.
4. Dans la section **Boule Bit Fusion**, lancer l'animation avec **Lecture** ; utiliser **Pause**, **Recommencer** et le réglage de vitesse.

Pour lancer les autotests depuis un terminal disposant de PHP :

```bash
php -l yannos_bitfusion_v6_animated_MIT.php
php yannos_bitfusion_v6_animated_MIT.php
```

La seconde commande exécute les autotests intégrés (sans afficher l'interface HTML).

## Principe de l'encodage

- Alphabet consonnes : `bcdfghjklmnprstv` (16 signes).
- Alphabet voyelles : `aeiou` (5 signes).
- Pour chaque octet `b` entre 0 et 255 :
  - `c1 = intdiv(b, 80)`
  - `c2 = intdiv(b % 80, 5)`
  - `v = b % 5`
  - mot = `consonnes[c1] + consonnes[c2] + voyelles[v]`
- Le décodage calcule `b = c1 × 80 + c2 × 5 + v`.
- Les mots sont séparés par des tirets ; **GroupBy3** les présente par groupes de trois.

Exemples :

| Original | Encodé |
| --- | --- |
| `Hello, World!` | `bti-cge-cho-cho-cje-blu-bji-cci-cje-cju-cho-cga-bjo` |
| `::END` | `bpo-bpo-bsu-bvo-bso` |
| `😈` | `fba-cvu-cti-cpe` |

## Visualisation 🔮

La boule affiche un **cercle de phase en 2D**. Pour chaque octet `b`, le point est placé à l'angle `θ = 2π × b / 256`, avec les coordonnées `(cos θ, sin θ)`. Les couleurs et les animations sont des effets de présentation. Ce n'est ni un calcul quantique réel, ni une sphère 3D physique.

## Sécurité et limites

- **Encodage ≠ chiffrement** : n'utilisez pas ce format pour protéger des secrets.
- L'empreinte SHA-256 sert à vérifier l'égalité entre le texte initial et le texte reconstruit, pas à authentifier un tiers.
- Les données saisies sont limitées à 64 Kio par opération dans l'interface.
- L'interface n'utilise aucune bibliothèque externe.
- La visualisation limite le nombre de mots affichés pour éviter de surcharger le navigateur.
- La validation complète sous PHP 8 et dans les navigateurs reste à effectuer sur l'environnement cible ; aucun résultat de tests PHP n'est revendiqué ici.

## Licence

**MIT License**, Copyright (c) 2026 Yann Boily. Le texte complet de la licence MIT figure en tête du fichier PHP. Toute redistribution doit conserver la notice de copyright et la notice de permission.

---

*YannOS ::php-v6-0:: | TiteFlaflaQuantiqueOS : le mot danse, le bit chante, et le kernel fait couic !* 🐷🚀

Le dépôt est publié sous CC0 1.0, sauf les fichiers portant une licence spécifique, notamment 505-404.php, distribué sous licence MIT.
Deux licences, un YannOS et une TiteFlafla quantique ! 🤣🐈❤️
