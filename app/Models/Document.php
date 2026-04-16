<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Document extends Model implements Auditable
{
    use HasFactory, SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'document_reference_code',
        'document_type_id',
        'document_sub_type_id',
        'document_title',
        'specify_attachments',
        'note',
        'document_route_id', // Updated
        'office_id', // New
        'created_by',
        'deleted_by',
        'extremely_urgent_id',
        'expected_completion_date',
    ];

    public function document_type()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function office() // New relationship
    {
        return $this->belongsTo(Office::class);
    }

    public function documentRoute() // New relationship
    {
        return $this->belongsTo(DocumentRoute::class);
    }

    public function document_sub_type()
    {
        return $this->belongsTo(DocumentSubType::class);
    }

    public function user_created()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user_updated()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logs()
    {
        return $this->hasMany(DocumentLog::class);
    }

    public function latestLog()
    {
        return $this->hasOne(DocumentLog::class)->latestOfMany();
    }

    public function latestActiveLog()
    {
        return $this->hasOne(DocumentLog::class)->where('status_type_id', 1)->latestOfMany();
    }

    public function getCurrentLocationAttribute()
    {
        $log = $this->latestActiveLog ?? $this->latestLog;

        if ($log) {
            if ($log->toDocumentRoute) {
                return $log->toDocumentRoute->route_name;
            }
            return $log->fromDocumentRoute->route_name;
        }

        return 'N/A';
    }

    public function getStatusAttribute()
    {
        if ($this->latestLog) {
            if ($this->latestLog->action_id == 3) {
                return 'Completed';
            }

            if ($this->latestLog->action_id == 2) {
                return 'Cancelled';
            }

            if (auth()->check()) {
                $user = auth()->user();
                $userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)->pluck('document_route_id')->toArray();
                if ($this->latestActiveLog && in_array($this->latestActiveLog->to_id, $userDocumentRoutes)) { // Updated
                    return 'Pending';
                }
            } else {
                // Public view logic
                if ($this->latestActiveLog && $this->latestActiveLog->action_id == 1) {
                    return 'Pending';
                }
            }
        }

        // If none of the above, it's Ongoing
        return 'Ongoing';
    }

    public function isPendingReception()
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $activeLog = $this->latestActiveLog;
        $userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)->pluck('document_route_id')->toArray(); // New

        return $activeLog &&
               in_array($activeLog->to_id, $userDocumentRoutes) && // Updated
               is_null($activeLog->received_date);
    }

    public function isReadyForAction()
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $activeLog = $this->latestActiveLog;
        $userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)->pluck('document_route_id')->toArray(); // New

        return $activeLog &&
               in_array($activeLog->from_id, $userDocumentRoutes) && // Updated
               is_null($activeLog->action_id);
    }

    protected static function booted()
    {
        static::deleting(function ($document) {
            if ($document->isForceDeleting()) {
                $document->logs()->forceDelete();
            } else {
                $document->logs->each(function ($log) use ($document) {
                    $log->update(['deleted_by' => $document->deleted_by]);
                    $log->delete();
                });
            }
        });
    }
}
