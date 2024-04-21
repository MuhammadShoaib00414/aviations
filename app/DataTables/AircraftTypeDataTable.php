<?php

namespace App\DataTables;

use App\Models\Admin\AircraftType;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AircraftTypeDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
//            ->editColumn('name', function (AircraftType $aircraftType) {
//                return $aircraftType->name;
//            })
//            ->editColumn('IATA', function (AircraftType $aircraftType) {
//                return $aircraftType->iata_name;
//            })
//            ->editColumn('icao', function (AircraftType $aircraftType) {
//                return $aircraftType->icao;
//            })
            ->editColumn('airline_name', function (AircraftType $aircraftType) {
                return $aircraftType->airline->name;
            })

            ->editColumn('airline_iata', function (AircraftType $aircraftType) {
                return $aircraftType->airline->iata;
            })

            ->editColumn('airline_icao', function (AircraftType $aircraftType) {
                return $aircraftType->airline->icao;
            })

            // TODO: might be it is fleet size or type, but we need to display fleet_type
            ->editColumn('airline_fleet_size', function (AircraftType $aircraftType) {
                return $aircraftType->airline->fleet_size;
            })

    //            ->editColumn('config_a', function (AircraftType $aircraftType) {
    //                return $aircraftType->config_a;
    //            })
    //            ->editColumn('config_c', function (AircraftType $aircraftType) {
    //                return $aircraftType->config_c;
    //            })
    //            ->editColumn('config_w', function (AircraftType $aircraftType) {
    //                return $aircraftType->config_w;
    //            })
    //            ->editColumn('config_y', function (AircraftType $aircraftType) {
    //                return $aircraftType->config_y;
    //            })
    //
    //            ->editColumn('min_fcm', function (AircraftType $aircraftType) {
    //                return $aircraftType->min_fcm;
    //            })
    //            ->editColumn('policy_fcm', function (AircraftType $aircraftType) {
    //                return $aircraftType->policy_fcm;
    //            })
    //            ->editColumn('min_ccm', function (AircraftType $aircraftType) {
    //                return $aircraftType->min_ccm;
    //            })
    //            ->editColumn('policy_ccm', function (AircraftType $aircraftType) {
    //                return $aircraftType->policy_ccm;
    //            })

            ->addColumn('action', function (AircraftType $aircraftType) {
                return view('pages.apps.aircraft-type.columns._actions', compact('aircraftType'));
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(AircraftType $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('aircrafttype-table')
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
            Column::make('name'),
            Column::make('iata_name')->title('Iata'),
            Column::make('icao')->title('Icao'),
            Column::make('airline_name')->title('airline name'),
            Column::make('airline_iata')->title('airline iata'),
            Column::make('airline_icao')->title('airline icao'),
            Column::make('airline_fleet_size'),
            Column::make('config_a')->title('a'),
            Column::make('config_c')->title('c'),
            Column::make('config_w')->title('w'),
            Column::make('config_y')->title('y'),
            Column::make('flexi_config'),
            Column::make('min_fcm')->title('min fcm'),
            Column::make('policy_fcm')->title('pol fcm'),
            Column::make('min_ccm')->title('min ccm'),
            Column::make('policy_ccm')->title('pol ccm'),
//            Column::make('created_at'),
//            Column::make('updated_at'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(60)
                  ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'AircraftType_' . date('YmdHis');
    }
}
