<?php

namespace Infrastructure\Http;

class Request
{
    private string $method;
    private string $uri;
    private array $queryParams;
    private ?array $body;

    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $this->queryParams = $_GET;
        $this->body = json_decode(file_get_contents('php://input'), true);
    }

    public function getMethod(): string { return $this->method; }
    public function getUri(): string { return $this->uri; }
    public function getQueryParams(): array { return $this->queryParams; }
    public function getBody(): ?array { return $this->body; }
    public function getQueryParam(string $key, $default = null) { return $this->queryParams[$key] ?? $default; }
}
