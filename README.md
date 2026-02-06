# API REST - Gestion de Magasins

API REST en PHP natif avec architecture hexagonale pour la gestion de magasins (CRUD).

## Architecture

```
├── .env                                 # Variables d'environnement
├── .env.example                         # Template
├── docker-compose.yml
├── docker/
│   ├── nginx/default.conf               # Config Nginx
│   └── php/Dockerfile                   # Image PHP-FPM
├── database/
│   └── schema.sql                       # Schéma + données de test
└── src/
    ├── Domain/                          # Couche Domaine
    │   ├── Entity/Shop.php              # Entité métier
    │   ├── Port/ShopRepositoryInterface.php
    │   └── Exception/
    ├── Application/UseCase/             # Cas d'utilisation
    │   ├── CreateShop.php
    │   ├── GetShop.php
    │   ├── ListShops.php
    │   ├── UpdateShop.php
    │   └── DeleteShop.php
    └── Infrastructure/                  # Adaptateurs
        ├── Config/EnvLoader.php         # Chargeur .env
        ├── Persistence/MysqlShopRepository.php
        └── Http/
            ├── Router.php
            ├── Request.php
            ├── Response.php
            └── Controller/ShopController.php
```

## Prérequis

- Docker & Docker Compose

## Lancement

```bash
docker compose up -d
```

L'API est disponible sur `http://localhost:8080`.

La base MySQL est initialisée automatiquement avec des données de test.

### Arrêter les services

```bash
docker compose down
```

### Réinitialiser les données

```bash
docker compose down -v && docker compose up -d
```

## Stack technique

| Service | Image        | Port exposé |
|---------|--------------|-------------|
| nginx   | nginx:alpine | 8080        |
| php     | php:8.2-fpm  | -           |
| mysql   | mysql:8.0    | 3336        |

## Endpoints

| Méthode  | URL                | Description          |
|----------|--------------------|----------------------|
| `GET`    | `/api/shops`       | Lister les magasins  |
| `GET`    | `/api/shops/{id}`  | Voir un magasin      |
| `POST`   | `/api/shops`       | Créer un magasin     |
| `PATCH`  | `/api/shops/{id}`  | Modifier un magasin  |
| `DELETE` | `/api/shops/{id}`  | Supprimer un magasin |

## Champs

| Champ       | Type   | Requis | Description    |
|-------------|--------|--------|----------------|
| `name`      | string | oui    | Nom du magasin |
| `address`   | string | oui    | Adresse        |
| `city`      | string | oui    | Ville          |
| `zip_code`  | string | oui    | Code postal    |
| `phone`     | string | non    | Téléphone      |
| `email`     | string | non    | Email (valide) |
| `latitude`  | float  | non    | Latitude       |
| `longitude` | float  | non    | Longitude      |

## Exemples curl

### Créer un magasin

```bash
curl -X POST http://localhost:8080/api/shops \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Ma Boutique",
    "address": "10 rue de la Paix",
    "city": "Paris",
    "zip_code": "75002",
    "phone": "0142000000",
    "email": "contact@maboutique.fr",
    "latitude": 48.8698,
    "longitude": 2.3311
  }'
```

### Lister les magasins

```bash
curl http://localhost:8080/api/shops
```

### Filtrer par ville

```bash
curl "http://localhost:8080/api/shops?city=Paris"
```

### Trier par nom (descendant)

```bash
curl "http://localhost:8080/api/shops?sort_by=name&sort_order=DESC"
```

### Filtrer et trier

```bash
curl "http://localhost:8080/api/shops?city=Paris&sort_by=name&sort_order=ASC"
```

### Voir un magasin

```bash
curl http://localhost:8080/api/shops/1
```

### Modifier un magasin

```bash
curl -X PATCH http://localhost:8080/api/shops/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "Nouveau Nom"}'
```

### Supprimer un magasin

```bash
curl -X DELETE http://localhost:8080/api/shops/1
```

## Filtres (query params)

| Paramètre  | Description                    |
|------------|--------------------------------|
| `name`     | Recherche partielle sur le nom |
| `address`  | Recherche partielle            |
| `city`     | Recherche partielle            |
| `zip_code` | Recherche partielle            |
| `phone`    | Recherche partielle            |
| `email`    | Recherche partielle            |

## Tri (query params)

| Paramètre    | Valeurs possibles                                            |
|--------------|--------------------------------------------------------------|
| `sort_by`    | `id`, `name`, `city`, `zip_code`, `created_at`, `updated_at` |
| `sort_order` | `ASC` (défaut), `DESC`                                       |

## Configuration (.env)

```env
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=shops_db
DB_USERNAME=root
DB_PASSWORD=root
```

Les variables d'environnement sont chargées depuis `.env` via `EnvLoader`.
