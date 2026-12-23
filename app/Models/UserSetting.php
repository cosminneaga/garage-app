<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Ui\ThemeEnum;
use App\Policies\UserSettingsPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property int $user_id
 * @property int $default_company
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read Company|null $defaultCompany
 * @property-read User $user
 * @method static Builder<static>|UserSetting newModelQuery()
 * @method static Builder<static>|UserSetting newQuery()
 * @method static Builder<static>|UserSetting query()
 * @method static Builder<static>|UserSetting whereCreatedAt($value)
 * @method static Builder<static>|UserSetting whereDefaultCompany($value)
 * @method static Builder<static>|UserSetting whereId($value)
 * @method static Builder<static>|UserSetting whereUpdatedAt($value)
 * @method static Builder<static>|UserSetting whereUserId($value)
 * @mixin \Eloquent
 * @mixin IdeHelperUserSetting
 */
#[Fillable([
    'default_company',
		'theme',
])]
#[UsePolicy(UserSettingsPolicy::class)]
class UserSetting extends Model
{
    use LogsActivity;

		protected $attributes = [
			'theme' => ThemeEnum::LIGHT->value,
		];

		protected function casts(): array
		{
			return [
				'theme' => ThemeEnum::class
			];
		}

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function defaultCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'default_company');
    }
}
