<?php

namespace App\JsonApi\Proxies\Models;

use App\Models\File;
use LaravelJsonApi\Eloquent\Proxy;

class PublicFile extends Proxy
{

    /**
     * PublicFile constructor.
     *
     * @param File|null $user
     */
    public function __construct(?File $file)
    {
        parent::__construct($file ?: new File());
    }
}
