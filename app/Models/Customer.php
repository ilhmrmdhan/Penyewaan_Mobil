<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id_customers';

    protected $fillable = [
        'nama',
        'no_hp',
    ];

    /**
     * Get all sewa for this customer.
     */
    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class, 'id_customers', 'id_customers');
    }
}
