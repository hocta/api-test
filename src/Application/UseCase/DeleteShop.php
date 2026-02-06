<?php

namespace Application\UseCase;

use Domain\Exception\ShopNotFoundException;
use Domain\Port\ShopRepositoryInterface;

class DeleteShop
{
    private ShopRepositoryInterface $repository;

    public function __construct(ShopRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): void
    {
        $shop = $this->repository->findById($id);

        if ($shop === null) {
            throw new ShopNotFoundException($id);
        }

        $this->repository->delete($id);
    }
}
