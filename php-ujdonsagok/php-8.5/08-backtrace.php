<?php
set_time_limit(1);
function recurse(): void
{
    usleep(100000);
    recurse();
}
recurse();
