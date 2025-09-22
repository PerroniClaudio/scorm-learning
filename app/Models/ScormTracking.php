<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScormTracking extends Model
{
    use HasFactory;

    protected $table = 'scorm_tracking';

    protected $fillable = [
        'user_id',
        'scorm_package_id',
        'sco_identifier',
        'element',
        'value',
        'timestamp',
        'session_id',
    ];

    protected function casts(): array
    {
        return [
            'timestamp' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this tracking record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the SCORM package for this tracking record.
     */
    public function scormPackage(): BelongsTo
    {
        return $this->belongsTo(ScormPackage::class);
    }

    /**
     * Get the latest tracking value for a specific element.
     */
    public static function getLatestValue(int $userId, int $scormPackageId, string $scoIdentifier, string $element): ?string
    {
        return static::where('user_id', $userId)
            ->where('scorm_package_id', $scormPackageId)
            ->where('sco_identifier', $scoIdentifier)
            ->where('element', $element)
            ->latest('timestamp')
            ->value('value');
    }

    /**
     * Set a tracking value for a user and SCORM package.
     */
    public static function setValue(int $userId, int $scormPackageId, string $scoIdentifier, string $element, ?string $value, ?string $sessionId = null): self
    {
        return static::create([
            'user_id' => $userId,
            'scorm_package_id' => $scormPackageId,
            'sco_identifier' => $scoIdentifier,
            'element' => $element,
            'value' => $value,
            'timestamp' => now(),
            'session_id' => $sessionId,
        ]);
    }
}
