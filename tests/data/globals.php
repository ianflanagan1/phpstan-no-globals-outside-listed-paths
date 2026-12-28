<?php

namespace Fixture;

trait ReadsGlobals
{
    public function read(): void
    {
        global $db;
        $db = $GLOBALS['db'];
        $GLOBALS['db'] = $db;
        $name = 'db';
        $$name = 1;
    }
}
