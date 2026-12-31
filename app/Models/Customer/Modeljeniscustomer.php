<?php

namespace App\Models\Customer;

use App\Models\Modeldatamember;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('m_mjeniscustomer')]
class Modeljeniscustomer extends Model
{
    protected function customer(): HasMany
    {
        return $this->hasMany(Modeldatamember::class, 'ref_jeniscust', 'kode');
    }
}
