<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\FinancialTransaction
 *
 * @property int $id
 * @property \Illuminate\Support\Carbon $transaction_date
 * @property float $amount
 * @property string $description
 * @property string $type
 * @property string $category
 * @property string|null $reference_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereReferenceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction income()
 * @method static \Illuminate\Database\Eloquent\Builder|FinancialTransaction expense()
 * @method static \Database\Factories\FinancialTransactionFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class FinancialTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'transaction_date',
        'amount',
        'description',
        'type',
        'category',
        'reference_number',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope a query to only include income transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope a query to only include expense transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }
}