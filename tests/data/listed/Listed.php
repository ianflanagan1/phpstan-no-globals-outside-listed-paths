<?php

namespace Fixture\Listed;

final class Listed
{
    use \Fixture\ReadsGlobals;

    public function reset(): void
    {
        global $db;
        $GLOBALS['db'] = null;
    }
}
