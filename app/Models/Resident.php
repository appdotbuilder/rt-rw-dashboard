<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Resident
 *
 * @property int $id
 * @property string $full_name
 * @property string $nik
 * @property \Illuminate\Support\Carbon $date_of_birth
 * @property string $gender
 * @property string $address
 * @property string|null $phone_number
 * @property string $family_status
 * @property string|null $occupation
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CorrespondenceLetter> $correspondenceLetters
 * @property-read int|null $correspondence_letters_count
 * @property-read int $age
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Resident newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Resident newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Resident query()
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereFamilyStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereOccupation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Resident active()
 * @method static \Database\Factories\ResidentFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Resident extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'nik',
        'date_of_birth',
        'gender',
        'address',
        'phone_number',
        'family_status',
        'occupation',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the correspondence letters for the resident.
     */
    public function correspondenceLetters(): HasMany
    {
        return $this->hasMany(CorrespondenceLetter::class);
    }

    /**
     * Get the age of the resident.
     *
     * @return int
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    /**
     * Scope a query to only include active residents.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}