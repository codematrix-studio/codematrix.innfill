<?php

namespace Core\Service\Api;

class DtoResponse
{

    public $status;
    public $result;
    public $code = 200;
    public $message = null;

    public function __construct(
        bool $status,
        $result,
        int $code = 200,
        ?string $message = null
    ) {
        $this->status = $status;
        $this->result = $result;
        $this->code = $code;
        $this->message = $message;
    }
}
