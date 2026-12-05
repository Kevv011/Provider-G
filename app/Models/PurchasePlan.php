<?php

namespace App\Models;

use App\Enums\ActivityLogName;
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

/**
 * @property int $id
 * @property int $organizational_unit_id
 * @property int $fiscal_year
 * @property PurchasePlanStatus $status
 * @property Carbon|null $submitted_at
 * @property Carbon|null $delivered_at
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['organizational_unit_id', 'fiscal_year', 'status', 'submitted_at', 'delivered_at', 'created_by'])]
class PurchasePlan extends Model
{
    /** @use HasFactory<PurchasePlanFactory> */
    use HasFactory, LogsActivity;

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
            'delivered_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(ActivityLogName::PurchasePlans)
            ->logOnly(['organizational_unit_id', 'fiscal_year', 'status', 'submitted_at', 'delivered_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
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
     * Último año fiscal permitido: tres años adelante del actual.
     */
    public static function maxFiscalYear(): int
    {
        return now()->addYears(3)->year;
    }

    /**
     * Solo un plan enviado puede marcarse como entregado.
     */
    public function isDeliverable(): bool
    {
        return $this->status === PurchasePlanStatus::Submitted;
    }

    /**
     * IDs de productos ya incluidos en algún plan de la misma unidad y año.
     *
     * @return list<int>
     */
    public function productIdsUsedInFiscalYear(): array
    {
        $productIds = PurchasePlanItem::query()
            ->whereIn('purchase_plan_id', self::query()
                ->where('organizational_unit_id', $this->organizational_unit_id)
                ->where('fiscal_year', $this->fiscal_year)
                ->select('id'))
            ->distinct()
            ->pluck('product_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        return array_values($productIds);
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
