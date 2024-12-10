--TEST--
MongoDB\Driver\BulkWriteCommand::__construct()
--SKIPIF--
<?php require __DIR__ . "/../utils/basic-skipif.inc"; ?>
<?php // skip_if_not_live(); ?>
<?php // skip_if_server_version('<', '8.0'); ?>
<?php // skip_if_not_clean(); ?>
--FILE--
<?php

require_once __DIR__ . "/../utils/basic.inc";

// TODO: convert this to a functional test once BulkWriteCommand::execute() is implemented
// $manager = create_test_manager();

$bulk = new MongoDB\Driver\BulkWriteCommand();
$bulk->insertOne('db.coll', ['_id' => 1]);

var_dump($bulk);

?>
===DONE===
<?php exit(0); ?>
--EXPECTF--
object(MongoDB\Driver\BulkWriteCommand)#%d (%d) {
  ["bypassDocumentValidation"]=>
  NULL
  ["ordered"]=>
  bool(true)
  ["verboseResults"]=>
  bool(false)
  ["session"]=>
  NULL
  ["write_concern"]=>
  NULL
}
===DONE===
