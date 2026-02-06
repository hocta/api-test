<?php

namespace Application\UseCase;

use Domain\Entity\Shop;
use Domain\Exception\ShopNotFoundException;
use Domain\Exception\ValidationException;
use Domain\Port\ShopRepositoryInterface;

class UpdateShop
{
    private ShopRepositoryInterface $repository;

    public function __construct(ShopRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id, array $data): Shop
    {
        $shop = $this->repository->findById($id);

        if ($shop === null) {
            throw new ShopNotFoundException($id);
        }

        $this->validate($data);

        if (isset($data['name'])) $shop->setName($data['name']);
        if (isset($data['address'])) $shop->setAddress($data['address']);
        if (isset($data['city'])) $shop->setCity($data['city']);
        if (isset($data['zip_code'])) $shop->setZipCode($data['zip_code']);
        if (array_key_exists('phone', $data)) $shop->setPhone($data['phone']);
        if (array_key_exists('email', $data)) $shop->setEmail($data['email']);
        if (array_key_exists('latitude', $data)) $shop->setLatitude($data['latitude']);
        if (array_key_exists('longitude', $data)) $shop->setLongitude($data['longitude']);

        $shop->touchUpdatedAt();

        return $this->repository->update($shop);
    }

    private function validate(array $data): void
    {
        $errors = [];

        if (array_key_exists('name', $data) && empty($data['name'])) {
            $errors[] = 'name cannot be empty';
        }
        if (array_key_exists('address', $data) && empty($data['address'])) {
            $errors[] = 'address cannot be empty';
        }
        if (array_key_exists('city', $data) && empty($data['city'])) {
            $errors[] = 'city cannot be empty';
        }
        if (array_key_exists('zip_code', $data) && empty($data['zip_code'])) {
            $errors[] = 'zip_code cannot be empty';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'email is invalid';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
