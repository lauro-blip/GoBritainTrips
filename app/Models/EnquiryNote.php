<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryNote extends Model
{
    protected $guarded = [];

    public function author() { return $this->belongsTo(AdminUser::class, 'admin_user_id'); }
}
