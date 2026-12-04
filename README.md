# Application de pointage des employés

Application web simple pour enregistrer les arrivées et les départs des employés et consulter l'historique de présence. Projet réalisé en autonomie pour pratiquer le framework Laravel.

## Fonctionnalités

- **Gestion des employés** : ajout, liste et suppression (nom, prénom, matricule unique)
- **Pointage par matricule** : enregistrement de l'arrivée puis du départ
- **Historique des pointages** : consultation des présences passées

## Règles de gestion

- Le matricule d'un employé est unique
- Seul un employé enregistré peut pointer
- Une seule arrivée est autorisée par jour
- Le départ n'est possible qu'après une arrivée
- La date et l'heure sont générées automatiquement

## Technologies

- PHP et Laravel
- Blade (vues)
- MySQL (base de données relationnelle)
- CSS

## Installation

Prérequis : PHP, Composer et MySQL installés.

1. Cloner le dépôt :
   ```
   git clone git@github.com:annemarieclaude21-cmyk/application-pointage.git
   cd application-pointage
   ```
2. Installer les dépendances :
   ```
   composer install
   ```
3. Créer le fichier d'environnement et générer la clé de l'application :
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Créer une base de données MySQL (par exemple `pointage_db`), puis renseigner ses identifiants dans le fichier `.env` :
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=pointage_db
   DB_USERNAME=votre_utilisateur
   DB_PASSWORD=votre_mot_de_passe
   ```
5. Créer les tables (et charger les employés de démonstration) :
   ```
   php artisan migrate --seed
   ```
6. Lancer le serveur de développement :
   ```
   php artisan serve
   ```
   L'application est alors accessible sur http://127.0.0.1:8000.

## Tests

```
php artisan test
```

## Captures d'écran

_À ajouter : page des employés, page de pointage, historique._

## Auteure

Anne Marie-Claude, étudiante en informatique, orientée vers la cybersécurité.
GitHub : [annemarieclaude21-cmyk](https://github.com/annemarieclaude21-cmyk)
