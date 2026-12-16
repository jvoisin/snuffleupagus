--TEST--
Disable functions on a function PHP can call frameless
--SKIPIF--
<?php if (!extension_loaded("snuffleupagus")) print "skip"; ?>
--INI--
sp.configuration_file={PWD}/config/config_disabled_functions_frameless.ini
--FILE--
<?php
function f($haystack, $needle) { return strpos($haystack, $needle); }
var_dump(f("an evil string", "string"));
var_dump(f("an evil string", "evil"));
echo "not dropped\n";
?>
--EXPECTF--
int(8)

Fatal error: [snuffleupagus][0.0.0.0][disabled_function][drop] Aborted execution on call of the function 'strpos', because its argument '$needle' content (evil) matched a rule in %a/disabled_functions_frameless.php on line 2
