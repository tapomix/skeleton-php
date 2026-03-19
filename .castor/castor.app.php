<?php

use Castor\Helper\PathHelper;

use function Castor\import;

// local import (avoids changing workingDirectory unlike remote import)
import(PathHelper::getCastorVendorDir() . '/tapomix/castor-tasks/presets/all.php');

// define real app environment file location
define('TAPOMIX_APP_ENV_FILE', '.env'); // default: .env.docker
