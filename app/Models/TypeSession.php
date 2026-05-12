<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeSession extends Model
{
    protected $table      = 'type_sessions';
    protected $primaryKey = 'idSession';

    protected $fillable = [
        'code',
        'creneau',
        'conduite',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(SessionFormation::class, 'idTypeSession', 'idSession');
    }
}
