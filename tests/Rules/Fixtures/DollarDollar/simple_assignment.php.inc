<?php

$name = 'foo';
$$name = 'hello';

?>
-----
<?php

$name = 'foo';
$_dyn_vars[$name] = 'hello';

?>
