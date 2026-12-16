# Bip Lab

Démo expérimentale de [imamx95/bip](https://packagist.org/packages/imamx95/bip) dans une vraie application Symfony 8.2.

Chaque page montre de quoi essayer un exemple et, dessous, le code qui s'exécute (lu dans `src/`, `templates/` et
`config/` au moment de l'affichage). Les lignes qui affichent le toast sont surlignées. Modifiez un contrôleur, rechargez : le nouveau code et le nouveau
comportement apparaissent.

## Lancer le lab

Prérequis : PHP 8.4+, Composer, la [Symfony CLI](https://symfony.com/download) et Docker (pour le hub Mercure).

```bash
composer install
docker compose up -d        # hub Mercure
symfony serve -d            # serveur, et worker Messenger (voir .symfony.local.yaml)
```

Ouvrez http://127.0.0.1:8000. Le lab est en HTTP simple : le hub Mercure de Docker l'est aussi, et une page HTTPS
ne pourrait pas s'y abonner.

Lancez les commandes avec `symfony console` (et non `php bin/console`) : elle transmet l'adresse du hub Docker,
sans laquelle `bip:toast` ne peut pas joindre Mercure.

Comptes de démonstration (mot de passe `demo`) : `alice@bip.lab` (peut prendre le compte de Bob) et `bob@bip.lab`.

## Ce qu'on y trouve

| Page | Exemples |
|---|---|
| Accueil | Boutique fictive pour essayer les toasts et les dialogues, réglage du ressort avec sa courbe, index des exemples |
| Bac à sable | Composer un toast, l'afficher avec JS ou PHP, copier son code |
| Toasts | `addFlash()`, objet `Toast`, service `Toaster`, même `id` qui se transforme, « Annuler » en POST avec CSRF |
| API JavaScript | `toast()` et ses types, `toast.dismiss()`, `toast.promise()`, `toast.progress()`, action `onClick`, `new Toaster()` sans Symfony, événement `bip:toast` |
| Sans rechargement | `toastStream()`, ligne de tableau et toast dans un même Turbo Stream, Turbo Frame |
| Confirmations et dialogues | `data-bip-confirm`, `data-turbo-confirm`, `confirm()`, `prompt()` avec validation, `<twig:Bip:Dialog>` (taille, sans croix, événements, valeur de retour, formulaire) |
| Alertes | `<twig:Bip:Alert>` |
| Erreurs automatiques | 500, 403, 401, serveur injoignable, hors ligne |
| Exceptions métier | `bip.exceptions`, `ToastableException`, avec et sans Turbo |
| Temps réel | `ToastPublisher::push()` depuis le worker, import avec progression, `ToastStamp`, `bin/console bip:toast` |
| Live Components | `LiveToastTrait` |
| Connexion et sécurité | Bienvenue, déconnexion, page protégée, `switch_user` |
| Son et vibration | `->sound()`, `->vibrate()`, `->silent()`, son pour toute une page (`bip_toaster(sound: true)`), `bip.feedback.types`, `toast.mute()` |
| Cas limites | Rafale, contenu difficile (HTML, emojis, arabe), même toast renvoyé, navigation, onglet caché, plusieurs onglets, clavier |
| Apparence | Thème clair, sombre ou automatique, Bootstrap et Tailwind (dans des iframes), animations réduites, variables `--bip-*` |
| Réglages | `config/packages/bip.yaml`, position, pile repliée, durées, ressort, 7 langues, flashes traduits, `bip_label()` et `setLabels()`, options qui coupent une fonctionnalité |
| Tests et Profiler | `BipAssertionsTrait` (`assertToastDisplayed()`, `assertToastCount()`, `assertNoToast()`), panneau Bip du Profiler |

Le sélecteur de thème de la barre du haut (système, clair ou sombre) change le thème du lab et celui de Bip (`data-theme` sur `<html>`).
L'exemple Tailwind charge Tailwind depuis jsDelivr : il demande un accès à internet.

## Organisation

- `src/Lab/Catalog.php` : la liste des exemples, avec le code à afficher pour chacun.
- `src/Controller/Example/` : un contrôleur par page, une méthode par exemple.
- `templates/example/<page>/_<exemple>.html.twig` : la partie « Essayer », à la fois affichée et rendue.
- `templates/lab/_shop.html.twig` et `_spring_lab.html.twig` : la boutique et le réglage du ressort de l'accueil.
- `assets/styles/` : `app.css` pour tout le lab, `home.css` pour l'accueil.
- `translations/` : les textes en français et en anglais, dans `catalog.*.yaml` (titres et textes des exemples),
  `messages.*.yaml` (interface et démos) et `validators.*.yaml` (erreurs de formulaire). Les toasts d'exemple restent en
  français, pour garder un code court. Dans les autres langues, le lab est en anglais.
- `src/Twig/SourceExtension.php` : `lab_source()`, qui lit une méthode par réflexion (ou un fichier) et la colore
  avec tempest/highlight.

Pour ajouter un exemple : une méthode dans un contrôleur, un gabarit, une entrée dans `Catalog`, son titre et son
texte dans `catalog.fr.yaml` et `catalog.en.yaml`. Les icônes des pages sont dans `templates/lab/_icon.html.twig`.

## Tests

```bash
php bin/phpunit
```

## Mise en ligne (Railway)

Le `Dockerfile` construit une seule image : FrankenPHP sert le lab et le hub Mercure sur le même domaine, et
`docker/start.sh` lance aussi le worker Messenger. `railway.json` dit à Railway d'utiliser ce `Dockerfile`.

1. Sur railway.com, créez un projet avec « Deploy from GitHub repo » et choisissez `bip-lab`.
2. Dans *Settings > Networking*, cliquez sur « Generate Domain », avec le port `8080`.
3. Dans *Variables*, ajoutez :

   | Variable | Valeur |
   |---|---|
   | `PORT` | `8080` |
   | `APP_SECRET` | 32 caractères au hasard (`openssl rand -hex 16`) |
   | `MERCURE_JWT_SECRET` | 64 caractères au hasard (`openssl rand -hex 32`) |
   | `MERCURE_URL` | `http://localhost:8080/.well-known/mercure` |
   | `SYMFONY_TRUSTED_PROXIES` | `REMOTE_ADDR` |

   `docker/start.sh` construit `DEFAULT_URI`, `MERCURE_JWT_ISSUER` et `MERCURE_PUBLIC_URL` à partir de
   `RAILWAY_PUBLIC_DOMAIN`, que Railway fournit quand le service a un domaine public. Sur un autre hébergeur,
   définissez-les vous-même.

Railway redéploie à chaque push sur `master`. Pour essayer l'image sur votre machine :

```bash
docker build -t bip-lab-prod .
docker run -p 8099:8080 -e APP_SECRET=… -e MERCURE_JWT_SECRET=… bip-lab-prod
```

En HTTP local, les toasts temps réel ne marchent pas pour un utilisateur connecté : en production, le cookie
d'autorisation Mercure s'appelle `__Secure-mercure_access_token` et demande HTTPS.
