<?php

namespace App\Exceptions;

use Fanap\Platform\traits\Logger;
use Illuminate\Database\QueryException;
use InvalidArgumentException;
use PDOException;
use Throwable;

class DatabaseExceptionReporter
{
    use Logger;

    public static function reportIfDatabaseError(Throwable $exception): void
    {
        $dbEx = null;

        if ($exception instanceof QueryException || $exception instanceof PDOException) {
            $dbEx = $exception;
        } else {
            $prev = $exception;
            while ($prev = $prev->getPrevious()) {
                if ($prev instanceof QueryException || $prev instanceof PDOException) {
                    $dbEx = $prev;
                    break;
                }
            }
        }
        if (
            !$dbEx
            && $exception instanceof InvalidArgumentException
            && str_contains($exception->getMessage(), 'Database')
        ) {
            $dbEx = $exception;
        }

        if ($dbEx) {
            (new DatabaseExceptionReporter)->logExceptionDatabase($dbEx);
        }

    }

    private function setLogger($exception)
    {
        $this->logExceptionDatabase($exception);
    }
}
