<?php

$a = "hello\0world";

?>
-----
<?php

$a = "hello" . chr(0) . "world";

?>
