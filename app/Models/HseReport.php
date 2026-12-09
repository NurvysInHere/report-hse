<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HseReport extends Model
{
    protected $fillable = [
    'user_id',
    'email',
    'record_email',
    'location_type',
    'activity_type',
    'sub_activity_type',
    'activity_name',
    'activity_date',
    'area',
    'bod_1',
    'branch',
    'evidence_file',
    'insight',
];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'record_email' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}