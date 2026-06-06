# PharmaDispo API

> Plateforme de localisation de pharmacies de garde et de disponibilité de médicaments à Lomé, Togo.

---

## Stack technique

- **Backend** : Laravel 12
- **Base de données** : PostgreSQL 18
- **Authentification** : Laravel Sanctum
- **Langage** : PHP 8.2

---

## Installation

```bash
# Cloner le projet
git clone https://github.com/AnaniZandor/pharmadispo.git
cd pharmadispo

# Installer les dépendances
composer install

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Configurer la base de données dans .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pharmadispo
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe

# Créer la base de données PostgreSQL
createdb pharmadispo

# Activer l'extension unaccent
psql -U postgres -d pharmadispo -c "CREATE EXTENSION IF NOT EXISTS unaccent;"

# Migrer et peupler la base
php artisan migrate:fresh --seed

# Lancer le serveur
php artisan serve
```

---

## Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@pharmadispo.tg | Admin@2024 |
| Pharmacien | pharmacien@pharmadispo.tg | Pharma@2024 |
| Utilisateur | user@pharmadispo.tg | User@2024 |

---

## API Reference

### URL de base
http://127.0.0.1:8000/api/v1
---

### Authentification

#### Inscription

POST /auth/register
**Body :**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```
**Réponse 201 :**
```json
{
    "success": true,
    "message": "Compte créé avec succès.",
    "data": {
        "user": { "id": "uuid", "name": "John Doe", "email": "john@example.com", "role": "user" },
        "token": "1|abc123..."
    }
}
```

---

#### Connexion
POST /auth/login
**Body :**
```json
{
    "email": "admin@pharmadispo.tg",
    "password": "Admin@2024"
}
```

---

#### Déconnexion
POST /auth/logout
Authorization: Bearer {token}
---

#### Profil connecté
GET /auth/me
Authorization: Bearer {token}
---

### Pharmacies (Public)

#### Liste des pharmacies
GET /pharmacies
**Paramètres optionnels :**
| Paramètre | Type | Description |
|-----------|------|-------------|
| district | string | Filtrer par quartier |
| city | string | Filtrer par ville |

---

#### Détail d'une pharmacie
GET /pharmacies/{id}
---

#### Pharmacies de garde aujourd'hui
GET /pharmacies/duty/today
---

#### Pharmacies à proximité
GET /pharmacies/nearby?latitude=6.1319&longitude=1.2228&radius=5
**Paramètres :**
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| latitude | float | ✅ | Latitude GPS |
| longitude | float | ✅ | Longitude GPS |
| radius | float | ❌ | Rayon en km (défaut: 5) |

---

### Médicaments (Public)

#### Liste des médicaments
GET /medicines
**Paramètres optionnels :**
| Paramètre | Type | Description |
|-----------|------|-------------|
| search | string | Recherche par nom ou DCI |
| form | string | tablet, capsule, syrup, injection, cream, drops, other |
| category | string | Slug de la catégorie |
| prescription | boolean | true ou false |

---

#### Détail d'un médicament
GET /medicines/{id}
---

#### Pharmacies où un médicament est disponible
GET /medicines/{id}/available
**Réponse :**
```json
{
    "success": true,
    "medicine": "Paracétamol 500mg",
    "count": 6,
    "data": [
        {
            "name": "Pharmacie Le Bon Samaritain BJV",
            "address": "Non loin de l'hôpital de Bè",
            "quantity": 25,
            "price_label": "500 FCFA",
            "on_duty_today": true
        }
    ]
}
```

---

### Pharmacien (Token requis)

#### Ma pharmacie
GET /pharmacy
Authorization: Bearer {token}
#### Modifier ma pharmacie
PUT /pharmacy
Authorization: Bearer {token}
#### Mon stock
GET /pharmacy/stock
Authorization: Bearer {token}
**Paramètres optionnels :**
| Paramètre | Description |
|-----------|-------------|
| available=true | Stock disponible uniquement |
| low_stock=true | Stock faible uniquement |

---

#### Ajouter un médicament au stock
POST /pharmacy/stock
Authorization: Bearer {token}
**Body :**
```json
{
    "medicine_id": "uuid",
    "quantity": 50,
    "unit_price": 500,
    "expiry_date": "2027-12-31"
}
```

---

#### Modifier un stock
PUT /pharmacy/stock/{id}
Authorization: Bearer {token}
---

#### Mes gardes planifiées
GET /pharmacy/schedules
Authorization: Bearer {token}
---

#### Soumettre une garde
POST /pharmacy/schedules
Authorization: Bearer {token}
**Body :**
```json
{
    "duty_date": "2026-06-20",
    "open_time": "08:00",
    "close_time": "22:00",
    "is_24h": false
}
```

---

#### Annuler une garde
DELETE /pharmacy/schedules/{id}
Authorization: Bearer {token}
---

### Admin (Token admin requis)

#### Liste toutes les pharmacies
GET /admin/pharmacies
Authorization: Bearer {token}
#### Vérifier / Dévérifier une pharmacie
PUT /admin/pharmacies/{id}/verify
Authorization: Bearer {token}
#### Créer un médicament
POST /admin/medicines
Authorization: Bearer {token}
#### Modifier un médicament
PUT /admin/medicines/{id}
Authorization: Bearer {token}

#### Gardes en attente de confirmation
GET /admin/schedules/pending
Authorization: Bearer {token}

#### Confirmer / Annuler une garde
PUT /admin/schedules/{id}/confirm
Authorization: Bearer {token}
---

## Codes de réponse HTTP

| Code | Signification |
|------|---------------|
| 200 | Succès |
| 201 | Créé avec succès |
| 401 | Non authentifié |
| 403 | Accès refusé |
| 404 | Ressource introuvable |
| 405 | Méthode non autorisée |
| 409 | Conflit (doublon) |
| 422 | Données invalides |
| 429 | Trop de requêtes |
| 500 | Erreur serveur |

---

## Structure du projet
app/
├── Http/
│   ├── Controllers/Api/V1/
│   │   ├── Auth/AuthController.php
│   │   ├── Admin/PharmacyAdminController.php
│   │   ├── Admin/ScheduleAdminController.php
│   │   ├── PharmacyController.php
│   │   ├── MedicineController.php
│   │   ├── StockController.php
│   │   └── ScheduleController.php
│   ├── Middleware/RoleMiddleware.php
│   ├── Requests/
│   │   ├── Auth/
│   │   ├── Pharmacy/
│   │   ├── Stock/
│   │   └── Schedule/
│   └── Resources/
├── Models/
│   ├── User.php
│   ├── Pharmacy.php
│   ├── Medicine.php
│   ├── MedicineCategory.php
│   ├── PharmacyStock.php
│   ├── OnDutySchedule.php
│   ├── DutyZone.php
│   ├── StockHistory.php
│   └── Notification.php
database/
├── migrations/
├── factories/
└── seeders/
routes/
└── api.php
---

## Auteur

**AJAVON Anani Zandor**
- GitHub : [@AnaniZandor](https://github.com/AnaniZandor)
- Email : ananizandor@gmail.com
- WhatsApp : +228 71 63 59 64

---

*PharmaDispo — Trouvez votre médicament, trouvez votre pharmacie de garde.*