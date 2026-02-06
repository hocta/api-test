<?php

namespace Application\UseCase;

use Domain\Entity\Shop;
use Domain\Exception\ValidationException;
use Domain\Port\ShopRepositoryInterface;

class CreateShop
{
    private ShopRepositoryInterface $repository;

    public function __construct(ShopRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $data): Shop
    {
        $this->validate($data);

        $shop = new Shop(
            name: $data['name'],
            address: $data['address'],
            city: $data['city'],
            zipCode: $data['zip_code'],
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            latitude: isset($data['latitude']) ? (float) $data['latitude'] : null,
            longitude: isset($data['longitude']) ? (float) $data['longitude'] : null,
        );

        return $this->repository->save($shop);
    }

    private function validate(array $data): void
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'name is required';
        }
        if (empty($data['address'])) {
            $errors[] = 'address is required';
        }
        if (empty($data['city'])) {
            $errors[] = 'city is required';
        }
        if (empty($data['zip_code'])) {
            $errors[] = 'zip_code is required';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'email is invalid';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
