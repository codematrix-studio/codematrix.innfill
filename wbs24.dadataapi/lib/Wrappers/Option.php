<?php
namespace Wbs24\Dadataapi\Wrappers; 

class Option {
    public function get(...$args) {
        return \Bitrix\Main\Config\Option::get(...$args);
    }

    public function set(...$args) {
        return \Bitrix\Main\Config\Option::set(...$args);
    }
}
