<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;


    protected $fillable = ['task_id', 'original_name', 'path', 'mime', 'size', 'uploaded_by'];


    public function task()
    {
        return $this->belongsTo(Task::class);
    }


    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
