# 1. Vision & objectifs

Plateforme e-commerce / marketplace inspirée de **ANKA** permettant :

* La **vente de vêtements et autres produits** (mode, beauté, maison & art, etc.).
* Le **paiement en ligne via FedaPay** (XOF comme devise principale).
* Une **expérience utilisateur moderne, esthétique, immersive** (design plus qualitatif que l’existant).
* Un **back-office / dashboard simple et clair** pour :

  * les administrateurs,
  * les vendeurs (si mode marketplace),
  * et les clients (suivi des commandes).

---

# 2. Rôles & types d’utilisateurs

1. **Visiteur (non connecté)**

   * Parcourir le catalogue
   * Utiliser recherche & filtres
   * Gérer un panier temporaire
   * Créer un compte / se connecter

2. **Client (acheteur)**

   * Tout ce qu’un visiteur peut faire
   * Passer des commandes & payer en ligne
   * Suivre ses commandes
   * Gérer son profil & ses adresses
   * Gérer sa liste de favoris / wishlist
   * Laisser des avis & notes sur les produits

3. **Vendeur (option marketplace)**

   * Gérer sa boutique (nom, logo, description, pays, réseaux sociaux)
   * Créer / modifier / désactiver ses produits
   * Gérer stocks & variations
   * Voir les commandes qui concernent ses produits
   * Mettre à jour statuts de préparation / expédition
   * Consulter statistiques (ventes, produits les plus vendus, etc.)

4. **Administrateur**

   * Gestion globale de la plateforme :

     * Utilisateurs & vendeurs
     * Catégories & attributs produits
     * Paramètres FedaPay & paiements
     * Commissions marketplace (si besoin)
     * Gestion des contenus (bannières, pages CMS, etc.)
   * Accès à un **dashboard analytique global**.

---

# 3. Stack technique (imposée)

* **Backend** : Laravel (version récente, ex. 10/11)
* **Frontend** : Vue.js 3 + TypeScript (SPA ou Inertia selon ton template)
* **Base de données** : MySQL ou PostgreSQL
* **Auth** : Laravel Breeze / Fortify / Sanctum (token pour API)
* **Paiement** : **FedaPay** unique provider
* **File storage** : disque local + S3-compatible possible
* **Email** : provider SMTP / Mailgun / SendGrid
* **Job queue** : Laravel Queues (Redis ou database) pour :

  * e-mails (panier abandonné, confirmation, etc.),
  * tâches cron (détection paniers abandonnés).

---

# 4. Modules & fonctionnalités

## 4.1. Catalogue produits

### Fonctionnalités

* Page d’accueil :

  * Bannières hero (slider) administrables
  * Mise en avant de **catégories principales** (Femme, Homme, Enfants, Chaussures, Maison & Art, Beauté, etc.)
  * Sélections : “Nouveautés”, “Promotions”, “Meilleures ventes”, “Suggestions pour vous”
* Page liste produits par :

  * Catégorie
  * Collection
  * Vendeur
  * Recherche texte

### Filtres avancés

* Prix (slider min / max)
* Catégorie / sous-catégorie
* Taille (S, M, L, XL…)
* Couleur (chips / tags)
* Marque ou vendeur
* Pays d’expédition
* Disponibilité (en stock uniquement)
* Tri :

  * Prix croissant / décroissant
  * Nouveautés
  * Meilleures ventes
  * Mieux notés

### Page produit

* Galerie images (zoom, slider, fullscreen)
* Nom, prix, promo éventuelle, devise (XOF)
* Variantes :

  * taille, couleur, autres attributs
* Stock disponible & message (ex : “plus que 3 en stock”)
* Bouton “Ajouter au panier”
* Bouton “Ajouter à ma wishlist”
* Infos vendeur (nom, pays, lien vers la boutique)
* Détails & caractéristiques produits
* Section **Avis & notes**
* Section **Produits recommandés**

---

## 4.2. Gestion d’utilisateurs

* Création de compte :

  * email + mot de passe
  * nom / prénom (optionnel à l’inscription, obligatoire au checkout)
* Connexion / déconnexion
* Mot de passe oublié / reset
* Profil client :

  * infos perso
  * téléphone
  * pays
  * préférences (langue FR/EN, newsletter)
* Gestion des adresses :

  * création / édition / suppression
  * adresse par défaut

---

## 4.3. Panier & wishlist

### Panier

* Panier persistant :

  * stocké côté DB (lié au user ou à un token de session)
* Ajout / modification / suppression d’articles
* Mise à jour des quantités
* Affichage :

  * sous-total
  * frais de livraison estimés (optionnel)
  * total

### Wishlist

* Ajouter / retirer un produit de la wishlist
* Page “Mes favoris”
* Produits wishlist ne bloquent pas le stock.

