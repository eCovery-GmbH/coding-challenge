<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\Training\TrainingTimeConstants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        TrainingTimeConstants::SCHEDULED_AT,
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        TrainingTimeConstants::SCHEDULED_AT => 'datetime',
    ];
}
