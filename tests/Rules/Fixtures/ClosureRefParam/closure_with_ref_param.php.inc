<?php

$cb = function (&$name): void {
    $name .= ' test';
};
processCallback($cb);

