<?php

namespace Application\UseCase;

use Domain\Entity\Shop;
use Domain\Port\ShopRepositoryInterface;

class ListShops
{
    private ShopRepositoryInterface $repository;

    public function __construct(ShopRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return Shop[]
     */
    public function execute(array $filters = [], ?string $sortBy = null, string $sortOrder = 'ASC'): array
    {
        $allowedFilters = Shop::getFilterableFields();
        $sanitizedFilters = array_intersect_key($filters, array_flip($allowedFilters));

        if ($sortBy !== null && !in_array($sortBy, Shop::getSortableFields(), true)) {
            $sortBy = null;
        }

        $sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';

        return $this->repository->findAll($sanitizedFilters, $sortBy, $sortOrder);
    }
}
