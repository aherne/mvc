<?php
require __DIR__ . '/vendor/autoload.php';
try {
    new Lucinda\UnitTest\ConsoleController("tests_config/unit-tests.xml", "local");
} catch (Exception $e) {
    echo $e->getMessage();
}
