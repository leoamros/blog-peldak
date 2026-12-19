<?php

var_dump(SortDirection::Descending, (new ReflectionEnum(SortDirection::class))->isBacked());
