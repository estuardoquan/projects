<?php

namespace App\JsonApi\Proxies\Models;

use App\Models\Post;
use LaravelJsonApi\Eloquent\Proxy;

class PublicPost extends Proxy
{

    /**
     * PublicPost constructor.
     *
     * @param Post|null $user
     */
    public function __construct(?Post $post)
    {
        parent::__construct($post ?: new Post());
    }
}
