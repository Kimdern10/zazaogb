<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * One line in Admin → Activity log (plugin: Activity Log).
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string $action
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string $description
 * @property string|null $ip
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'user_name', 'action', 'subject_type', 'subject_id', 'description', 'ip'];

    /** Labels for the filter and the coloured tags. */
    public const ACTIONS = [
        'created' => 'Added',
        'updated' => 'Changed',
        'trashed' => 'Moved to Trash',
        'restored' => 'Restored',
        'deleted' => 'Deleted',
        'signed_in' => 'Signed in',
        'failed_sign_in' => 'Failed sign-in',
        'settings' => 'Settings',
        'plugin' => 'Plugin',
    ];

    /**
     * Content types the log watches, with the column that names each item.
     *
     * @var array<class-string<Model>, array{0: string, 1: string}>
     */
    public const WATCHED = [
        Product::class => ['product', 'name'],
        Post::class => ['news article', 'title'],
        GalleryImage::class => ['gallery photo', 'caption'],
        Enquiry::class => ['enquiry', 'name'],
        User::class => ['team member', 'name'],
    ];

    /** Changes that are not worth a line (e.g. reading an enquiry). */
    private const IGNORED_FIELDS = ['updated_at', 'created_at', 'deleted_at', 'remember_token', 'is_read', 'email_verified_at',
        'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function enabled(): bool
    {
        return Plugin::active('activity-log') !== null;
    }

    /**
     * Write a line, if the Activity Log plugin is on.
     */
    public static function record(string $action, string $description, ?Model $subject = null, ?User $user = null): void
    {
        try {
            if (! static::enabled()) {
                return;
            }

            $user ??= auth()->user();

            static::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name,
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => Str::limit($description, 490),
                'ip' => request()->ip(),
            ]);

            // Now and then, remove lines older than the time the admin chose to keep them.
            if (random_int(1, 50) === 1) {
                $days = max(7, (int) (Plugin::active('activity-log')['keep_days'] ?? 180));
                static::query()->where('created_at', '<', now()->subDays($days))->delete();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Called from the model events of the content types in WATCHED.
     */
    public static function fromModel(string $event, Model $model): void
    {
        // Only changes made by a signed-in team member (not visitors sending enquiries).
        if (! auth()->check() || ! isset(self::WATCHED[$model::class])) {
            return;
        }

        [$type, $nameColumn] = self::WATCHED[$model::class];
        $name = trim((string) $model->getAttribute($nameColumn));
        $label = $name !== '' ? $type.' "'.Str::limit($name, 80).'"' : $type.' #'.$model->getKey();

        if ($event === 'updated') {
            $changed = array_diff(array_keys($model->getChanges()), self::IGNORED_FIELDS);
            if ($changed === []) {
                return;
            }
            if ($model instanceof User && array_values($changed) === ['password']) {
                static::record('updated', 'Changed the password of '.$label, $model);

                return;
            }
            $fields = collect($changed)->reject(fn ($f) => $f === 'password')
                ->map(fn ($f) => str_replace('_', ' ', $f))->take(6)->implode(', ');
            static::record('updated', 'Changed '.$label.($fields ? ' ('.$fields.')' : ''), $model);

            return;
        }

        if ($event === 'deleted') {
            $soft = in_array(SoftDeletes::class, class_uses_recursive($model), true);
            $forever = ! $soft || (method_exists($model, 'isForceDeleting') && $model->isForceDeleting());
            static::record($forever ? 'deleted' : 'trashed', ($forever ? 'Deleted ' : 'Moved to the Trash: ').$label, $model);

            return;
        }

        if ($event === 'created' && $model instanceof Enquiry) {
            return;
        }

        static::record($event, ($event === 'created' ? 'Added ' : 'Restored ').$label, $model);
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? Str::headline($this->action);
    }
}
