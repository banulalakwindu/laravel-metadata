<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $group
 * @property string $key
 * @property string|null $value
 * @property Carbon|null $deleted_at
 */
final class MetadataEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'group',
        'key',
        'value',
    ];
}
