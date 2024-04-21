<?php

namespace App\DataTables;

use App\Models\Admin\Airport;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AirportDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', function (Airport $airport) {
                return $airport->name;
            })
            ->editColumn('icao_code', function (Airport $airport) {
                return $airport->icao_code;
            })
            ->editColumn('iata_code', function (Airport $airport) {
                return $airport->iata_code;
            })
            ->editColumn('latitude', function (Airport $airport) {
                return $airport->latitude;
            })
            ->editColumn('longitude', function (Airport $airport) {
                return $airport->longitude;
            })
            ->editColumn('elevation_ft', function (Airport $airport) {
                return $airport->elevation_ft;
            })
            ->editColumn('timezone', function (Airport $airport) {
                return $airport->timezone;
            })
            ->editColumn('dst', function (Airport $airport) {
                return $airport->dst;
            })
            ->editColumn('tz_database_time_zone', function (Airport $airport) {
                return $airport->tz_database_time_zone;
            })
            ->editColumn('city' , function (Airport $airport) {
                return $airport->city;
            })
            ->editColumn('country', function (Airport $airport) {
                return $airport->country->name ?? '';
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Airport $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('airport-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(1)
                    ->addTableClass('table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold')
                    ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
                    ->selectStyleSingle();
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('name'),
            Column::make('icao_code')->title('ICAO'),
            Column::make('iata_code')->title('IATA'),
            Column::make('latitude'),
            Column::make('longitude'),
            Column::make('elevation_ft')->title('Elevation'),
            Column::make('timezone'),
            Column::make('dst'),
            Column::make('tz_database_time_zone')->title('APP Time Zone'),
            Column::make('city'),
            Column::make('country'),

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Airport_' . date('YmdHis');
    }
}
