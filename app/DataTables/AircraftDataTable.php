<?php

namespace App\DataTables;

use App\Models\Admin\Aircraft;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AircraftDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->editColumn('icao', function (Aircraft $aircraft) {
                return $aircraft->aircraftType->icao ?? '';
            })

            ->editColumn('iata_name', function (Aircraft $aircraft) {
                return $aircraft->aircraftType->iata_name ?? '';
            })

            ->editColumn('airline_name', function (Aircraft $aircraft) {
                return $aircraft->airline->name ?? '';
            })

            //    TODO: here neeed to work, not sure what TYPE ID it would be
            ->editColumn('Aircraft_type_id', function (Aircraft $aircraft) {
                return $aircraft->aircraft_type_id;
            })

            ->editColumn('airline_iata', function (Aircraft $aircraft) {
                return $aircraft->airline->iata ?? '';
            })

            ->editColumn('airline_icao', function (Aircraft $aircraft) {
                return $aircraft->airline->icao ?? '';
            })

//            TODO: here must be fleet_type
            ->editColumn('fleet_type', function (Aircraft $aircraft) {
                return $aircraft->fleet_id ?? '';
            })

            ->editColumn('engine_id', function (Aircraft $aircraft) {
                return $aircraft->engine_id;
            })

            ->editColumn('delivery_date', function (Aircraft $aircraft) {
                return $aircraft->delivery_date;
            })

            ->addColumn('action', function (Aircraft $aircraft) {
                return view('pages.apps.aircraft.columns._actions', compact('aircraft'));
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Aircraft $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('aircraft-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass('table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold')
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(2)
            ->drawCallback("function() {" . file_get_contents(resource_path('views/pages//apps/user-management/users/columns/_draw-scripts.js')) . "}");
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('name')->title('Registration'),
            Column::make('mvt_name')->title('MVT'),
            Column::make('hex_code')->title('Hex')->addClass('text-nowrap'),
            Column::make('icao')->addClass('text-center')->title('Icao'),
            Column::make('iata_name')->addClass('text-center')->title('Iata'),
            Column::make('Aircraft_type_id'),
            Column::make('airline_name')->title('Name')->addClass('text-nowrap'),
            Column::make('airline_iata')->title('Iata'),
            Column::make('airline_icao')->title('Icao'),
            Column::make('fleet_type'),
            Column::make('config_a')->title('A'),
            Column::make('config_c')->title('C'),
            Column::make('config_w')->title('W'),
            Column::make('config_y')->title('Y'),
            Column::make('flexi_config'),
            Column::make('delivery_date'),
            Column::make('msn'),

            Column::make('poi_fcm'),
            Column::make('min_ccm'),

            Column::make('line_number')->addClass('text-nowrap'),
            Column::make('engine_id')->addClass('text-nowrap'),
            Column::make('first_flight')->addClass('text-nowrap'),
            Column::make('airframe_status')->addClass('text-nowrap'),
            Column::make('email_recipients'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
//            Column::computed('action')
//                  ->exportable(false)
//                  ->printable(false)
//                  ->width(60)

//            Column::make('add your columns'),
//            Column::make('created_at'),
//            Column::make('updated_at'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Aircraft_' . date('YmdHis');
    }
}
