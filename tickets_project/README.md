# Tickets Project (préparé)

Projet Symfony préparé pour GitHub. Déployez localement avec :

```bash
git clone https://github.com/eamagency31-dev/tickets_project.git
cd tickets_project
composer install
symfony server:start --document-root=public
```

Identifiants de test (fixtures):
- admin@example.com / adminpass

Notes:
- Le dossier `vendor/` n'est pas inclus. Exécutez `composer install` pour le recréer.
- La configuration utilise SQLite par défaut (fichier `var/data.db`).
