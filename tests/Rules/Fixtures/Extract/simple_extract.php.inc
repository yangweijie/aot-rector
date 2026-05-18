<?php

$data = ['name' => 'Rango', 'year' => 2023];
extract($data);

?>
-----
<?php

$data = ['name' => 'Rango', 'year' => 2023];
 AOT: extract() is not supported. Manually assign variables.
$data;

?>