---

## 4.4. Tunnel de commande (Checkout)

### Étapes

1. **Récap panier + choix adresse**

   * Si pas connecté → demander connexion ou création compte
   * Choix d’une adresse existante ou ajout d’une nouvelle

2. **Livraison**

   * Choix mode de livraison (selon config plateforme ou vendeur)
   * Affichage coût / délai estimé

3. **Résumé commande**

   * Récap des produits, quantités, total
   * Affirmation des conditions générales (case à cocher)

4. **Paiement via FedaPay**

   * Génération d’une transaction FedaPay avec :

     * montant
     * devise
     * description
     * callback URL (webhook)
   * Redirection / affichage widget FedaPay
   * Retour vers le site avec statut (success / failed)

### États internes

* Commande créée en statut `PENDING_PAYMENT`
* Après confirmation FedaPay (webhook sécurisé) :

  * `PAID` si succès
  * `CANCELED` ou `FAILED` si échec
* Mise à jour du stock au moment du paiement **confirmé**.

---

## 4.5. Suivi de commande en temps réel

* Statuts possibles :

  * `PENDING_PAYMENT`
  * `PAID`
  * `PROCESSING` (en préparation)
  * `SHIPPED` (expédiée)
  * `DELIVERED`
  * `CANCELED`
  * `REFUNDED`
* Timeline visible côté client :

  * date + label de chaque changement de statut
* Numéro de suivi (tracking) + lien (optionnel, selon transporteur)
* Notifications email à chaque changement majeur de statut.

---

## 4.6. Gestion de stock en temps réel

* Stock géré au niveau de la **variation** (taille, couleur) ou du produit simple.
* Champs :

  * `stock` disponible
  * `low_stock_threshold` (pour alertes)
* Règles :

  * Vérification stock avant confirmation commande
  * Si stock insuffisant → message d’erreur
  * Décrément du stock après paiement validé
* Dashboard vendeur :

  * liste des produits avec stock
  * filtre “stock faible”

---

## 4.7. Avis & notation

* Un client peut laisser un avis si :

  * il a une commande livrée contenant ce produit,
  * il n’a pas déjà noté ce produit pour cette commande.
* Avis = note (1–5 étoiles) + texte (optionnel) + date
* Moyenne des notes affichée + nombre d’avis
* Modération admin :

  * possibilité de masquer / supprimer un avis
  * option de signalement d’un avis par les utilisateurs.

---

## 4.8. Produits recommandés

3 sources minimum :

1. **Similaires** :

   * même catégorie
   * même vendeur
2. **Populaires** :

   * produits les plus vendus dans la catégorie
3. **Récents consultations** (pour ce client) :

   * historique local / DB

Affichage :

* Sur page produit : “Vous aimerez aussi…”
* Sur page panier : “Complétez votre look” / cross-selling.

---

## 4.9. Abandon de panier (e-mail de rappel)

* Paniers stockés en DB (table `carts`).
* Un panier est considéré **abandonné** si :

  * il contient au moins 1 article,
  * il est associé à un utilisateur avec email connu,
  * aucune commande n’a été créée,
  * pas d’activité depuis X minutes/heures (ex : 1h).
* Tâche cron (Laravel Scheduler) :

  * toutes les 30 minutes :

    * détecter paniers abandonnés
    * marquer `status = ABANDONED`
    * queue e-mail de rappel
* E-mail de rappel :

  * objet : “Vous avez oublié vos articles…”
  * contenu :

    * liste des produits
    * bouton “Récupérer mon panier”
  * possibilité de second mail + coupon de remise (optionnel, à paramétrer).

---

## 4.10. Back-office & dashboards

### Dashboard Admin

* Indicateurs :

  * chiffre d’affaires global
  * nombre de commandes
  * nombre de clients
  * top vendeurs
  * top produits
  * commandes en attente de traitement
* Menus :

  * Utilisateurs (liste, rôle, activation)
  * Vendeurs (validation / vérification)
  * Produits (modération, activation)
  * Catégories & attributs
  * Paramètres (FedaPay keys, commission, textes légaux, emails)
  * Contenus :

    * bannières d’accueil
    * pages CMS (À propos, CGV, Politique de confidentialité, etc.)
  * Avis (modération)

### Dashboard Vendeur

* Vue synthétique :

  * chiffre d’affaires vendeur
  * nombre de commandes
  * produits les plus vendus
* Gestion boutique :

  * nom, logo, bannière, description, pays, ville
* Gestion produits :

  * CRUD produit + variantes + images
  * activation / désactivation
* Gestion commandes :

  * commandes contenant ses produits
  * statut à mettre à jour : `PROCESSING`, `SHIPPED`, etc.
  * ajout numéro de suivi.

