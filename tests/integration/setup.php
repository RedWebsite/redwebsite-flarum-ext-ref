<?php

// This file is used to set up the environment for integration tests.
// You can include any necessary setup code here, such as initializing the application,
// loading configuration files, or setting up the database.

require __DIR__ . '/../../vendor/autoload.php';

// Set up the application environment
$app = require __DIR__ . '/../../bootstrap/app.php';

// Run any necessary migrations or setup tasks
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Additional setup code can be added here as needed.