<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id','site_id','leader','acknowledged_at','work_day','start_time','end_time'])]

class Assignment extends Model
{
    //
}
