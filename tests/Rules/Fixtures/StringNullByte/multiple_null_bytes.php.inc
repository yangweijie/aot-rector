<?php

$a = "a\0b\0c";

?>
-----
<?php

$a = "a" . chr(0) . "b" . chr(0) . "c";

?>
