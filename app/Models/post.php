<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory; 

    protected $fillable = [
        'title',
        'content',
     //   'status',
        'user_id',
    ];

  
    public function user()
    {
        return $this->belongsTo(User::class);
    }

  
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }


    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

   
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

  
    public function getExcerptAttribute()
    {
        return \Str::limit($this->content, 150);
    }
}