### Espace Client

* Mes commandes :

  * liste + détails + suivi
* Mes adresses
* Mes avis
* Ma wishlist
* Paramètres de compte

---

## 4.11. Intégration FedaPay (détails)

### Paramètres globaux

* Clés publiques & secrètes FedaPay **configurables dans l’admin**.
* Mode `sandbox` / `production` sélectionnable.

### Flow paiement

1. Création commande en base avec statut `PENDING_PAYMENT`.
2. Appel backend Laravel → création transaction FedaPay :

   * `amount`
   * `currency` = XOF
   * `customer` (email, nom, téléphone)
   * `callback_url` (notif serveur)
   * `return_url` (redirection client après paiement)
3. Front reçoit l’URL/checkout FedaPay :

   * redirection ou affichage du widget.
4. FedaPay appelle `callback_url` (webhook) :

   * Backend vérifie la signature
   * Met à jour l’état :

     * `payment_status = SUCCESS` → `status = PAID`
     * `payment_status = FAILED` → `status = CANCELED`
   * Décrément stock
   * Envoi e-mail confirmation commande
5. Client est redirigé sur `return_url` avec indication visible :

   * paiement réussi → page “Merci”
   * paiement échoué → page “Erreur de paiement” + bouton retenter.

---

# 5. Modèle de données (entités principales à implémenter)

*(Nommer les tables/colonnes comme tu veux, c’est une base pour Codex)*

* `users` (clients, vendeurs, admins)
* `roles` / `role_user` (ou système de rôles intégré)
* `vendors` (profil vendeur)
* `categories` (hiérarchie, parent_id)
* `products`
* `product_variants`
* `product_images`
* `attributes` / `attribute_values` (taille, couleur…)
* `product_attribute_values`
* `carts`
* `cart_items`
* `orders`
* `order_items`
* `order_status_histories`
* `addresses`
* `reviews`
* `wishlists` / `wishlist_items`
* `banners` (pour la home)
* `pages` (CMS)
* `settings` (FedaPay keys, paramètres globaux)
* `coupons` (optionnel mais conseillé)
* `notifications` (ou utilisation de la table Laravel standard)

---

# 6. API / Routes (Vue consommera ces endpoints)

Exemples d’API REST (prefix `/api`):

### Auth

* `POST /auth/register`
* `POST /auth/login`
* `POST /auth/logout`
* `GET /auth/me`

### Catalogue

* `GET /categories`
* `GET /products`
* `GET /products/{slug}`
* `GET /products/{id}/recommendations`
* `GET /vendors/{slug}`

### Panier

* `GET /cart`
* `POST /cart/items`
* `PATCH /cart/items/{id}`
* `DELETE /cart/items/{id}`

### Checkout & commandes

* `POST /checkout/create-order`
* `POST /checkout/fedapay/init` (retourne URL ou token)
* `POST /webhooks/fedapay` (webhook)
* `GET /orders`
* `GET /orders/{id}`

### Avis

* `POST /products/{id}/reviews`
* `GET /products/{id}/reviews`
* `DELETE /reviews/{id}` (admin)

### Wishlist

* `GET /wishlist`
* `POST /wishlist/{productId}`
* `DELETE /wishlist/{productId}`

### Admin (protégé rôle ADMIN)

* `GET /admin/dashboard/summary`
* `CRUD /admin/categories`
* `CRUD /admin/products`
* `CRUD /admin/vendors`
* `CRUD /admin/settings`
* `CRUD /admin/banners`
* `CRUD /admin/pages`

---

# 7. UI & design (consignes pour Codex / front)

* **Framework** : Vue 3 + Tailwind CSS (ou styles du template mais modernisés).
* Style général :

  * look **premium**, épuré, très visuel
  * beaucoup de place pour les photos produits
  * couleurs principales adaptables (config admin)
  * dark mode optionnel
* UX :

  * Navigation claire par catégories
  * Barre de recherche bien visible
  * Filtre latéral responsive sur mobile
  * Checkout très simple (moins de friction possible)
* **Dashboard** :

  * Layout en sidebar gauche + contenu principal
  * Cartes KPI (CA, commandes, clients, etc.)
  * Graphiques basiques (ventes par jour / mois)
  * Tables avec filtres & pagination

---

# 8. Non-fonctionnel

* **SEO friendly** : URLs propres, meta tags, titres dynamiques.
* **Performance** :

  * pagination côté serveur
  * mise en cache pour pages catalogue les plus consultées.
* **Sécurité** :

  * mot de passe hashé (bcrypt/argon2)
  * validation des inputs front & back
  * vérification signature FedaPay sur webhooks
* **Logs & monitoring** :

  * logs Laravel pour erreurs
  * journalisation des paiements.
