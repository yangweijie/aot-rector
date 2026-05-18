<?php

foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'skip') {
            continue 2;
        }
    }
}

?>
-----
<?php

foreach ($items as $item) {
    foreach ($sub as $s) {
        if ($s === 'skip') {
             AOT: multi-level continue(2) not supported. Use goto instead.
            continue 2;
        }
    }
}

?>
