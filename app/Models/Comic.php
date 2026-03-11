<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comic extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'author_name',
        'status_story',
        'view_count',
        'category_id',
        'created_by_admin',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by_admin');
    }

   public function chapters()
{
    return $this->hasMany(Chapter::class)->orderBy('chapter_number', 'asc');
}
  }
