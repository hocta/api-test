<?php

namespace Domain\Entity;

class Shop
{
    private ?int $id;
    private string $name;
    private string $address;
    private string $city;
    private string $zipCode;
    private ?string $phone;
    private ?string $email;
    private ?float $latitude;
    private ?float $longitude;
    private string $createdAt;
    private string $updatedAt;

    public function __construct(
        string $name,
        string $address,
        string $city,
        string $zipCode,
        ?string $phone = null,
        ?string $email = null,
        ?float $latitude = null,
        ?float $longitude = null,
        ?int $id = null,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->address = $address;
        $this->city = $city;
        $this->zipCode = $zipCode;
        $this->phone = $phone;
        $this->email = $email;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
        $this->updatedAt = $updatedAt ?? date('Y-m-d H:i:s');
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getAddress(): string { return $this->address; }
    public function getCity(): string { return $this->city; }
    public function getZipCode(): string { return $this->zipCode; }
    public function getPhone(): ?string { return $this->phone; }
    public function getEmail(): ?string { return $this->email; }
    public function getLatitude(): ?float { return $this->latitude; }
    public function getLongitude(): ?float { return $this->longitude; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getUpdatedAt(): string { return $this->updatedAt; }

    public function setName(string $name): void { $this->name = $name; }
    public function setAddress(string $address): void { $this->address = $address; }
    public function setCity(string $city): void { $this->city = $city; }
    public function setZipCode(string $zipCode): void { $this->zipCode = $zipCode; }
    public function setPhone(?string $phone): void { $this->phone = $phone; }
    public function setEmail(?string $email): void { $this->email = $email; }
    public function setLatitude(?float $latitude): void { $this->latitude = $latitude; }
    public function setLongitude(?float $longitude): void { $this->longitude = $longitude; }
    public function touchUpdatedAt(): void { $this->updatedAt = date('Y-m-d H:i:s'); }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city' => $this->city,
            'zip_code' => $this->zipCode,
            'phone' => $this->phone,
            'email' => $this->email,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    public static function getFilterableFields(): array
    {
        return ['name', 'address', 'city', 'zip_code', 'phone', 'email'];
    }

    public static function getSortableFields(): array
    {
        return ['id', 'name', 'city', 'zip_code', 'created_at', 'updated_at'];
    }
}
