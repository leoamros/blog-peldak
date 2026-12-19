<?php

function load(): string
{
    try {
        return 'try';
    } finally {
        return 'finally';
    }
}

var_dump(load());
var_dump(is_double(1.5));
