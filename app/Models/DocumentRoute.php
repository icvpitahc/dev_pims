<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentRoute extends Model
{
    use HasFactory;

    protected $fillable = ['office_id', 'document_route_name'];

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'document_tracking_roles', 'document_route_id', 'user_id');
    }

    public function getInitialsAttribute()
    {
        $name = $this->document_route_name;
        if ($name === 'N/A') {
            return 'N/A';
        }
        preg_match_all('/[A-Z]/', $name, $matches);
        return implode('', $matches[0]);
    }
}
