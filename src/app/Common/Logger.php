<?php
namespace Common;
use Exception;

class  Logger
{
    public function saveException(Exception $exception): void
    {
        file_put_contents(BASE_PATH."/logs/exceptions.log",$this->trace($exception),FILE_APPEND);
    }
    public function trace(Exception $exception):string
    {
        return var_export((string) $exception,true);
    }
}