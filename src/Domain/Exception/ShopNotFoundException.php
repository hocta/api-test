<?php

namespace Domain\Exception;

class ShopNotFoundException extends \RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct("Shop with id {$id} not found");
    }
}
