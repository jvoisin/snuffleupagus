--TEST--
Maximum execution depth
--SKIPIF--
<?php if (!extension_loaded("snuffleupagus")) print "skip"; ?>
--INI--
sp.configuration_file={PWD}/config/max_execution_depth.ini
--FILE--
<?php
function f($n) { return $n > 0 ? f($n - 1) + 1 : 0; }
var_dump(f(5));
var_dump(f(20));
?>
--EXPECTF--
int(5)

Fatal error: [snuffleupagus][0.0.0.0][execute][drop] Maximum recursion limit reached. Script terminated. in %a/max_execution_depth.php on line %d
