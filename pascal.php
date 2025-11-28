<?php

// Jika pascal.php dipanggil dari web, kita siapkan $argv secara manual
if (!isset($argv) || !is_array($argv) || count($argv) < 2) {

    if (!isset($pascal_source_file)) {
        echo "ERROR: No Pascal source file provided.\n";
        return;
    }

    // Format argv palsu
    $argv = ["pascal.php", $pascal_source_file];
}

require "Lexer.php";
require "Parser.php";
require "Interpreter.php";
require "DotTranslator.php";

// =======================
//  MODE INTERPRETER
// =======================
$sourceFile = $argv[count($argv) - 1];

try {
    $code = file_get_contents($sourceFile);

    $lexer = new Lexer($code);
    $parser = new Parser($lexer);
    $interpreter = new Interpreter($parser);
    $interpreter->interpret();

    echo "Variables at end of execution:\n";
    echo "==============================\n";

    $length = 0;
    foreach ($interpreter->GLOBAL_SCOPE as $var => $val) {
        if (strlen($var) > $length) $length = strlen($var);
    }

    foreach ($interpreter->GLOBAL_SCOPE as $var => $val) {
        echo str_pad($var, $length, ' ', STR_PAD_LEFT) . " = $val\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
