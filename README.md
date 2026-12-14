# Bip Lab

Démo expérimentale de [imamx95/bip](https://packagist.org/packages/imamx95/bip) dans une vraie application Symfony 8.2.

Chaque page montre, à gauche, le code qui s'exécute (lu dans `src/`, `templates/` et `config/` au moment de
l'affichage) et, à droite, le bouton pour l'essayer. Modifiez un contrôleur, rechargez : le nouveau code et le nouveau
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
| Toasts | `addFlash()`, objet `Toast`, même `id` qui se transforme, « Annuler » en POST avec CSRF |
| Sans rechargement | `toastStream()`, ligne de tableau et toast dans un même Turbo Stream |
| Confirmations et dialogues | `data-bip-confirm`, `data-turbo-confirm`, formulaire dans `<twig:Bip:Dialog>`, `prompt()` |
| Alertes | `<twig:Bip:Alert>` |
| Erreurs automatiques | 500, 403, 401, hors ligne |
| Exceptions métier | `bip.exceptions`, `ToastableException`, avec et sans Turbo |
| Temps réel | `ToastPublisher::push()` depuis le worker, `ToastStamp`, `bin/console bip:toast` |
| Live Components | `LiveToastTrait` |
| Connexion et sécurité | Bienvenue, déconnexion, page protégée, `switch_user` |
| Réglages | `config/packages/bip.yaml`, ressort, langue |
| Tests | `BipAssertionsTrait` |

## Organisation

- `src/Lab/Catalog.php` : la liste des exemples, avec le code à afficher pour chacun.
- `src/Controller/Example/` : un contrôleur par page, une méthode par exemple.
- `templates/example/<page>/_<exemple>.html.twig` : la partie « Essayer », à la fois affichée et rendue.
- `src/Twig/SourceExtension.php` : `lab_source()`, qui lit une méthode par réflexion (ou un fichier) et la colore
  avec tempest/highlight.

Pour ajouter un exemple : une méthode dans un contrôleur, un gabarit, une entrée dans `Catalog`.

## Tests

```bash
php bin/phpunit
```
