<?php

declare(strict_types=1);

// Read by the core's `composer phpstan:plugins`. Paths are relative to this
// plugin; it is skipped when one of the siblings is not installed.
return [
    'paths' => ['ClienteForm.php', 'Init.php', 'model'],
    'siblings' => ['business_data', 'clientes_facturacion'],
];
