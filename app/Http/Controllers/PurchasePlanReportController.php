<?php

namespace App\Http\Controllers;

use App\Actions\Reports\BuildPurchasePlanReport;
use App\Enums\PermissionName;
use App\Http\Requests\PurchasePlanReportRequest;
use App\Http\Resources\OrganizationalUnitResource;
use App\Models\OrganizationalUnit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class PurchasePlanReportController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionName::ViewReports->value),
        ];
    }

    /**
     * Formulario: rango de fechas y, para admin, las unidades.
     */
    public function create(Request $request): Response
    {
        $user = $request->user();
        $canSelectUnits = $user->can(PermissionName::ViewAllPurchasePlans);
        $user->load('organizationalUnit');

        return Inertia::render('reports/Index', [
            // Prellenado al volver desde la vista previa.
            'defaults' => [
                'date_from' => $request->string('date_from')->value() ?: now()->startOfYear()->toDateString(),
                'date_to' => $request->string('date_to')->value() ?: now()->toDateString(),
                'organizational_unit_ids' => array_map('intval', (array) $request->input('organizational_unit_ids', [])),
                'include_drafts' => $request->boolean('include_drafts'),
            ],
            'canSelectUnits' => $canSelectUnits,
            'organizationalUnits' => $canSelectUnits
                ? OrganizationalUnitResource::collection(OrganizationalUnit::query()->orderBy('name')->get())
                : [],
            'userOrganizationalUnit' => $user->organizationalUnit
                ? OrganizationalUnitResource::make($user->organizationalUnit)
                : null,
        ]);
    }

    /**
     * Vista previa del PDF antes de descargarlo.
     */
    public function show(PurchasePlanReportRequest $request, BuildPurchasePlanReport $buildReport): Response
    {
        $report = $this->buildReport($request, $buildReport);
        $parameters = $request->reportParameters();

        return Inertia::render('reports/Preview', [
            'summary' => [
                'date_from' => $report['date_from']->toDateString(),
                'date_to' => $report['date_to']->toDateString(),
                'units' => $report['units'],
                'include_drafts' => $report['include_drafts'],
                'plans_count' => $report['plans_count'],
                'grand_total' => number_format($report['grand_total'], 2, '.', ''),
            ],
            'parameters' => $parameters,
            'pdfUrl' => route('reports.pdf', $parameters),
            'downloadUrl' => route('reports.pdf', [...$parameters, 'download' => 1]),
        ]);
    }

    /**
     * PDF en línea (vista previa) o como descarga.
     */
    public function pdf(PurchasePlanReportRequest $request, BuildPurchasePlanReport $buildReport): HttpResponse
    {
        $report = $this->buildReport($request, $buildReport);

        $pdf = Pdf::loadView('reports.purchase-plans', [
            'report' => $report,
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('letter');

        $filename = sprintf('reporte-planes-%s-a-%s.pdf', $request->validated('date_from'), $request->validated('date_to'));

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReport(PurchasePlanReportRequest $request, BuildPurchasePlanReport $buildReport): array
    {
        return $buildReport->handle(
            $request->user(),
            $request->dateFrom(),
            $request->dateTo(),
            $request->organizationalUnitIds(),
            $request->includeDrafts(),
        );
    }
}
