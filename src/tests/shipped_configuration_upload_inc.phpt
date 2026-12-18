--TEST--
Shipped configuration - move_uploaded_file() to a .inc destination is blocked
--SKIPIF--
<?php if (!extension_loaded("snuffleupagus")) print "skip"; ?>
--INI--
sp.configuration_file={PWD}/../../config/default.rules
--FILE--
<?php
move_uploaded_file("/tmp/source", "/var/www/html/shell.inc");
echo "NOT-BLOCKED\n";
?>
--EXPECTF--
Fatal error: [snuffleupagus][0.0.0.0][disabled_function][drop] Aborted execution on call of the function 'move_uploaded_file'%a
