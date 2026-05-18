<?php

foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'stop') {
            break 2;
        }
    }
}

?>
-----
<?php

foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'stop') {
             AOT: multi-level break(2) not supported. Use goto instead.
            break 2;
        }
    }
}

?>
