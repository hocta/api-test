<?php

namespace Domain\Port;

use Domain\Entity\Shop;

interface ShopRepositoryInterface
{
    public function findById(int $id): ?Shop;

    /**
     * @param array<string, string> $filters  e.g. ['city' => 'Paris']
     * @param string|null           $sortBy   field name
     * @param string                $sortOrder 'ASC' or 'DESC'
     * @return Shop[]
     */
    public function findAll(array $filters = [], ?string $sortBy = null, string $sortOrder = 'ASC'): array;

    public function save(Shop $shop): Shop;

    public function update(Shop $shop): Shop;

    public function delete(int $id): bool;
}
