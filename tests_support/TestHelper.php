<?php

namespace Test\Lucinda\MVC\Support;

/**
 * Owns private files and subprocess helpers used by the package dispatch tests
 */
final class TestHelper
{
    /**
     * Executes a separate PHP process and captures its output for assertions
     *
     * @return array{status:int, output:string} Ordered values assembled by this
     * test helper
     * @param string $code PHP source executed in the isolated test subprocess
     */
    public static function runPhp(string $code): array
    {
        $file = tempnam(sys_get_temp_dir(), "mvc_test_");
        file_put_contents(
            $file,
            "<?php\nrequire " . var_export(
                (new \Test\Lucinda\UnitTest\Support\AutoloadLocator(__DIR__))->getPath(),
                true
            ) . ";\n" . $code
        );

        exec(
            PHP_BINARY . " " . escapeshellarg($file) . " 2>&1",
            $output,
            $status
        );
        unlink($file);

        return [
            "status" => $status,
            "output" => implode("\n", $output)
        ];
    }

    /**
     * Creates a private file containing the supplied fixture text
     *
     * @param string $contents Contents accumulated or decoded by this component
     * @param string $extension Extension appended to the temporary fixture file
     * @return string Resolved create temp file produced by this test helper
     */
    public static function createTempFile(
        string $contents,
        string $extension = "txt"
    ): string {
        $file = tempnam(sys_get_temp_dir(), "mvc_file_");
        if ($extension !== "tmp") {
            $target = $file . "." . $extension;
            rename($file, $target);
            $file = $target;
        }
        file_put_contents($file, $contents);
        return $file;
    }
}
