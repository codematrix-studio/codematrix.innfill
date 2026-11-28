<?php

namespace Skyweb24\DaData\Response;

class Response {
    public final static function toArray($objects): array
    {
        foreach($objects as $object) {
            $array[] = (array) $object;
        }
        return $array ?? [];
    }
}