<?php
namespace App\Imports;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;


class FlightScheduleImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {   
        try {
            Validator::make($row, $this->rules())->validate();
        } catch (ValidationException $e) {
           
            Log::error('Validation failed: ' . $e->getMessage());
            throw $e;
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            'eff_date' => ['required', 'date_format:Y-m-d'],
            // Define rules for other columns if needed
        ];
    }

    public function customValidationMessages()
    {
        return [
            'eff_date.date_format' => 'The :attribute must be in the format Y-m-d.',
            // Define custom messages for other rules if needed
        ];
    }
}