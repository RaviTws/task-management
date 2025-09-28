<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;


    protected $fillable = [
        'creator_id',
        'assignee_id',
        'title',
        'description',
        'priority',
        'deadline',
        'status'
    ];


    protected $casts = [
        'deadline' => 'datetime',
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }


    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }


    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
