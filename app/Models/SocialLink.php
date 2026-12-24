<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use Concerns\Ordered;

    protected $guarded = ['id'];
}
