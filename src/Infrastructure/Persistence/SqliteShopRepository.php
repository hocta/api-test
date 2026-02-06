<?php

namespace Infrastructure\Persistence;

use Domain\Entity\Shop;
use Domain\Port\ShopRepositoryInterface;

class SqliteShopRepository implements ShopRepositoryInterface
{
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?Shop
    {
        $stmt = $this->pdo->prepare('SELECT * FROM shops WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findAll(array $filters = [], ?string $sortBy = null, string $sortOrder = 'ASC'): array
    {
        $sql = 'SELECT * FROM shops';
        $params = [];

        if (!empty($filters)) {
            $conditions = [];
            foreach ($filters as $field => $value) {
                $conditions[] = "{$field} LIKE :{$field}";
                $params[$field] = "%{$value}%";
            }
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        if ($sortBy !== null) {
            $sql .= " ORDER BY {$sortBy} {$sortOrder}";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->hydrate($row), $rows);
    }

    public function save(Shop $shop): Shop
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO shops (name, address, city, zip_code, phone, email, latitude, longitude, created_at, updated_at)
             VALUES (:name, :address, :city, :zip_code, :phone, :email, :latitude, :longitude, :created_at, :updated_at)'
        );

        $stmt->execute([
            'name' => $shop->getName(),
            'address' => $shop->getAddress(),
            'city' => $shop->getCity(),
            'zip_code' => $shop->getZipCode(),
            'phone' => $shop->getPhone(),
            'email' => $shop->getEmail(),
            'latitude' => $shop->getLatitude(),
            'longitude' => $shop->getLongitude(),
            'created_at' => $shop->getCreatedAt(),
            'updated_at' => $shop->getUpdatedAt(),
        ]);

        $id = (int) $this->pdo->lastInsertId();

        return $this->findById($id);
    }

    public function update(Shop $shop): Shop
    {
        $stmt = $this->pdo->prepare(
            'UPDATE shops SET name = :name, address = :address, city = :city, zip_code = :zip_code,
             phone = :phone, email = :email, latitude = :latitude, longitude = :longitude, updated_at = :updated_at
             WHERE id = :id'
        );

        $stmt->execute([
            'id' => $shop->getId(),
            'name' => $shop->getName(),
            'address' => $shop->getAddress(),
            'city' => $shop->getCity(),
            'zip_code' => $shop->getZipCode(),
            'phone' => $shop->getPhone(),
            'email' => $shop->getEmail(),
            'latitude' => $shop->getLatitude(),
            'longitude' => $shop->getLongitude(),
            'updated_at' => $shop->getUpdatedAt(),
        ]);

        return $this->findById($shop->getId());
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM shops WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function hydrate(array $row): Shop
    {
        return new Shop(
            name: $row['name'],
            address: $row['address'],
            city: $row['city'],
            zipCode: $row['zip_code'],
            phone: $row['phone'],
            email: $row['email'],
            latitude: $row['latitude'] !== null ? (float) $row['latitude'] : null,
            longitude: $row['longitude'] !== null ? (float) $row['longitude'] : null,
            id: (int) $row['id'],
            createdAt: $row['created_at'],
            updatedAt: $row['updated_at'],
        );
    }
}
