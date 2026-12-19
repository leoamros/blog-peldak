<?php

class Registry
{
    #[\Deprecated(message: 'használd a service containert', since: '2026-11')]
    public static function getInstance(): static
    {
        return new static();
    }
}

Registry::getInstance();
