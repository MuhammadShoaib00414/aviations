<?php

namespace App\Http\Livewire\Aircraft;

use App\Models\Admin\Aircraft;
use App\Models\Admin\AircraftType;
use App\Models\Admin\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Livewire\Component;

class AddAircraftModal extends Component
{
    public $rname;
    public $aircraft_type;
    public $airline;
    public $engine;
    public $cn_msn;
    public $line_number;
    public $airframe;
    public $conf_c;
    public $conf_f;
    public $conf_w;
    public $conf_y;


    protected $rules = [
        'rname' => 'required',
        'cn_msn' => 'required',
        'line_number' => 'required',
    ];

    protected $messages = [
        'rname.required' => 'The A/C registration cannot be empty.',
    ];

    public function render()
    {
        $airlineId = FacadesRequest::segments(2);
        $aircraftType = AircraftType::aircraftTypeList();
        $airlinelist = Airline::getAirlineList();

        $enginelist = [
            '1' => 'Engine 1',
            '2' => 'Engine 2',
            '3' => 'Engine 3',
            '4' => 'Engine 4',
        ];

        $airframelist = [
            '1' => 'Acive',
            '2' => 'Inactive',
        ];

        return view('livewire.aircraft.add-aircraft-modal', compact('aircraftType', 'airlinelist', 'enginelist', 'airframelist'));
    }

    public function submit(Request $request)
    {

        $this->validate();

        Aircraft::create([
            'name' => $this->rname,
            'aircraft_type_id' => $this->aircraft_type,
            'airline_id' => $this->airline,
            'engine_id' => $this->engine,
            'msn' => $this->cn_msn,
            'line_number' => $this->line_number,
            'airframe_status' => $this->airframe,
            'config_c' => $this->conf_c,
//            'config_f' => $this->conf_f,
            'config_w' => $this->conf_w,
            'config_y' => $this->conf_y,
        ]);

        $this->emit('success', __('New aircraft created'));

        $this->reset([
            'rname',
            'aircraft_type',
            'airline',
            'engine',
            'cn_msn',
            'line_number',
            'airframe',
            'conf_c',
            'conf_f',
            'conf_w',
            'conf_y',
        ]);
        $this->reset();
    }
}
