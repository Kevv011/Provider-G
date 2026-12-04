<?php

namespace App\Models;

use App\Enums\ActivityLogName;
use App\Enums\MediaCollectionName;
use App\Enums\PermissionName;
use App\Enums\PurchasePlanStatus;
use Database\Factories\PurchasePlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property int $id
 * @property int $organizational_unit_id
 * @property int $fiscal_year
 * @property PurchasePlanStatus $status
 * @property Carbon|null $submitted_at
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['organizational_unit_id', 'fiscal_year', 'status', 'submitted_at', 'created_by'])]
class PurchasePlan extends Model implements HasMedia
{
    /** @use HasFactory<PurchasePlanFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => PurchasePlanStatus::Draft->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'status' => PurchasePlanStatus::class,
            'submitted_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(ActivityLogName::PurchasePlans)
            ->logOnly(['organizational_unit_id', 'fiscal_year', 'status', 'submitted_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    /**
     * Documentos de respaldo (cotizaciones, aprobaciones).
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionName::PlanAttachments->value)
            ->acceptsMimeTypes([
                'application/pdf',
                'image/jpeg',
                'image/png',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ]);
    }

    /**
     * @return BelongsTo<OrganizationalUnit, $this>
     */
    public function organizationalUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<PurchasePlanItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(PurchasePlanItem::class);
    }

    public function isEditable(): bool
    {
        return $this->status === PurchasePlanStatus::Draft;
    }

    /**
     * Sin permiso de ver todo, solo los planes de la unidad del usuario.
     *
     * @param  Builder<PurchasePlan>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if ($user->can(PermissionName::ViewAllPurchasePlans)) {
            return;
        }

        $query->where('organizational_unit_id', $user->organizational_unit_id);
    }
}
