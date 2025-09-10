<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
    use Sluggable, HasFactory;
    
    // protected $fillable = ['name', 'slug']; // atribut yang boleh diisi secara massal
    protected $guarded = ['id']; // atribut yang tidak boleh diisi secara massal

    public function sluggable(): array
    {
        return 
        [
            'slug' => 
            [
                'source' => 'name'
            ]
        ];
    }

    public function posts() 
    {
        return $this->hasMany(Post::class); // setiap kategori memiliki banyak post
    }

    public function getRouteKeyName()
    {
        return 'slug'; // agar route model binding pakai slug, bukan id
    }
}
