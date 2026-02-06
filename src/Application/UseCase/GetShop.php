<?php

namespace Application\UseCase;

use Domain\Entity\Shop;
use Domain\Exception\ShopNotFoundException;
use Domain\Port\ShopRepositoryInterface;

class GetShop
{
    private ShopRepositoryInterface $repository;

    public function __construct(ShopRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): Shop
    {
        $shop = $this->repository->findById($id);

        if ($shop === null) {
            throw new ShopNotFoundException($id);
        }

        return $shop;
    }
}
