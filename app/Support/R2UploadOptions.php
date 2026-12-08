<?php

namespace App\Support;

use Aws\CommandInterface;

class R2UploadOptions
{
    public static function removeUnsupportedAcl(CommandInterface $command): void
    {
        unset($command['ACL']);
    }
}
