<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['lead_id', 'project_title','project_description'];

    public function lead()
    {
        return $this->belongsTo(User::class, 'lead_id','id');
    }
    public function assings()
    {
        return $this->hasMany(Assign::class);
    }
}
