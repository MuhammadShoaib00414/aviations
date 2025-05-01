<?php

namespace App\libraries;

use Illuminate\Support\Facades\Http;

class FlightAware
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey   = config('settings.fa_api_calls.FA_KEY');
        $this->baseUrl  = 'https://aeroapi.flightaware.com/aeroapi/';
    }

    private function request($endpoint, $params = [])
    {
        $response = Http::withHeaders([
            'x-apikey' => $this->apiKey,
        ])->withoutVerifying()
        ->get($this->baseUrl . $endpoint, $params);

        switch ($response->status()) {
            case 200:
                return $response->json(); // Success
            case 400:
                throw new \Exception('Incorrect parameter(s). Please check your request and try again. ' . $response->body());
            case 404:
                throw new \Exception('No record found for this request.');
            case 500:
                throw new \Exception('Server error. Please try again later.');
            default:
                throw new \Exception('API request failed with status ' . $response->status() . ': ' . $response->body());
        }
    }

    // Get a Flight by its ID
    public function getFlightById($ident, $params = [])
    {
        return $this->request("flights/{$ident}", $params);
    }

    // Get Airport Information
    public function getAirportInfo($airportCode)
    {
        return $this->request("airports/{$airportCode}");
    }

    // Get Flights by Airport
    public function getFlightsByAirport($airportCode, $params = [])
    {
        return $this->request("flights/airports/{$airportCode}/flights", $params);
    }

    // Get Flights by Tail Number
    public function getFlightsByTailNumber($tailNumber, $params = [])
    {
        return $this->request("flights/tail/{$tailNumber}", $params);
    }

    // Get Flights by Airline and Flight Number
    public function getFlightsByAirlineAndFlightNumber($airline, $flightNumber, $params = [])
    {
        return $this->request("flights/airline/{$airline}/flightnumber/{$flightNumber}", $params);
    }

    // Get Airline Routes
    public function getAirlineRoutes($airline, $params = [])
    {
        return $this->request("airlines/{$airline}/routes", $params);
    }

    // Get Airport Delays
    public function getAirportDelays($params = [])
    {
        return $this->request("delays", $params);
    }

    // Get Airport Weather
    public function getAirportWeather($airportCode)
    {
        return $this->request("airports/{$airportCode}/weather");
    }

    // Get Metar Weather
    public function getMetarWeather($airportCode)
    {
        return $this->request("weather/metar/{$airportCode}");
    }

    // Get Taf Weather
    public function getTafWeather($airportCode)
    {
        return $this->request("weather/taf/{$airportCode}");
    }

    // Get Flight Schedules by Airport
    public function getFlightSchedulesByAirport($airportCode, $params = [])
    {
        return $this->request("schedules/airports/{$airportCode}/flights", $params);
    }

    // Get Flight Schedules by Airline
    public function getFlightSchedulesByAirline($airline, $params = [])
    {
        return $this->request("schedules/airlines/{$airline}/flights", $params);
    }

    // Get Nearby Flights
    public function getNearbyFlights($latitude, $longitude, $radius, $params = [])
    {
        return $this->request("flights/nearby", array_merge($params, [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius' => $radius,
        ]));
    }

    // Get Airlines Information
    public function getAirlinesInfo($params = [])
    {
        return $this->request("airlines", $params);
    }

    // Get Airline by IATA or ICAO Code
    public function getAirlineInfoByCode($code)
    {
        return $this->request("airlines/{$code}");
    }

    // Get Airlines at an Airport
    public function getAirlinesByAirport($airportCode, $params = [])
    {
        return $this->request("airports/{$airportCode}/airlines", $params);
    }

    // Get Routes by Airport
    public function getRoutesByAirport($airportCode, $params = [])
    {
        return $this->request("airports/{$airportCode}/routes", $params);
    }

    // Get Route Information
    public function getRouteInfo($origin, $destination)
    {
        return $this->request("routes/{$origin}/to/{$destination}");
    }

    // Get Fleet Status by Airline
    public function getFleetStatusByAirline($airline, $params = [])
    {
        return $this->request("fleets/{$airline}/status", $params);
    }

    // Get All Aircraft Models
    public function getAllAircraftModels($params = [])
    {
        return $this->request("aircraft/models", $params);
    }

    // Get Aircraft Model by ICAO
    public function getAircraftModelByICAO($icaoCode)
    {
        return $this->request("aircraft/models/{$icaoCode}");
    }

    // Get All Airports
    public function getAllAirports($params = [])
    {
        return $this->request("airports", $params);
    }

    // Get Flight Information by BlockID
    public function getFlightInfoByBlockID($blockId)
    {
        return $this->request("flights/blockid/{$blockId}");
    }

    // Get Airlines by Name
    public function getAirlineByName($name)
    {
        return $this->request("airlines/name/{$name}");
    }
}
