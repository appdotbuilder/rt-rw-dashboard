<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\CorrespondenceLetter
 *
 * @property int $id
 * @property string $letter_type
 * @property string $letter_number
 * @property int $resident_id
 * @property string|null $recipient
 * @property string $purpose
 * @property \Illuminate\Support\Carbon $issue_date
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property array|null $additional_data
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Resident $resident
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter query()
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereAdditionalData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereIssueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereLetterNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereLetterType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereRecipient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereResidentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter whereValidUntil($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorrespondenceLetter issued()
 * @method static \Database\Factories\CorrespondenceLetterFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class CorrespondenceLetter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'letter_type',
        'letter_number',
        'resident_id',
        'recipient',
        'purpose',
        'issue_date',
        'valid_until',
        'additional_data',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'issue_date' => 'date',
        'valid_until' => 'date',
        'additional_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the resident that owns the correspondence letter.
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Scope a query to only include issued letters.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIssued($query)
    {
        return $query->where('status', 'issued');
    }
}