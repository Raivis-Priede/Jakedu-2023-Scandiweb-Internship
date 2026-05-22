<?php
namespace Common;
class Response
{
    public function withMessage(string $message): self
    {
        $_SESSION["reponse"] = $message;
        return $this;
    }
    public function message(): ?string
    {
        $message = $_SESSION["reponse"] ?? null;
        unset($_SESSION["reponse"]);

        return $message;
    }
    public function redirect(string $url): void
    {
        header("location: ". $url);
    }

}