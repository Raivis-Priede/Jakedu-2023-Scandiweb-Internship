<?php
namespace Common;
class Template
{
    private Response $response;

    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    public function render(string $path, array $data = []): string
    {
        extract($data);

        ob_start();
        $response = $this->response;
        include  BASE_PATH . "/template/". $path;
        return ob_get_clean();
    }
}