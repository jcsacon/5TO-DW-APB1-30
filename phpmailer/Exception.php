<?php
namespace PHPMailer\PHPMailer;

class Exception extends \Exception
{
    /**
     * Devuelve el mensaje de error formateado
     * @return string
     */
    public function errorMessage()
    {
        return '<strong>' . htmlspecialchars($this->getMessage(), ENT_COMPAT | ENT_HTML401) . "</strong><br />\n";
    }
}
