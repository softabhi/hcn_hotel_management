<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;

class HousekeepingSupply extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];
}
