<?php

use Castor\Helper\PathHelper;

use function Castor\import;

// always load at least the task to sync infrastructure
import(PathHelper::getCastorVendorDir() . '/tapomix/castor-tasks/src/infra/sync.php');

// load the specific app file to add required tasks
$localFile = __DIR__ . '/castor.app.php';
if (file_exists($localFile)) {
    import($localFile);
}
