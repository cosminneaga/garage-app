<?php

declare(strict_types=1);

namespace App\Models\World;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static Builder<static>|Language newModelQuery()
 * @method static Builder<static>|Language newQuery()
 * @method static Builder<static>|Language query()
 * @mixin \Eloquent
 * @mixin IdeHelperLanguage
 */
#[Connection('world')]
class Language extends Model
{
}
