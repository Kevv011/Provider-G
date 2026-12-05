<?php

use App\Actions\Reports\BuildPurchasePlanReport;
use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\Product;
use App\Models\PurchasePlan;
use App\Models\PurchasePlanItem;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;

function reportParameters(array $overrides = []): array
{
    return [
        'date_from' => now()->startOfYear()->toDateString(),
        'date_to' => now()->toDateString(),
        ...$overrides,
    ];
}

it('returns 403 on reports without the permission', function () {
    actingAs(User::factory()->create())
        ->get(route('reports.index'))
        ->assertForbidden();
});

it('limits a requester report to their own unit', function () {
    $unit = OrganizationalUnit::factory()->create();
    $otherUnit = OrganizationalUnit::factory()->create();

    actingAs(User::factory()->for($unit)->withRole(RoleName::Requester)->create())
        ->get(route('reports.preview', reportParameters(['organizational_unit_ids' => [$otherUnit->id]])))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('reports/Preview')
            ->has('summary.units', 1)
            ->where('summary.units.0.name', $unit->name));
});

it('requires admins to select at least one unit', function () {
    actingAs(User::factory()->withRole(RoleName::PurchasingAdmin)->create())
        ->from(route('reports.index'))
        ->get(route('reports.preview', reportParameters()))
        ->assertRedirect(route('reports.index'))
        ->assertSessionHasErrors(['organizational_unit_ids' => 'Selecciona al menos una unidad organizativa.']);
});

it('rejects an end date before the start date', function () {
    $unit = OrganizationalUnit::factory()->create();

    actingAs(User::factory()->withRole(RoleName::Superadmin)->create())
        ->get(route('reports.preview', reportParameters([
            'date_from' => now()->toDateString(),
            'date_to' => now()->subDay()->toDateString(),
            'organizational_unit_ids' => [$unit->id],
        ])))
        ->assertSessionHasErrors(['date_to' => 'La fecha final debe ser igual o posterior a la inicial.']);
});

it('streams the PDF inline for preview and as an attachment for download', function () {
    $unit = OrganizationalUnit::factory()->create();
    $plan = PurchasePlan::factory()->for($unit)->submitted()->create();
    PurchasePlanItem::factory()->for($plan)->create();
    $parameters = reportParameters(['organizational_unit_ids' => [$unit->id]]);
    $admin = User::factory()->withRole(RoleName::PurchasingAdmin)->create();

    $inline = actingAs($admin)->get(route('reports.pdf', $parameters));
    $inline->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($inline->headers->get('content-disposition'))->toStartWith('inline');

    $download = actingAs($admin)->get(route('reports.pdf', [...$parameters, 'download' => 1]));
    expect($download->headers->get('content-disposition'))->toStartWith('attachment');
});

it('totals cost per product and fiscal year across units, excluding drafts by default', function () {
    $product = Product::factory()->create(['name' => 'AZUCAR']);
    [$unitA, $unitB] = OrganizationalUnit::factory()->count(2)->create();
    $year = now()->addYear()->year;

    foreach ([$unitA, $unitB] as $unit) {
        $plan = PurchasePlan::factory()->for($unit)->submitted()->create(['fiscal_year' => $year]);
        PurchasePlanItem::factory()->for($plan)->for($product)->create(['unit_price' => '2.50', 'quantity' => 10]);
    }

    $draft = PurchasePlan::factory()->for($unitA)->create(['fiscal_year' => $year]);
    PurchasePlanItem::factory()->for($draft)->create(['unit_price' => '100.00', 'quantity' => 1]);

    $report = app(BuildPurchasePlanReport::class)->handle(
        User::factory()->withRole(RoleName::Superadmin)->create(),
        CarbonImmutable::now()->startOfYear(),
        CarbonImmutable::now()->endOfDay(),
        [$unitA->id, $unitB->id],
        includeDrafts: false,
    );

    expect($report['plans_count'])->toBe(2)
        ->and($report['grand_total'])->toBe(50.0)
        ->and($report['by_year'][0])->toMatchArray(['fiscal_year' => $year, 'total' => 50.0])
        ->and($report['by_product'][0]['products'][0])->toMatchArray(['name' => 'AZUCAR', 'quantity' => 20, 'total' => 50.0]);
});
