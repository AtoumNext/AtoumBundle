<?php

/*
 * This is the project's atoum configuration file, read by vendor/bin/atoum.
 * You can find more information about atoum configuration at:
 * https://github.com/AtoumNext/atoum
 */

use atoum\atoum;

/**
 * @var atoum\scripts\runner $script
 * @var atoum\runner         $runner
 */

// Tests run in child processes: boot them in the "test" environment (.env.test).
putenv('APP_ENV=test');

// tests/bootstrap.php loads the .env files; fall back to the autoloader without it.
$script->bootstrapFile(is_file(__DIR__.'/tests/bootstrap.php') ? __DIR__.'/tests/bootstrap.php' : __DIR__.'/vendor/autoload.php');

// CLI report
$script->addDefaultReport();

// Test directories (adjust as needed)
$runner->addTestsFromDirectory(__DIR__.'/tests/Units');

// Code coverage report (HTML)
if ('true' === getenv('GENERATE_COVERAGE')) {
    $coverageField = new atoum\report\fields\runner\coverage\html('atoum', __DIR__.'/var/coverage');
    $coverageReport = new atoum\reports\coverage\html();
    $coverageReport->addField($coverageField);
    $runner->addReport($coverageReport);
}
