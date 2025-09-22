<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScormPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'version',
        'identifier',
        'entry_point',
        'file_path',
        'extracted_path',
        'manifest_data',
        'sco_data',
        'status',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'manifest_data' => 'array',
            'sco_data' => 'array',
        ];
    }

    /**
     * Get the course that owns this SCORM package.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the tracking data for this SCORM package.
     */
    public function trackingData(): HasMany
    {
        return $this->hasMany(ScormTracking::class);
    }

    /**
     * Check if the package is ready to be used.
     */
    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    /**
     * Check if the package has an error.
     */
    public function hasError(): bool
    {
        return $this->status === 'error';
    }

    /**
     * Get the launch URL for this SCORM package.
     */
    public function getLaunchUrl(): string
    {
        if (! $this->isReady() || ! $this->entry_point) {
            return '';
        }

        return url('scorm/packages/'.$this->id.'/launch');
    }
}
