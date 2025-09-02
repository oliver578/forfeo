<?php

namespace App\Models;

use Laravel\Jetstream\Membership as JetstreamMembership;

class Member extends JetstreamMembership
{
    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;
}
