<?php

namespace Infrastructure\Http\Controller;

use Application\UseCase\CreateShop;
use Application\UseCase\DeleteShop;
use Application\UseCase\GetShop;
use Application\UseCase\ListShops;
use Application\UseCase\UpdateShop;
use Domain\Exception\ShopNotFoundException;
use Domain\Exception\ValidationException;
use Infrastructure\Http\Request;
use Infrastructure\Http\Response;

class ShopController
{
    private CreateShop $createShop;
    private GetShop $getShop;
    private ListShops $listShops;
    private UpdateShop $updateShop;
    private DeleteShop $deleteShop;

    public function __construct(
        CreateShop $createShop,
        GetShop $getShop,
        ListShops $listShops,
        UpdateShop $updateShop,
        DeleteShop $deleteShop
    ) {
        $this->createShop = $createShop;
        $this->getShop = $getShop;
        $this->listShops = $listShops;
        $this->updateShop = $updateShop;
        $this->deleteShop = $deleteShop;
    }

    public function index(Request $request): void
    {
        $filters = [];
        $filterableFields = ['name', 'address', 'city', 'zip_code', 'phone', 'email'];

        foreach ($filterableFields as $field) {
            $value = $request->getQueryParam($field);
            if ($value !== null) {
                $filters[$field] = $value;
            }
        }

        $sortBy = $request->getQueryParam('sort_by');
        $sortOrder = $request->getQueryParam('sort_order', 'ASC');

        $shops = $this->listShops->execute($filters, $sortBy, $sortOrder);

        Response::json([
            'data' => array_map(fn($shop) => $shop->toArray(), $shops),
            'count' => count($shops),
        ]);
    }

    public function show(Request $request, array $params): void
    {
        try {
            $shop = $this->getShop->execute((int) $params['id']);
            Response::json(['data' => $shop->toArray()]);
        } catch (ShopNotFoundException $e) {
            Response::error($e->getMessage(), 404);
        }
    }

    public function store(Request $request): void
    {
        $body = $request->getBody();

        if ($body === null) {
            Response::error('Invalid JSON body', 400);
            return;
        }

        try {
            $shop = $this->createShop->execute($body);
            Response::json(['data' => $shop->toArray()], 201);
        } catch (ValidationException $e) {
            Response::error($e->getMessage(), 422, $e->getErrors());
        }
    }

    public function update(Request $request, array $params): void
    {
        $body = $request->getBody();

        if ($body === null) {
            Response::error('Invalid JSON body', 400);
            return;
        }

        try {
            $shop = $this->updateShop->execute((int) $params['id'], $body);
            Response::json(['data' => $shop->toArray()]);
        } catch (ShopNotFoundException $e) {
            Response::error($e->getMessage(), 404);
        } catch (ValidationException $e) {
            Response::error($e->getMessage(), 422, $e->getErrors());
        }
    }

    public function destroy(Request $request, array $params): void
    {
        try {
            $this->deleteShop->execute((int) $params['id']);
            Response::json(['message' => 'Shop deleted successfully']);
        } catch (ShopNotFoundException $e) {
            Response::error($e->getMessage(), 404);
        }
    }
}
