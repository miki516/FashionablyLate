<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id','first_name','last_name','gender','email',
        'tel','address','building','detail'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFullNameAttribute(){ return "{$this->last_name} {$this->first_name}"; }

    public function getGenderLabelAttribute(){ return [1=>'男性',2=>'女性',3=>'その他'][$this->gender] ?? ''; }

    // 名前・メール検索
    public function scopeKeyword($query, $keyword)
    {
        if (empty($keyword)) return $query;

        $kw = str_replace(['　',' '], ' ', $keyword);
        $parts = array_filter(explode(' ', $kw));

        return $query->where(function ($q) use ($keyword, $parts) {
            $q->where('last_name', 'like', "%{$keyword}%")
              ->orWhere('first_name', 'like', "%{$keyword}%")
              ->orWhere('email', 'like', "%{$keyword}%");

            if (count($parts) >= 2) {
                [$ln, $fn] = $parts;
                $q->orWhere(function ($qq) use ($ln, $fn) {
                    $qq->where('last_name', 'like', "%{$ln}%")
                       ->where('first_name', 'like', "%{$fn}%");
                });
            }
        });
    }

    // 性別検索
    public function scopeGender($query, $gender)
    {
        if (in_array($gender, ['1','2','3'], true)) {
            return $query->where('gender', (int)$gender);
        }
        return $query;
    }

    // カテゴリ検索
    public function scopeCategory($query, $category_id)
    {
        if (!empty($category_id)) {
            return $query->where('category_id', (int)$category_id);
        }
        return $query;
    }

    // 日付検索
    public function scopeContactDate($query, $date)
    {
        if (!empty($date)) {
            return $query->whereDate('created_at', $date);
        }
        return $query;
    }
    
}
