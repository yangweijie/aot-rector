<?php

$key1 = 'a';
$key2 = 'b';
$$key1 = 1;
$$key2 = 2;

?>
-----
<?php

$key1 = 'a';
$key2 = 'b';
$_dyn_vars[$key1] = 1;
$_dyn_vars[$key2] = 2;

?>
