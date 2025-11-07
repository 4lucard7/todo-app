# Todo List Application

Une application web simple et élégante de gestion de tâches développée en PHP/MySQL avec Bootstrap.

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.x-purple.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

## Aperçu

Application de gestion de tâches permettant de :
- Ajouter de nouvelles tâches
- Marquer les tâches comme terminées/non terminées
- Supprimer les tâches
- Visualiser toutes les tâches avec code couleur

## Fonctionnalités

- **CRUD complet** : Create, Read, Update, Delete
- **Interface responsive** : Fonctionne sur mobile, tablette et desktop
- **Code couleur intuitif** :
  - 🟢 Vert : Tâches terminées
  - 🟠 Orange : Tâches en cours
- **Sécurité** : Protection contre les injections SQL et XSS
- **Tri automatique** : Affichage par ordre chronologique (plus récent en premier)
- **Confirmation** : Demande de confirmation avant suppression

## Technologies Utilisées

- **Backend** : PHP 8.x avec PDO
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML5, CSS3, Bootstrap 5.3
- **Icônes** : Bootstrap Icons
- **Serveur** : Apache (XAMPP/WAMP)

## Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- PHP >= 7.4
- MySQL >= 5.7 ou MariaDB >= 10.2
- Apache (ou tout serveur web supportant PHP)
- Un navigateur web moderne

**Recommandé :**
- XAMPP ou WAMP (tout-en-un)
- phpMyAdmin (pour la gestion de la base de données)

## Installation

### Étape 1 : Cloner le Projet

```bash
# Via Git
git clone https://gitlab.com/votre-username/todo-app.git
cd todo-app

# Ou télécharger le ZIP et extraire dans votre dossier web
# Par exemple : C:\xampp\htdocs\todo-app
```

### Étape 2 : Configuration de la Base de Données

#### Option A : Installation Automatique (Recommandée)

1. Démarrez XAMPP/WAMP (Apache et MySQL)
2. Accédez à `http://localhost/todo-app/setup.php`
3. Suivez les instructions à l'écran
4. Supprimez `setup.php` après installation

#### Option B : Installation Manuelle

1. Ouvrez phpMyAdmin : `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données nommée `todolist`
3. Exécutez le script SQL suivant :

```sql
CREATE DATABASE IF NOT EXISTS todolist;
USE todolist;

CREATE TABLE IF NOT EXISTS `todo` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(2048) NOT NULL,
  `done` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Étape 3 : Configuration de l'Application

Ouvrez `index.php` et modifiez les constantes de connexion si nécessaire :

```php
define('DB_USER', 'root');        // Votre nom d'utilisateur MySQL
define('DB_PASS', '');            // Votre mot de passe MySQL
define('DB_NAME', 'todolist');    // Nom de la base de données
define('DB_HOST', '127.0.0.1');   // Hôte MySQL
define('DB_PORT', '3306');        // Port MySQL
```

### Étape 4 : Lancer l'Application

1. Démarrez Apache et MySQL via XAMPP/WAMP
2. Accédez à `http://localhost/todo-app/index.php`
3. L'application est prête ! 

## Utilisation

### Ajouter une Tâche

1. Tapez le titre de la tâche dans le champ de saisie
2. Cliquez sur le bouton **Ajouter**
3. La tâche apparaît en haut de la liste en orange (non terminée)

### Marquer une Tâche comme Terminée

1. Cliquez sur le bouton **✓** (vert) à droite de la tâche
2. La tâche devient verte et le texte est barré
3. Cliquez à nouveau pour la marquer comme non terminée

### Supprimer une Tâche

1. Cliquez sur le bouton **🗑️** (rouge) à droite de la tâche
2. Confirmez la suppression dans la boîte de dialogue
3. La tâche est définitivement supprimée

## Structure du Projet

```
todo-app/
├── index.php           # Application principale (backend + frontend)
├── setup.php          # Script d'installation automatique (optionnel)
├── README.md          # Ce fichier
├── .gitignore         # Fichiers à ignorer par Git
└── screenshots/       # Captures d'écran (optionnel)
```

## Sécurité

L'application implémente plusieurs mesures de sécurité :

- **Requêtes préparées PDO** : Protection contre les injections SQL
- **htmlspecialchars()** : Protection contre les attaques XSS
- **Validation des entrées** : Vérification des données avant traitement
- **Casting de types** : Conversion sécurisée des IDs en entiers
- **Pattern Post-Redirect-Get** : Évite la resoumission de formulaires

## Personnalisation

### Changer les Couleurs

Dans `index.php`, modifiez les classes Bootstrap :

```html
<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">  <!-- Changez bg-primary -->

<!-- Tâches terminées -->
<li class="list-group-item-success">  <!-- Changez success pour une autre couleur -->

<!-- Tâches en cours -->
<li class="list-group-item-warning">  <!-- Changez warning pour une autre couleur -->
```

