# Gestion BTP

Application de gestion de chantiers BTP (Bâtiment et Travaux Publics) développée avec PHP, MySQL et Bootstrap.

## Fonctionnalités

- Gestion des clients et des projets
- Suivi des tâches et des employés
- Gestion des matériaux et des fournisseurs
- Suivi des commandes et des approvisionnements
- Gestion des dépenses et de la facturation
- Tableau de bord avec indicateurs clés
- Interface responsive et moderne

## Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Composer (pour les dépendances)
- Node.js et NPM (pour les assets)

## Installation

1. **Cloner le dépôt**
   ```bash
   git clone https://github.com/votre-utilisateur/gestion-btp.git
   cd gestion-btp
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installer les dépendances JavaScript**
   ```bash
   npm install
   npm run dev
   ```

4. **Configurer l'application**
   - Copier le fichier `.env.example` vers `.env`
   - Configurer les paramètres de la base de données dans `.env`
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=btp_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Générer la clé d'application**
   ```bash
   php artisan key:generate
   ```

6. **Exécuter les migrations**
   ```bash
   php artisan migrate --seed
   ```

7. **Créer le lien de stockage**
   ```bash
   php artisan storage:link
   ```

8. **Configurer le serveur web**
   - Configurer le serveur web pour pointer vers le dossier `public/`
   - Assurez-vous que le dossier `storage` est accessible en écriture

## Accès à l'application

- URL : http://localhost/btp/public
- Identifiants par défaut :
  - Email : admin@example.com
  - Mot de passe : admin123

## Structure du projet

```
btp/
├── app/                  # Code de l'application
│   ├── Http/            # Contrôleurs et requêtes
│   ├── Models/          # Modèles Eloquent
│   └── ...
├── config/              # Fichiers de configuration
├── database/            # Migrations et seeders
├── public/              # Point d'entrée public
├── resources/           # Vues et assets
│   ├── js/
│   ├── sass/
│   └── views/
├── routes/              # Définitions des routes
├── storage/             # Fichiers uploadés, logs, etc.
└── tests/               # Tests automatisés
```

## Développement

- Exécuter les tests :
  ```bash
  php artisan test
  ```

- Lancer le serveur de développement :
  ```bash
  php artisan serve
  ```

- Compiler les assets en mode développement :
  ```bash
  npm run dev
  ```

- Compiler les assets pour la production :
  ```bash
  npm run prod
  ```

## Sécurité

- Toujours utiliser HTTPS en production
- Mettre à jour régulièrement les dépendances
- Ne pas stocker d'informations sensibles dans le code source
- Utiliser des mots de passe forts
- Configurer correctement les permissions des fichiers

## Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## Auteur

- Votre Nom <votre.email@example.com>

## Remerciements

- [Laravel](https://laravel.com/)
- [Bootstrap](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)
- Tous les contributeurs
