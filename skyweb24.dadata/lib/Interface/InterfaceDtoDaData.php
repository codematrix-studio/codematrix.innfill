<?php

namespace Skyweb24\DaData\Interface;

interface InterfaceDtoDaData
{
    public function getParams(): array;

    public function getDocumentation(): string;

    public function getFields(): array;

    public function getPrice(): string;

    public function getDescription(): string;
}