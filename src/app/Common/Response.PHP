<?php
namespace Common;
class Response
{
    public function withMessage(string $message): void
    {
        $_SESSION["reponse"] = $message;
    }
    public function message(): ?string
    {
        $message = $_SESSION["reponse"] ?? null;
        unset($_SESSION["reponse"]);

        return $message;
    }
}