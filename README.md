# Gestion Syndic - MVC Structure

Ce projet utilise une architecture MVC simple en PHP avec support RTL et responsive design.

## Structure des dossiers

- `controllers/` : Contrôleurs de l'application
- `models/` : Modèles pour la logique métier et l'accès aux données
- `views/` : Vues pour l'affichage
- `public/` : Point d'entrée public (index.php et assets)
  - `style/` : Feuilles de style CSS
- `config/` : Fichiers de configuration
- `lib/` : Bibliothèques et utilitaires

## Fonctionnalités

- Architecture MVC
- Design responsive pour mobile et desktop
- Support RTL (droite à gauche) pour langues arabes
- Formulaire de saisie de paiement avec validation
- Interface moderne utilisant Tailwind CSS

## Installation

1. Placer le dossier dans `c:\xampp\htdocs\`
2. Démarrer XAMPP
3. Accéder à `http://localhost/gestion_syndic/public/`

## Utilisation

- Page d'accueil : `http://localhost/gestion_syndic/public/`
- Saisie de paiement : `http://localhost/gestion_syndic/public/?url=payment/nouveau`
- Pour ajouter de nouveaux contrôleurs, créer une classe dans `controllers/` étendant `Controller`.
- Les vues sont chargées via `loadView()` dans les contrôleurs.