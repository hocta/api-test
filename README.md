# API REST - Gestion de Magasins

API REST en PHP natif avec architecture hexagonale pour la gestion de magasins (CRUD).

## Architecture

```
src/
  Domain/                          # Couche Domaine
    Entity/Shop.php                # Entite metier
    Port/ShopRepositoryInterface.php  # Port (interface)
    Exception/                     # Exceptions metier
  Application/UseCase/             # Cas d'utilisation
    CreateShop, GetShop, ListShops, UpdateShop, DeleteShop
  Infrastructure/                  # Adaptateurs
    Persistence/SqliteShopRepository.php  # Adaptateur BDD (SQLite)
    Http/                          # Adaptateur HTTP
      Router.php, Request.php, Response.php
      Controller/ShopController.php
```

## Prerequis

- PHP 8.1+ avec l'extension `pdo_sqlite`

## Lancement

```bash
cd public
php -S localhost:8000
```

L'API est disponible sur `http://localhost:8000`. La base SQLite est crée automatiquement au premier appel.

## Endpoints

| Methode  | URL                  | Description          |
|----------|----------------------|----------------------|
| `GET`    | `/api/shops`         | Lister les magasins  |
| `GET`    | `/api/shops/{id}`    | Voir un magasin      |
| `POST`   | `/api/shops`         | Créer un magasin     |
| `PATCH`  | `/api/shops/{id}`    | Modifier un magasin  |
| `DELETE` | `/api/shops/{id}`    | Supprimer un magasin |

## Champs

| Champ       | Type    | Requis | Description    |
|-------------|---------|--------|----------------|
| `name`      | string  | oui    | Nom du magasin |
| `address`   | string  | oui    | Adresse        |
| `city`      | string  | oui    | Ville          |
| `zip_code`  | string  | oui    | Code postal    |
| `phone`     | string  | non    | Téléphone      |
| `email`     | string  | non    | Email (valide) |
| `latitude`  | float   | non    | Latitude       |
| `longitude` | float   | non    | Longitude      |

## Exemples avec curl

### Creer un magasin

```bash
curl -X POST http://localhost:8000/api/shops \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Boulanger",
    "address": "Centre Commercial, 97 Avenue du Maréchal Foch, Carr Pompadour",
    "city": "Creteil",
    "zip_code": "9400",
    "phone": "0800303011",
    "email": "contact@boulanger.fr",
    "latitude": 48.78165826599641,
    "longitude": 2.4362008256858516
  }'
```

### Lister les magasins

```bash
curl http://localhost:8000/api/shops
```

### Filtrer par ville

```bash
curl "http://localhost:8000/api/shops?city=Paris"
```

### Trier par nom (descendant)

```bash
curl "http://localhost:8000/api/shops?sort_by=name&sort_order=DESC"
```

### Filtrer et trier combines

```bash
curl "http://localhost:8000/api/shops?city=Paris&sort_by=name&sort_order=ASC"
```

### Voir un magasin

```bash
curl http://localhost:8000/api/shops/1
```

### Modifier un magasin

```bash
curl -X PATCH http://localhost:8000/api/shops/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "Boulangerie du Centre - Renovee"}'
```

### Supprimer un magasin

```bash
curl -X DELETE http://localhost:8000/api/shops/1
```

## Filtres disponibles (query params)

`name`, `address`, `city`, `zip_code`, `phone`, `email` -- recherche partielle (LIKE)

## Tri (query params)

- `sort_by` : `id`, `name`, `city`, `zip_code`, `created_at`, `updated_at`
- `sort_order` : `ASC` (defaut) ou `DESC`
