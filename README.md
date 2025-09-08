# GeScope - Plateforme de Gestion des Interventions

Application web pour la gestion des interventions de maintenance à domicile pour l'entreprise GeScope.

## Prérequis

- PHP 8.1 ou supérieur
- Composer
- MySQL 5.7 ou supérieur (ou MariaDB 10.3 ou supérieur)
- Serveur web (Apache/Nginx) avec PHP
- Node.js et npm (pour les assets)

## Installation

1. **Cloner le dépôt**
   ```bash
   git clone [URL_DU_REPO]
   cd gescope-maintenance
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Configurer la base de données**
   - Créer une base de données MySQL nommée `gescope_maintenance`
   - Configurer les accès dans le fichier `.env.local` (copier le fichier `.env` et modifier les paramètres) :
     ```
     DATABASE_URL="mysql://votre_utilisateur:votre_mot_de_passe@127.0.0.1:3306/gescope_maintenance?serverVersion=8.0.32&charset=utf8mb4"
     ```

4. **Créer la structure de la base de données**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. **Installer les assets**
   ```bash
   npm install
   npm run build
   ```

6. **Lancer le serveur de développement**
   ```bash
   symfony server:start
   ```

7. **Accéder à l'application**
   Ouvrir un navigateur à l'adresse : http://localhost:8000

## Fonctionnalités

- **Gestion des interventions** : Création, consultation, mise à jour du statut
- **Filtrage** : Par technicien et par statut
- **Impression** : Génération de fiches d'intervention au format PDF
- **Interface responsive** : Adaptée aux ordinateurs et tablettes

## Technologies utilisées

- **Backend** : PHP 8.1, Symfony 6.4
- **Base de données** : MySQL
- **Frontend** : HTML5, CSS3, JavaScript, Bootstrap 5.3
- **Outils** : Composer, Webpack Encore

## Structure du projet

```
src/
├── Controller/         # Contrôleurs de l'application
├── Entity/             # Entités Doctrine
├── Repository/         # Classes Repository pour les requêtes personnalisées
templates/              # Templates Twig
public/                 # Fichiers publics (CSS, JS, images)
assets/                 # Fichiers sources des assets (SCSS, JS)
```

## Déploiement en production

1. Configurer le fichier `.env.local` avec les paramètres de production
2. Exécuter `composer install --no-dev --optimize-autoloader`
3. Exécuter `npm run build`
4. Configurer le serveur web (Apache/Nginx) pour pointer vers le répertoire `public/`
5. Configurer les permissions des dossiers `var/` et `public/`

## Licence

Ce projet est sous licence MIT.
