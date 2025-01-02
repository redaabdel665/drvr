<?php

/**
 * @generate-class-entries static
 * @generate-function-entries static
 */

namespace MongoDB\Driver\Exception;

class BulkWriteCommandException extends ServerException
{
    /** @var \MongoDB\Driver\BulkWriteCommandResult */
    protected $bulkWriteCommandResult;

    final public function getBulkWriteCommandResult(): \MongoDB\Driver\BulkWriteCommandResult {}
}