Couleurs Bootstrap disponibles : `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `light`, `dark`

### Modifier le Titre

```html
<title>Todo List Application</title>  <!-- Dans <head> -->
<span class="navbar-brand">Votre Titre</span>  <!-- Dans la navbar -->
```

## Résolution de Problèmes

### Erreur de Connexion à la Base de Données

**Problème :** "Erreur de connexion : ..."

**Solutions :**
- Vérifiez que MySQL est démarré
- Vérifiez les identifiants dans `index.php`
- Vérifiez que la base de données `todolist` existe
- Testez la connexion via phpMyAdmin

### Page Blanche

**Problème :** La page ne s'affiche pas

**Solutions :**
- Vérifiez que PHP est installé : `php -v`
- Activez l'affichage des erreurs dans php.ini
- Consultez les logs Apache
- Vérifiez les permissions des fichiers

### Les Tâches ne s'Ajoutent Pas

**Problème :** Le formulaire ne fonctionne pas

**Solutions :**
- Vérifiez la console du navigateur (F12)
- Vérifiez que la table `todo` existe
- Vérifiez les permissions de la base de données
- Testez avec une requête SQL directe dans phpMyAdmin

## Tests

### Tests Manuels

Vérifiez les fonctionnalités suivantes :

- [ ] Ajout d'une tâche
- [ ] Affichage de la liste des tâches
- [ ] Marquage comme terminée/non terminée
- [ ] Suppression d'une tâche
- [ ] Responsive design (mobile)
- [ ] Tri chronologique
- [ ] Code couleur correct
- [ ] Confirmation avant suppression

### Tests de Sécurité

Testez avec ces entrées :

- `<script>alert('XSS')</script>` → Doit être échappé
- `'; DROP TABLE todo; --` → Doit être bloqué par les requêtes préparées

## Base de Données

### Structure de la Table `todo`

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT(20) | Clé primaire auto-incrémentée |
| `title` | VARCHAR(2048) | Titre de la tâche |
| `done` | TINYINT(1) | Statut : 0 = non fait, 1 = fait |
| `created_at` | TIMESTAMP | Date et heure de création |

### Requêtes Utiles

```sql
-- Voir toutes les tâches
SELECT * FROM todo ORDER BY created_at DESC;

-- Compter les tâches terminées
SELECT COUNT(*) FROM todo WHERE done = 1;

-- Compter les tâches en cours
SELECT COUNT(*) FROM todo WHERE done = 0;

-- Supprimer toutes les tâches terminées
DELETE FROM todo WHERE done = 1;

-- Réinitialiser toutes les tâches
UPDATE todo SET done = 0;
```

## Améliorations Futures

Fonctionnalités prévues :

- [ ] Système d'authentification multi-utilisateurs
- [ ] Modification inline des tâches
- [ ] Catégories et tags
- [ ] Dates d'échéance
- [ ] Priorités (haute, moyenne, basse)
- [ ] Filtres (toutes/terminées/en cours)
- [ ] Recherche de tâches
- [ ] Export CSV/PDF
- [ ] Mode dark
- [ ] API REST
- [ ] Application mobile (PWA)
- [ ] Notifications

## Contribution

Ce projet a été développé en binôme :

- **Backend Developer** : hassan azeroual
  - Configuration et connexion à la base de données
  - Implémentation du CRUD (Create, Read, Update, Delete)
  - Sécurité et validation des données

- **Frontend Developer** : 4lucard7
  - Interface utilisateur avec Bootstrap
  - Design responsive
  - Expérience utilisateur (UX/UI)

### Comment Contribuer

Les contributions sont les bienvenues ! Pour contribuer :

1. **Fork** le projet
2. Créez une **branche feature** : `git checkout -b feature/AmazingFeature`
3. **Committez** vos changements : `git commit -m 'Add some AmazingFeature'`
4. **Pushez** vers la branche : `git push origin feature/AmazingFeature`
5. Ouvrez une **Pull Request**

## Changelog

### Version 1.0.0 (02 Nov 2025)

- Première version stable
- CRUD complet fonctionnel
- Interface Bootstrap responsive
- Sécurité implémentée (SQL injection, XSS)
- Support mobile/tablette/desktop

## License

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

```
MIT License

Copyright (c) 2025 hassan azeroual & 4lucard7

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

## Support

Pour toute question ou problème :

- Email : mohamedmaftouh0@gmail.com

## 🙏 Remerciements

- **OFPPT** - Office de la Formation Professionnelle et de la Promotion du Travail
- **Module M202** - Approche Agile
- **Bootstrap Team** - Pour le framework CSS
- **PHP Community** - Pour la documentation et les ressources

## Liens Utiles

- [Documentation PHP](https://www.php.net/manual/fr/)
- [Documentation MySQL](https://dev.mysql.com/doc/)
- [Documentation Bootstrap](https://getbootstrap.com/docs/5.3/)
- [Git Documentation](https://git-scm.com/doc)
- [XAMPP](https://www.apachefriends.org/)

---

**Développé by Hassan&Mohamed**

*Dernière mise à jour : 02 Novembre 2025*