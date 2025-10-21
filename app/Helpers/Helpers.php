<?php

use Carbon\Carbon;
use App\Models\TRC;
use App\Models\Chat;
use App\Models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use App\Models\Employee;
use Carbon\CarbonPeriod;
use App\Models\Loadsheet;
use Carbon\CarbonTimeZone;
use App\Models\ZoneSeating;
use Illuminate\Support\Str;
use App\Models\Admin\Flight;
use App\Models\AirlineCabin;
use App\Models\Notification;
use App\Models\StaffAirport;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\libraries\FlightAware;
use App\Models\Admin\Aircraft;
use App\Models\Admin\IMAPMsgs;
use App\Models\Admin\Messages;
use App\Models\AirlineSetting;
use App\Models\FavoriteFlight;
use App\Models\Admin\DelayCode;
use App\Models\FlightSectorLdm;
use App\Models\CpmParsedMessage;
use Illuminate\Auth\Access\Gate;
use App\Models\Admin\MessagesLog;
use App\Models\HRM\RosterService;
use App\Models\UserVisitActivity;
use App\Services\FirebaseService;
use App\Models\Admin\AircraftType;
use App\Models\Admin\FlightDelays;
use App\Models\Admin\FlightNumber;
use App\Models\RosterServiceEvent;
use App\Traits\FlightCalculations;
use Illuminate\Support\Facades\DB;
use App\libraries\CALMessageParser;
use App\libraries\DIVMessageParser;
use App\libraries\LDMMessageParser;
use App\libraries\LDSMessageParser;
use App\libraries\LIRMessageParser;
use App\libraries\MVTMessageParser;
use App\libraries\PALMessageParser;
use App\libraries\PNLMessageParser;
use App\libraries\PRLMessageParser;
use App\libraries\PSMMessageParser;
use App\libraries\PTMMessageParser;
use App\libraries\TPMMessageParser;
use Illuminate\Support\Facades\Log;
use App\libraries\ACDMMessageParser;
use App\Models\Admin\CrawlerHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Admin\FlightSequences;
use Illuminate\Support\Facades\Cache;
use App\Models\HRM\RosterServiceClient;
use Illuminate\Support\Facades\Artisan;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Symfony\Component\DomCrawler\Crawler;
use App\Jobs\SendFlightUpdateNotification;
use App\Models\AircraftRegistrationPrefix;
use GuzzleHttp\Exception\RequestException;
use App\Http\Controllers\Api\FlightWatchController;

//if (!function_exists('getCabinSymbolsByAirline')) {
//    function getCabinSymbolsByAirline($airline_id)
//    {
//        $airline_set = AirlineSetting::where('airline_id', $airline_id)->select('id')->first();
//
//        if (!$airline_set) {
//            return []; // agar setting nahi mili
//        }
//
//        $airline_cabin = AirlineCabin::where('airline_setting_id', $airline_set->id)
//            ->select('cabin_type', 'symbol')
//            ->get();
//
//        $grouped = $airline_cabin->groupBy('cabin_type');
//
//        $cabinOrder = [
//            'First class',
//            'Business class',
//            'Premium economy',
//            'Economy class',
//        ];
//
//        $orderedSymbols = [];
//        foreach ($cabinOrder as $cabinType) {
//            if (isset($grouped[$cabinType])) {
//                $symbols = $grouped[$cabinType]->pluck('symbol')->unique()->values()->toArray();
//
//                $orderedSymbols[] = count($symbols) === 1
//                    ? $symbols[0]
//                    : implode('/', $symbols);
//            }
//        }
//
//
//        return array_values(array_filter($orderedSymbols));
//    }
//}

if (!function_exists('convertTimeZoneOffsetToFloat')) {
    function convertTimeZoneOffsetToFloat($offset)
    {
        preg_match('/([+-])(\d{2}):(\d{2})/', $offset, $matches);
        if (!$matches) {
            return 0;
        }
        $sign = $matches[1] === '-' ? -1 : 1;
        $hours = (int) $matches[2];
        $minutes = (int) $matches[3];
        return $sign * ($hours + ($minutes / 60));
    }
}

if (!function_exists('getCabinSymbolsByAirline')) {
    function getCabinSymbolsByAirline($airline_id)
    {
        $airline_set = AirlineSetting::where('airline_id', $airline_id)->select('id')->first();

        if (!$airline_set) {
            return [];
        }

        $airline_cabin = AirlineCabin::where('airline_setting_id', $airline_set->id)
            ->select('cabin_type', 'symbol')
            ->get();

        $grouped = $airline_cabin->groupBy('cabin_type');

        $cabinOrder = [
            'First class',
            'Business class',
            'Premium economy',
            'Economy class',
        ];

        $orderedCabins = [];
        foreach ($cabinOrder as $cabinType) {
            if (isset($grouped[$cabinType])) {
                $symbols = $grouped[$cabinType]->pluck('symbol')->unique()->values()->toArray();

                $orderedCabins[] = [
                    'type' => $cabinType,
                    'symbol' => count($symbols) === 1
                        ? $symbols[0]
                        : implode('/', $symbols)
                ];
            }
        }

        return $orderedCabins;
    }
}


function renderModuleRow($module)
{
    $html = '';

    // Check the row span for the main module
    $rowSpan = $module['row_span'];

    // Start the row for the main module
    $html .= '<tr>';
    $html .= '<td rowspan="' . $rowSpan . '">' . $module['name'] . '</td>';

    // If there are children (sub-modules)
    if (!empty($module['children'])) {
        foreach ($module['children'] as $child) {
            // Create a new row for each child
            $html .= '<tr>';

            // Render the child name (sub-module)
            $html .= '<td>' . $child['name'] . '</td>';

            // Check if there are sub-links (permissions)
            if (!empty($child['children'])) {
                $permissions = [];

                // Collect all permission display names

                foreach ($child['children'] as $permission) {
                    $permissions[] = $permission['display_name'] ?? "";
                }

                // Display permissions in a single cell
                $html .= '<td>' . implode(', ', $permissions) . '</td>';
            } else {
                // No permissions for this child
                $html .= '<td>No Permissions</td>';
            }

            $html .= '<td></td>'; // Empty column for Permissions (if any)
            $html .= '</tr>';
        }
    } else {
        // If no children, just render "No Sub-modules"
        $html .= '<td colspan="2">No Sub-modules</td>';
        $html .= '<td>No Permissions</td>';
        $html .= '</tr>';
    }

    $html .= '</tr>'; // Close the main module row

    return $html;
}

if (!function_exists('calculate_flight_time')) {
    function calculate_flight_time($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time, $departure_service, $arrival_service)
    {
        $classWithTrait = new class {
            use FlightCalculations;
            public function getFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time, $departure_service, $arrival_service)
            {
                return $this->calculateFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time, $departure_service, $arrival_service);
            }
        };
        return $classWithTrait->getFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time, $departure_service, $arrival_service);
    }
}

if (!function_exists('calculate_flight_turnaround_time')) {
    function calculate_flight_turnaround_time($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time)
    {
        $classWithTrait = new class {
            use FlightCalculations;
            public function getFlightTurnaroundTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time)
            {
                return $this->calculateTurnaroundFlightTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time);
            }
        };
        return $classWithTrait->getFlightTurnaroundTime($scheduled_departure_time, $scheduled_arrival_time, $arr_report_type, $arr_release_type, $dep_report_type, $dep_release_type, $dep_release_time, $dep_report_time, $arr_report_time, $arr_release_time);
    }
}

if (!function_exists('getRosterServices')) {
    function getRosterServices($roster, $flight_id = 0, $employee_id = 0, $service_id = 0)
    {
        $rosterService = RosterServiceClient::with([
            'service.slaService',
            'service.flight',
            'getEmployee',
            'servicesairlinestaffwatch',
            'empflight',
            'airlineSlaService',
            'condition'
        ])
            ->where('roster_id', $roster)
            ->where('is_active', 1)
            ->whereHas('service', function ($query) use ($flight_id, $service_id) {
                if (!empty($flight_id) && $flight_id != 0) {
                    $query->where('flight_id', $flight_id);
                }
                if (!empty($service_id) && $service_id != 0) {
                    $query->where('service_id', $service_id);
                }
            });

        if (!empty($employee_id) && $employee_id != 0) {
            $rosterService = $rosterService->where('employee_id', $employee_id);
        }

        $rosterService = $rosterService
            ->orderByRaw('COALESCE(sla_time_in, time_in)')
            ->get();

        $rosterEvents = RosterServiceEvent::select(
            'roster_service_events.id as event_id',
            'roster_service_events.roster_id',
            'roster_service_events.employee_id',
            'roster_service_events.abbr',
            'roster_service_events.type',
            'roster_service_events.sla_time_in',
            'roster_service_events.sla_time_out',
            'roster_service_events.time_in',
            'roster_service_events.time_out',
            'roster_service_events.terminal_name',
            DB::raw('(
                        SELECT employee_id 
                        FROM roster_service_employee
                        WHERE roster_service_employee.roster_id = roster_service_events.roster_id
                          AND roster_service_employee.employee_id IS NOT NULL
                        LIMIT 1
                    ) as linked_employee_id')
        )
            ->where('roster_service_events.roster_id', $roster)
            ->where('roster_service_events.employee_id', $employee_id)
            ->get();

        $roster_services = $rosterService
            ->concat($rosterEvents)
            ->sortBy(function ($item) {
                return $item->sla_time_in ?? $item->time_in;
            })
            ->values();

        return json_decode($roster_services);
    }
}

if (!function_exists('staffAirports')) {
    function staffAirports($employee_id, $airline_id)
    {
        // Fetch assigned airports for the current airline
        $staffAirports = StaffAirport::where('employee_id', $employee_id)
            ->where('airline_id', $airline_id)
            ->get();
        $airportIds = $staffAirports->pluck('airport_id')->toArray();
        $airports = Airport::whereIn('id', $airportIds)
            ->where('handling_airport', 1)
            ->get();

        return $airports;
    }
}

if (!function_exists('dateTimeFormate')) {
    function dateTimeFormate($dateTime, $formate = null)
    {
        if ($formate) {
            if ($dateTime) {
                $formatedDateTime = Carbon::create($dateTime)->format($formate);
            } else {
                $formatedDateTime = '';
            }
        } else {
            if ($dateTime) {
                $formatedDateTime = Carbon::create($dateTime)->format('Y-m-d H:i');
            } else {
                $formatedDateTime = '';
            }
        }
        return $formatedDateTime;
    }
}

if (!function_exists('timeDiff')) {
    function timeDiff($start, $end)
    {
        $minutes = Carbon::parse($start)->diffInMinutes($end);
        $time = Carbon::createFromTime(0, 0)->addMinutes($minutes);
        return $time->format('H:i');
    }
}
if (!function_exists('timeformate')) {
    function timeformate($minutes, $isTime = true)
    {
        if ($isTime) {
            $time = Carbon::createFromTime(0, 0)->addMinutes($minutes);
            $time = $time->format('H:i');
        } else {
            $time = $minutes;
        }
        $carbonTime = Carbon::createFromFormat('H:i', str_replace(' ', ':', $time));

        $hours = (int) $carbonTime->format('G');
        $minutes = (int) $carbonTime->format('i');
        $formattedTime = '';
        if ($hours > 0) {
            $formattedTime .= "{$hours}h ";
        }
        if ($minutes > 0) {
            $formattedTime .= "{$minutes}m";
        }
        $formattedTime = trim($formattedTime);
        if ($formattedTime == '') {
            $formattedTime = 0;
        }
        return $formattedTime;
    }
}

if (!function_exists('mintsCalc')) {
    function mintsCalc($first, $second)
    {
        $minutes = $first ?? 0 - $second ?? 0;
        $time = Carbon::createFromTime(0, 0)->addMinutes($minutes);
        $time = $time->format('H:i');
        $carbonTime = Carbon::createFromFormat('H:i', str_replace(' ', ':', $time));

        $hours = (int) $carbonTime->format('G');
        $minutes = (int) $carbonTime->format('i');
        $formattedTime = '';
        if ($hours > 0) {
            $formattedTime .= "{$hours}h ";
        }
        if ($minutes > 0) {
            $formattedTime .= "{$minutes}m";
        }
        $formattedTime = trim($formattedTime);
        if ($formattedTime == '') {
            $formattedTime = 0;
        }
        return $formattedTime;
    }
}
if (!function_exists('addTimes')) {
    function addTimes($times)
    {
        $totalDuration = Carbon::createFromTime(0, 0, 0);
        foreach ($times as $time) {
            $totalDuration->addHours(Carbon::parse($time)->hour)
                ->addMinutes(Carbon::parse($time)->minute)
                ->addSeconds(Carbon::parse($time)->second);
        }
        return $totalDuration->format('H:i');
    }
}
if (!function_exists('theme')) {
    function theme()
    {
        return app(App\Core\Theme::class);
    }
}


if (!function_exists('getName')) {
    /**
     * Get product name
     *
     * @return void
     */
    function getName()
    {
        return config('settings.KT_THEME');
    }
}


if (!function_exists('addHtmlAttribute')) {
    /**
     * Add HTML attributes by scope
     *
     * @param $scope
     * @param $name
     * @param $value
     *
     * @return void
     */
    function addHtmlAttribute($scope, $name, $value)
    {
        theme()->addHtmlAttribute($scope, $name, $value);
    }
}


if (!function_exists('addHtmlAttributes')) {
    /**
     * Add multiple HTML attributes by scope
     *
     * @param $scope
     * @param $attributes
     *
     * @return void
     */
    function addHtmlAttributes($scope, $attributes)
    {
        theme()->addHtmlAttributes($scope, $attributes);
    }
}


if (!function_exists('addHtmlClass')) {
    /**
     * Add HTML class by scope
     *
     * @param $scope
     * @param $value
     *
     * @return void
     */
    function addHtmlClass($scope, $value)
    {
        theme()->addHtmlClass($scope, $value);
    }
}


if (!function_exists('printHtmlAttributes')) {
    /**
     * Print HTML attributes for the HTML template
     *
     * @param $scope
     *
     * @return string
     */
    function printHtmlAttributes($scope)
    {
        return theme()->printHtmlAttributes($scope);
    }
}


if (!function_exists('printHtmlClasses')) {
    /**
     * Print HTML classes for the HTML template
     *
     * @param $scope
     * @param $full
     *
     * @return string
     */
    function printHtmlClasses($scope, $full = true)
    {
        return theme()->printHtmlClasses($scope, $full);
    }
}

if (!function_exists('priceFormat')) {
    /**
     * Print HTML classes for the HTML template
     *
     * @param $scope
     * @param $full
     *
     * @return string
     */

    function priceFormat($price)
    {
        $settings = \App\Models\HRM\Utility::settings();

        return (($settings['site_currency_symbol_position'] == "pre") ? $settings['site_currency_symbol'] : '') . number_format($price, 2) . (($settings['site_currency_symbol_position'] == "post") ? $settings['site_currency_symbol'] : '');
    }
}


if (!function_exists('getSvgIcon')) {
    /**
     * Get SVG icon content
     *
     * @param $path
     * @param $classNames
     * @param $folder
     *
     * @return string
     */
    function getSvgIcon($path, $classNames = 'svg-icon', $folder = 'assets/media/icons/')
    {
        return theme()->getSvgIcon($path, $classNames, $folder);
    }
}


if (!function_exists('setModeSwitch')) {
    /**
     * Set dark mode enabled status
     *
     * @param $flag
     *
     * @return void
     */
    function setModeSwitch($flag)
    {
        theme()->setModeSwitch($flag);
    }
}


if (!function_exists('isModeSwitchEnabled')) {
    /**
     * Check dark mode status
     *
     * @return void
     */
    function isModeSwitchEnabled()
    {
        return theme()->isModeSwitchEnabled();
    }
}


if (!function_exists('setModeDefault')) {
    /**
     * Set the mode to dark or light
     *
     * @param $mode
     *
     * @return void
     */
    function setModeDefault($mode)
    {
        theme()->setModeDefault($mode);
    }
}


if (!function_exists('getModeDefault')) {
    /**
     * Get current mode
     *
     * @return void
     */
    function getModeDefault()
    {
        return theme()->getModeDefault();
    }
}


if (!function_exists('setDirection')) {
    /**
     * Set style direction
     *
     * @param $direction
     *
     * @return void
     */
    function setDirection($direction)
    {
        theme()->setDirection($direction);
    }
}


if (!function_exists('getDirection')) {
    /**
     * Get style direction
     *
     * @return void
     */
    function getDirection()
    {
        return theme()->getDirection();
    }
}


if (!function_exists('isRtlDirection')) {
    /**
     * Check if style direction is RTL
     *
     * @return void
     */
    function isRtlDirection()
    {
        return theme()->isRtlDirection();
    }
}


if (!function_exists('extendCssFilename')) {
    /**
     * Extend CSS file name with RTL or dark mode
     *
     * @param $path
     *
     * @return void
     */
    function extendCssFilename($path)
    {
        return theme()->extendCssFilename($path);
    }
}


if (!function_exists('includeFavicon')) {
    /**
     * Include favicon from settings
     *
     * @return string
     */
    function includeFavicon()
    {
        return theme()->includeFavicon();
    }
}


if (!function_exists('includeFonts')) {
    /**
     * Include the fonts from settings
     *
     * @return string
     */
    function includeFonts()
    {
        return theme()->includeFonts();
    }
}


if (!function_exists('getGlobalAssets')) {
    /**
     * Get the global assets
     *
     * @param $type
     *
     * @return array
     */
    function getGlobalAssets($type = 'js')
    {
        return theme()->getGlobalAssets($type);
    }
}


if (!function_exists('addVendors')) {
    /**
     * Add multiple vendors to the page by name. Refer to settings KT_THEME_VENDORS
     *
     * @param $vendors
     *
     * @return void
     */
    function addVendors($vendors)
    {
        theme()->addVendors($vendors);
    }
}


if (!function_exists('addVendor')) {
    /**
     * Add single vendor to the page by name. Refer to settings KT_THEME_VENDORS
     *
     * @param $vendor
     *
     * @return void
     */
    function addVendor($vendor)
    {
        theme()->addVendor($vendor);
    }
}


if (!function_exists('addJavascriptFile')) {
    /**
     * Add custom javascript file to the page
     *
     * @param $file
     *
     * @return void
     */
    function addJavascriptFile($file)
    {
        theme()->addJavascriptFile($file);
    }
}


if (!function_exists('addCssFile')) {
    /**
     * Add custom CSS file to the page
     *
     * @param $file
     *
     * @return void
     */
    function addCssFile($file)
    {
        theme()->addCssFile($file);
    }
}


if (!function_exists('getVendors')) {
    /**
     * Get vendor files from settings. Refer to settings KT_THEME_VENDORS
     *
     * @param $type
     *
     * @return array
     */
    function getVendors($type)
    {
        return theme()->getVendors($type);
    }
}


if (!function_exists('getCustomJs')) {
    /**
     * Get custom js files from the settings
     *
     * @return array
     */
    function getCustomJs()
    {
        return theme()->getCustomJs();
    }
}


if (!function_exists('getCustomCss')) {
    /**
     * Get custom css files from the settings
     *
     * @return array
     */
    function getCustomCss()
    {
        return theme()->getCustomCss();
    }
}


if (!function_exists('getHtmlAttribute')) {
    /**
     * Get HTML attribute based on the scope
     *
     * @param $scope
     * @param $attribute
     *
     * @return array
     */
    function getHtmlAttribute($scope, $attribute)
    {
        return theme()->getHtmlAttribute($scope, $attribute);
    }
}


if (!function_exists('isUrl')) {
    /**
     * Get HTML attribute based on the scope
     *
     * @param $url
     *
     * @return mixed
     */
    function isUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL);
    }
}


if (!function_exists('image')) {
    /**
     * Get image url by path
     *
     * @param $path
     *
     * @return string
     */
    function image($path)
    {
        return asset('assets/media/' . $path);
    }
}


if (!function_exists('getIcon')) {
    /**
     * Get icon
     *
     * @param $path
     *
     * @return string
     */
    function getIcon($name, $class = '', $type = '', $tag = 'span')
    {
        return theme()->getIcon($name, $class, $type, $tag);
    }
}

if (!function_exists('decimalToTime')) {
    /**
     * Decimal To Time
     *
     * @param $decimal
     *
     * @return string
     */
    function decimalToTime($decimal)
    {
        $hours = floor($decimal);
        $minutes = round(($decimal - $hours) * 60);
        return str_pad($hours, 2, "0", STR_PAD_LEFT) . ':' . str_pad($minutes, 2, "0", STR_PAD_LEFT);
    }
}

if (!function_exists('createFlightSchedule')) {
    function createFlightSchedule($message)
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if ($message) {
            try {
                if (trim($message->message_type) === 'LDM') {
                    $parsed_ldm = (new LDMMessageParser($message->message))->parse();
                    LDMHandler($parsed_ldm, $message);
                } else if (trim($message->message_type) === 'PNL') {
                    $raw_msg = $message->message ?? null;
                    $parsed_pnl = (new PNLMessageParser($raw_msg))->parse();
                    PNLHandler($parsed_pnl, $message, $raw_msg);
                } else if (trim($message->message_type) === 'PRL') {
                    $raw_msg = $message->message ?? null;
                    $parsed_pnl = (new PRLMessageParser($raw_msg))->parse();
                    PRLHandler($parsed_pnl, $message, $raw_msg);
                } else if (trim($message->message_type) === 'PAL') {
                    $raw_msg = $message->message ?? null;
                    $parsed_pal = (new PALMessageParser($raw_msg))->parse();
                    PALHandler($parsed_pal, $message, $raw_msg);
                } else if (trim($message->message_type) === 'CAL') {
                    $raw_msg = $message->message ?? null;
                    $parsed_cal = (new CALMessageParser($raw_msg))->parse();
                    CALHandler($parsed_cal, $message, $raw_msg);
                } else if (trim($message->message_type) === 'PSM') {
                    $raw_msg = $message->message ?? null;
                    $parsed_psm = (new PSMMessageParser($raw_msg))->parse();
                    PSMHandler($parsed_psm, $message, $raw_msg);
                } else if (trim($message->message_type) === 'PTM') {
                    $raw_msg = $message->message ?? null;
                    $parsed_ptm = (new PTMMessageParser($raw_msg))->parse();
                    PTMHandler($parsed_ptm, $message, $raw_msg);
                } else if (trim($message->message_type) === 'TPM') {
                    $raw_msg = $message->message ?? null;
                    $parsed_tpm = (new TPMMessageParser($raw_msg))->parse();
                    TPMHandler($parsed_tpm, $message, $raw_msg);
                } else if (trim($message->message_type) === 'CRF') {
                    $raw_msg = $message->message ?? null;
                    CRFHandler($message, $raw_msg);
                } else if (trim($message->message_type) === 'DIV') {
                    $raw_msg = $message->message ?? null;
                    $parsed_div = (new DIVMessageParser($raw_msg))->parse();
                    DIVHandler($parsed_div, $message, $raw_msg);
                } else if (trim($message->message_type) === 'LIR') {
                    $raw_msg = $message->message ?? null;
                    $parsed_lir = (new LIRMessageParser($raw_msg))->parse();
                    LIRHandler($parsed_lir, $message, $raw_msg);
                } else if (trim($message->message_type) === 'ACDM') {
                    $raw_msg = $message->message ?? null;
                    $parsed_div = (new ACDMMessageParser($raw_msg))->parse();
                    ACDMHandler($parsed_div, $message, $raw_msg);
                }else if (trim($message->message_type) === 'LDS') {
                    $raw_msg = $message->message ?? null;
                    $parsed_lds = (new LDSMessageParser($raw_msg))->parse();
                    LDSHandler($parsed_lds, $message, $raw_msg);
                } 
                else {
                    $raw_msg = $message->message;
                    $parsedMessage = (new MVTMessageParser($message->message))->parse();
                    MVTHandler($parsedMessage, $message, $raw_msg);
                }
                Artisan::call('app:flight-colors-process');
            } catch (\Exception $exception) {
                Log::error($exception);
            }
        }
        return true;
    }
}

if (!function_exists('LDMHandler')) {
    function LDMHandler($parsed_LDM, $message)
    {
        if ((!isset($parsed_LDM['flight_details']) and !empty($parsed_LDM['flight_details'])) || !isset($parsed_LDM['flight_details']['flight_date'])) {
            \Log::info('Flight details not found in LDM message ' . json_encode($message));
            return true;
        }

        $flight_sector_id = 0;
        $loading_details = $parsed_LDM['load_details'] ?? [];
        $airline_iata = $parsed_LDM['flight_details']['airline_code'] ?? '';
        $flight_number = $parsed_LDM['flight_details']['flight_number'] ?? '';
        $flight_day = (int) $parsed_LDM['flight_details']['date'] ?? '';
        $flight_date = $parsed_LDM['flight_details']['flight_date'] ?? date('Y-m-d');

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flight_datetime_carbon = Carbon::parse($flight_date)->setTimeFromTimeString($received_time);
        $flight_datetime = $flight_datetime_carbon->toDateTimeString();

        $aircraft_reg = $parsed_LDM['flight_details']['aircraft_reg'] ?? '';
        $flightIdentifier = $parsed_LDM['flight_details']['call_sign'] . '/' . $flight_day;
        $flightInfo = $parsed_LDM['flight_details']['call_sign'];
        $destination = $parsed_LDM['load_details'][0]['destination'] ?? '';
        $pax_counts = $parsed_LDM['load_details'][0]['pax_counts'] ?? array();
        $compartment_weights = $parsed_LDM['load_details'][0]['compartment_weights'] ?? array();
        $total_dead_weight = $parsed_LDM['load_details'][0]['total_dead_weight'] ?? 0;
        $baggage = $parsed_LDM['supplementary_info'][0]['baggage'] ?? array();

        $classInfo = $parsed_LDM['flight_details']['class_info'] ?? [];

        $cargo = $parsed_LDM['supplementary_info'][0]['cargo'] ?? array();
        $crew = $parsed_LDM['flight_details']['crew'] ?? '';
        $cargo_in_cabin = $parsed_LDM['load_details'][0]['cargo_in_cabin'] ?? 0;
        $deadhead_crew = $parsed_LDM['load_details'][0]['deadhead_crew'] ?? 0;
        $mail = $parsed_LDM['supplementary_info'][0]['mail'] ?? array();

        $fuel = $parsed_LDM['fuel'] ?? '';

        $pax_c = $parsed_LDM['load_details'][0]['pax_c'] ?? '';
        $pax_y = $parsed_LDM['load_details'][0]['pax_y'] ?? '';

        $pax_w = $parsed_LDM['load_details'][0]['pax_w'] ?? '';
        $pax_f = $parsed_LDM['load_details'][0]['pax_f'] ?? '';
        $arrival_airportId = getAirportIdByIataCode($destination);

        $airline_iata = substr($flightInfo, 0, 2);
        $airline_icao = substr($flightInfo, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $db_airline_icao = $airline ? $airline->icao : null;
        $db_airline_iata = $airline ? $airline->iata : $airline_iata;
        $charCount = 2;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }
        $flight_info_new = trim($db_airline_iata . ' ' . ltrim(substr($flightInfo, $charCount), 0));
        $airline_iata = $airline ? $airline->iata : null;
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flight_day;
        $flight = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flight_date)->toDateString())
            ->where(function ($query) use ($arrival_airportId) {
                if ($arrival_airportId) {
                    $query->where('arrival_airport_id', $arrival_airportId)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        if ($flight) {
            $flight->pax_inf_actual = isset($pax_counts['infant']) ? $pax_counts['infant'] : null;
            $flight->pax_adults_actual = isset($pax_counts['adult']) ? $pax_counts['adult'] : null;
            $flight->pax_m_actual = isset($pax_counts['male']) ? $pax_counts['male'] : null;
            $flight->pax_f_actual = isset($pax_counts['female']) ? $pax_counts['female'] : null;
            $flight->pax_ch_actual = isset($pax_counts['child']) ? $pax_counts['child'] : null;
            $flight->crew = $crew;
            $flight->deadhead_crew = $deadhead_crew;
            $flight->cargo_in_cabin = $cargo_in_cabin;
            $flight->fuel = $fuel;
            $flight->pax_c_actual = $pax_c;
            $flight->pax_y_actual = $pax_y;
            $flight->pax_w_actual = $pax_w;
            $flight->pax_a_actual = $pax_f;

            /*if($flight->created_by_email == 0) {
                $flight->edited_by_email = 1;
            }*/

            if ($flight->created_by_email == 0) {
                $flight->created_by_email = 13;
            } else if ($flight->created_by_email == 1) {
                $flight->created_by_email = 13;
            }

            foreach ($classInfo as $class) {
                $type = strtoupper($class['type'] ?? ''); // Assuming the type is either 'C', 'Y', 'W', 'F'
                switch ($type) {
                    case 'J':
                        $flight->capacity_j = $class['custom_format'] ?? null;
                        break;
                    case 'C':
                        $flight->capacity_c = $class['custom_format'] ?? null;
                        break;
                    case 'W':
                        $flight->capacity_w = $class['custom_format'] ?? null;
                        break;

                    case 'Y':
                        $flight->capacity_y = $class['custom_format'] ?? null;
                        break;
                    case 'M':
                        $flight->capacity_m = $class['custom_format'] ?? null;
                        break;
                    case 'F':
                        $flight->capacity_f = $class['custom_format'] ?? null;
                        break;
                    case 'S':
                        $flight->capacity_s = $class['custom_format'] ?? null;
                        break;
                    case 'R':
                        $flight->capacity_r = $class['custom_format'] ?? null;
                        break;
                    default:
                        break;
                }
            }

            if ($total_dead_weight) {
                $flight->cmp_total_wt = $total_dead_weight;
            }

            /*Skipped - Need to re-adjust according to sub-comparments */
            /*if (isset($compartment_weights) && is_array($compartment_weights)) {
                $flight->cmp_total_wt = $total_dead_weight;
                foreach ($compartment_weights as $compartment_weight) {
                    list($compartment, $weight) = explode('/', $compartment_weight, 2);
                    if($compartment) {
                        $attributeName = "cmp_{$compartment}_wt";
                        $flight->$attributeName = $weight;
                    }
                }
            }*/

            if (isset($baggage) && is_array($baggage)) {
                $flight->baggage_pcs = $baggage['pieces'] ?? null;
                list($baggage_weight, $unit) = isset($baggage['weight']) ? explode('.', $baggage['weight'], 2) + [null, null] : [null, null];
                $flight->baggage = $baggage_weight ?? null;
            }
            if (isset($cargo) && is_array($cargo)) {
                $flight->cargo_pcs = $cargo['pieces'] ?? null;
                list($cargo_weight, $unit) = isset($cargo['weight']) ? explode('.', $cargo['weight'], 2) + [null, null] : [null, null];
                $flight->cargo = $cargo_weight ?? null;
            }
            if (isset($mail) && is_array($mail)) {
                // $flight->mail_pcs = $mail['pieces'] ?? null;
                // list($mail_weight, $unit) = isset($mail['weight']) ? explode('.', $mail['weight'], 2) + [null, null] : [null, null];
                $flight->mail = $mail['weight'] ?? null;
            }

            if ($airline_iata && $aircraft_reg) {
                $airline_id = getAirlineIdByIataCode($airline_iata);
                $aircraft = registerAircraft($aircraft_reg, $airline_id);
                $flight->aircraft_id = $aircraft->id ?? null;
            }
            $flight->save();
        } else {
            $airline_id = getAirlineIdByIataCode($airline_iata);

            $aircraft = registerAircraft($aircraft_reg, $airline_id);
            $insertData = [
                'flight_info' => $flight_info_new,
                'flight_day' => $flight_day,
                'flight_identifier' => $flight_identifier,
                'ldm' => 1,
                'created_by_email' => 1,
                'flight_datetime' => $flight_datetime,
                'aircraft_id' => !empty($aircraft)?$aircraft->id:null,
                'airline_id' => $airline_id,
                'arrival_airport_id' => $arrival_airportId,
                'pax_inf_actual' => isset($pax_counts['infant']) ? $pax_counts['infant'] : null,
                'pax_adults_actual' => isset($pax_counts['adult']) ? $pax_counts['adult'] : null,
                'pax_m_actual' => isset($pax_counts['male']) ? $pax_counts['male'] : null,
                'pax_f_actual' => isset($pax_counts['female']) ? $pax_counts['female'] : null,
                'pax_ch_actual' => isset($pax_counts['child']) ? $pax_counts['child'] : null,
                'crew' => $crew,
                'deadhead_crew' => $deadhead_crew,
                'cargo_in_cabin' => $cargo_in_cabin,
                'fuel' => $fuel,
                'pax_c_actual' => $pax_c,
                'pax_y_actual' => $pax_y,
                'pax_w_actual' => $pax_w,
                'pax_a_actual' => $pax_f,
                'creation_source' => 'LDM',
                'created_at' => now()->toDateString(),
            ];
            $flight = Flight::create($insertData);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;

            foreach ($classInfo as $class) {
                $type = strtoupper($class['type'] ?? ''); // Assuming the type is either 'C', 'Y', 'W', 'F'
                switch ($type) {

                    case 'J':
                        $flight->capacity_j = $class['custom_format'] ?? null;
                        break;
                    case 'C':
                        $flight->capacity_c = $class['custom_format'] ?? null;
                        break;
                    case 'W':
                        $flight->capacity_w = $class['custom_format'] ?? null;
                        break;
                    case 'Y':
                        $flight->capacity_y = $class['custom_format'] ?? null;
                        break;
                    case 'M':
                        $flight->capacity_m = $class['custom_format'] ?? null;
                        break;
                    case 'F':
                        $flight->capacity_f = $class['custom_format'] ?? null;
                        break;
                    case 'S':
                        $flight->capacity_s = $class['custom_format'] ?? null;
                        break;
                    case 'R':
                        $flight->capacity_r = $class['custom_format'] ?? null;
                        break;
                    default:
                        break;
                }
            }

            if ($total_dead_weight) {
                $flight->cmp_total_wt = $total_dead_weight;
            }
            /* if (isset($compartment_weights) && is_array($compartment_weights)) {
                 $flight->cmp_total_wt = $total_dead_weight;
                 foreach ($compartment_weights as $compartment_weight) {
                     list($compartment, $weight) = explode('/', $compartment_weight, 2);
                     if($compartment) {
                         $attributeName = "cmp_{$compartment}_wt";
                         $flight->$attributeName = $weight;
                     }
                 }
             }*/

            if (isset($baggage) && is_array($baggage)) {
                $flight->baggage_pcs = $baggage['pieces'] ?? null;
                list($baggage_weight, $unit) = isset($baggage['weight']) ? explode('.', $baggage['weight'], 2) + [null, null] : [null, null];
                $flight->baggage = $baggage_weight ?? null;
            }
            if (isset($cargo) && is_array($cargo)) {
                $flight->cargo_pcs = $cargo['pieces'] ?? null;
                list($cargo_weight, $unit) = isset($cargo['weight']) ? explode('.', $cargo['weight'], 2) + [null, null] : [null, null];
                $flight->cargo = $cargo_weight ?? null;
            }
            if (isset($mail) && is_array($mail)) {
                $flight->mail_pcs = $mail['pieces'] ?? null;
                list($mail_weight, $unit) = isset($mail['weight']) ? explode('.', $mail['weight'], 2) + [null, null] : [null, null];
                $flight->mail = $mail_weight ?? null;
            }
            $flight->save();
        }

        // flightSequenceByFlightNumber($flight->flight_datetime);
        $attribute_message = [
            'flight_id' => $flight->id,
            'message_type' => $message->message_type,
            'message_id' => $message->id,
            'message' => $message->message,
            'is_arrival' => 0,
            'subject' => $message->subject ?? '',
            'source' => $message->source ?? '',
            'received_datetime' => $message->received_datetime,
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_at' => Carbon::now()->toDateTimeString()
        ];

        Messages::updateOrCreate(
            ['message' => $message->message, 'received_datetime' => $message->received_datetime],
            $attribute_message
        );
        $desiredDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
        updateRawMsgs($flightIdentifier, $desiredDate, $flight->id);
        updateImapStatus($message->id);

        $flight_sector = FlightSectorLdm::where('flight_id', $flight->id)
            ->first();

        if ($flight_sector) {

            if (!empty($loading_details) and count($loading_details) > 1) {
                foreach ($loading_details as $index => $detail) {
                    if ($index === 0) {
                        continue;
                    }
                    $detail['destination'];
                    if ($detail['destination']) {
                        $destination_airport_id = Airport::where('iata_code', $detail['destination'])
                            ->orWhere('icao_code', $detail['destination'])
                            ->orWhere('local_code', $detail['destination'])
                            ->value('id');
                    }


                    $pax_counts = $detail['pax_counts'] ?? array();
                    $destination = $detail['destination'] ?? '';
                    $cargo_in_cabin = $detail['cargo_in_cabin'] ?? 0;
                    $total_dead_weight = $detail['total_dead_weight'] ?? 0;
                    $pax_by_cabin = $detail['pax_by_cabin'] ?? 0;
                    $pax_c = ($detail['pax_c'] == '' ? '' : $detail['pax_c']);
                    $pax_y = ($detail['pax_y'] == '' ? '' : $detail['pax_y']);
                    $pax_w = ($detail['pax_w'] == '' ? '' : $detail['pax_w']);
                    $pax_f = ($detail['pax_f'] == '' ? '' : $detail['pax_f']);

                    $flight_sector->flight_id = $flight->id;
                    $flight_sector->arrival_id = $destination_airport_id;
                    $flight_sector->pax_m_actual = $pax_counts['male'];
                    $flight_sector->pax_f_actual = $pax_counts['female'];
                    $flight_sector->pax_ch_actual = $pax_counts['child'];
                    $flight_sector->pax_adults_actual = $pax_counts['adult'] ?? '-';
                    $flight_sector->pax_inf_actual = $pax_counts['infant'];
                    $flight_sector->cargo_in_cabin = $cargo_in_cabin;
                    $flight_sector->total_dead_weight = $total_dead_weight;
                    $flight_sector->pax_a_actual = $pax_f;
                    $flight_sector->pax_c_actual = $pax_c;
                    $flight_sector->pax_w_actual = $pax_w;
                    $flight_sector->pax_y_actual = $pax_y;
                    $flight_sector->save();
                    $flight_sector_id = $flight_sector->id ?? 0;
                }
            }

            $supplementary_info = $parsed_LDM['supplementary_info'] ?? null;
            if (!empty($supplementary_info) && isset($supplementary_info[1])) {
                $item = $supplementary_info[1];
                $item['destination'];
                if ($item['destination']) {
                    $destination_airport_id = Airport::where('iata_code', $item['destination'])
                        ->orWhere('icao_code', $item['destination'])
                        ->orWhere('local_code', $item['destination'])
                        ->value('id');
                }
                $baggage_pieces = $item['baggage']['pieces'] ?? '-';
                $baggage_weight = $item['baggage']['weight'] ?? '-';
                $cargo = $item['cargo'] ?? '-';
                $mail = $item['mail'] ?? '-';
                $transit = $item['transit'] ?? '-';
                $eic = $item['eic'] ?? '-';
                $flight_sector = FlightSectorLdm::where('id', $flight_sector_id)->first();
                $flight_sector->flight_id = $flight->id;
                $flight_sector->arrival_id = $destination_airport_id;
                $flight_sector->baggage_pcs = $baggage_pieces;
                $flight_sector->baggage = $baggage_weight;
                $flight_sector->cargo = $cargo;
                $flight_sector->eic = $eic;
                $flight_sector->mail = $mail;
                $flight_sector->save();
            }
        } else {

            if (!empty($loading_details) and count($loading_details) > 1) {
                foreach ($loading_details as $index => $detail) {
                    if ($index === 0) {
                        continue;
                    }
                    $detail['destination'];
                    if ($detail['destination']) {
                        $destination_airport_id = Airport::where('iata_code', $detail['destination'])
                            ->orWhere('icao_code', $detail['destination'])
                            ->orWhere('local_code', $detail['destination'])
                            ->value('id');
                    }


                    $pax_counts = $detail['pax_counts'] ?? array();
                    $destination = $detail['destination'] ?? '';
                    $cargo_in_cabin = $detail['cargo_in_cabin'] ?? 0;
                    $total_dead_weight = $detail['total_dead_weight'] ?? 0;
                    $pax_by_cabin = $detail['pax_by_cabin'] ?? 0;
                    $pax_c = ($detail['pax_c'] == '' ? '' : $detail['pax_c']);
                    $pax_y = ($detail['pax_y'] == '' ? '' : $detail['pax_y']);
                    $pax_w = ($detail['pax_w'] == '' ? '' : $detail['pax_w']);
                    $pax_f = ($detail['pax_f'] == '' ? '' : $detail['pax_f']);

                    $flight_sector = new FlightSectorLdm;
                    $flight_sector->flight_id = $flight->id;
                    $flight_sector->arrival_id = $destination_airport_id;
                    $flight_sector->pax_m_actual = $pax_counts['male'];
                    $flight_sector->pax_f_actual = $pax_counts['female'];
                    $flight_sector->pax_ch_actual = $pax_counts['child'];
                    $flight_sector->pax_adults_actual = $pax_counts['adult'] ?? '-';
                    $flight_sector->pax_inf_actual = $pax_counts['infant'];
                    $flight_sector->cargo_in_cabin = $cargo_in_cabin;
                    $flight_sector->total_dead_weight = $total_dead_weight;
                    $flight_sector->pax_a_actual = $pax_f;
                    $flight_sector->pax_c_actual = $pax_c;
                    $flight_sector->pax_w_actual = $pax_w;
                    $flight_sector->pax_y_actual = $pax_y;
                    $flight_sector->save();
                    $flight_sector_id = $flight_sector->id ?? 0;
                }
            }

            $supplementary_info = $parsed_LDM['supplementary_info'] ?? null;
            if (isset($supplementary_info[1]) && !empty($supplementary_info) && is_array($supplementary_info)) {
                $item = $supplementary_info[1];
                if ($item['destination']) {
                    $destination_airport_id = Airport::where('iata_code', $item['destination'])
                        ->orWhere('icao_code', $item['destination'])
                        ->orWhere('local_code', $item['destination'])
                        ->value('id');
                }
                $baggage_pieces = $item['baggage']['pieces'] ?? '-';
                $baggage_weight = $item['baggage']['weight'] ?? '-';
                $cargo = $item['cargo'] ?? '-';
                $mail = $item['mail'] ?? '-';
                $transit = $item['transit'] ?? '-';
                $eic = $item['eic'] ?? '-';
                $flight_sector = FlightSectorLdm::where('id', $flight_sector_id)->first();
                if ($flight_sector) {
                    $flight_sector->flight_id = $flight->id;
                    $flight_sector->arrival_id = $destination_airport_id;
                    $flight_sector->baggage_pcs = $baggage_pieces;
                    $flight_sector->baggage = $baggage_weight;
                    $flight_sector->cargo = $cargo;
                    $flight_sector->eic = $eic;
                    $flight_sector->mail = $mail;
                    $flight_sector->save();
                }
            }
        }
        return true;
    }
}

if (!function_exists('ParseLDMHandler')) {
    /**
     * Process parsed LDM message data and save only to FlightSectorLdm table
     * 
     * @param array $parsed_LDM The parsed LDM message data
     * @param object $message The message object containing metadata
     * @param int $flight_id The flight ID to associate the data with
     * @return bool Success status
     */
    function ParseLDMHandler($parsed_LDM, $message, $flight_id): bool
    {
        try {
            if (!isset($parsed_LDM['flight_details']) || empty($parsed_LDM['flight_details'])) {
                \Log::info('Flight details not found in LDM message', [
                    'message_id' => $message->id ?? null,
                    'flight_id' => $flight_id
                ]);
                return false;
            }

            $loading_details = $parsed_LDM['load_details'] ?? [];
            $supplementary_info = $parsed_LDM['supplementary_info'] ?? [];
            
            // Process multiple loading details (sectors)
            if (!empty($loading_details) && count($loading_details) > 1) {
                foreach ($loading_details as $index => $detail) {
                    if ($index === 0) {
                        continue; // Skip first sector (departure)
                    }
                    
                    $destination_airport_id = null;
                    if (!empty($detail['destination'])) {
                        $destination_airport_id = \App\Models\Admin\Airport::where('iata_code', $detail['destination'])
                            ->orWhere('icao_code', $detail['destination'])
                            ->orWhere('local_code', $detail['destination'])
                            ->value('id');
                    }

                    $pax_counts = $detail['pax_counts'] ?? [];
                    $compartment_weights = $detail['compartment_weights'] ?? [];
                    
                    // Prepare data for FlightSectorLdm
                    $sectorData = [
                        'flight_id' => $flight_id,
                        'arrival_id' => $destination_airport_id,
                        'pax_m_actual' => $pax_counts['male'] ?? null,
                        'pax_f_actual' => $pax_counts['female'] ?? null,
                        'pax_ch_actual' => $pax_counts['child'] ?? null,
                        'pax_adults_actual' => $pax_counts['adult'] ?? null,
                        'pax_inf_actual' => $pax_counts['infant'] ?? null,
                        'cargo_in_cabin' => $detail['cargo_in_cabin'] ?? null,
                        'total_dead_weight' => $detail['total_dead_weight'] ?? null,
                        'pax_a_actual' => $detail['pax_f'] ?? null,
                        'pax_c_actual' => $detail['pax_c'] ?? null,
                        'pax_w_actual' => $detail['pax_w'] ?? null,
                        'pax_y_actual' => $detail['pax_y'] ?? null,
                        'deadhead_crew' => $detail['deadhead_crew'] ?? null,
                    ];

                    // Handle compartment weights
                    if (isset($compartment_weights) && is_array($compartment_weights)) {
                        $sectorData['cmp_total_wt'] = $detail['total_dead_weight'] ?? null;
                        foreach ($compartment_weights as $compartment_weight) {
                            $parts = explode('/', $compartment_weight, 2);
                            if (count($parts) >= 2) {
                                $compartment = $parts[0];
                                $weight = $parts[1];
                                if ($compartment && is_numeric($compartment) && $compartment >= 1 && $compartment <= 5) {
                                    $sectorData["cmp_{$compartment}_wt"] = $weight;
                                }
                            }
                        }
                    }

                    // Create or update FlightSectorLdm record
                    $flightSector = \App\Models\FlightSectorLdm::updateOrCreate(
                        [
                            'flight_id' => $flight_id,
                            'arrival_id' => $destination_airport_id
                        ],
                        $sectorData
                    );

                    // Process supplementary info for this sector
                    if (!empty($supplementary_info) && isset($supplementary_info[$index])) {
                        $suppInfo = $supplementary_info[$index];
                        
                        $supplementaryData = [];
                        
                        if (isset($suppInfo['baggage'])) {
                            $supplementaryData['baggage_pcs'] = $suppInfo['baggage']['pieces'] ?? null;
                            $supplementaryData['baggage'] = $suppInfo['baggage']['weight'] ?? null;
                        }
                        
                        if (isset($suppInfo['cargo'])) {
                            $supplementaryData['cargo_pcs'] = $suppInfo['cargo']['pieces'] ?? null;
                            $supplementaryData['cargo'] = $suppInfo['cargo']['weight'] ?? null;
                        }
                        
                        if (isset($suppInfo['mail'])) {
                            $supplementaryData['mail_pcs'] = $suppInfo['mail']['pieces'] ?? null;
                            $supplementaryData['mail'] = $suppInfo['mail']['weight'] ?? null;
                        }
                        
                        $supplementaryData['eic'] = $suppInfo['eic'] ?? null;
                        $supplementaryData['transit'] = $suppInfo['transit'] ?? null;
                        $supplementaryData['eic_pcs'] = $suppInfo['eic_pcs'] ?? null;
                        $supplementaryData['transit_pcs'] = $suppInfo['transit_pcs'] ?? null;

                        // Update the flight sector with supplementary data
                        if (!empty($supplementaryData)) {
                            $flightSector->update($supplementaryData);
                        }
                    }
                }
            } else {
                // Handle single sector case
                $destination_airport_id = null;
                if (!empty($loading_details[0]['destination'])) {
                    $destination_airport_id = \App\Models\Admin\Airport::where('iata_code', $loading_details[0]['destination'])
                        ->orWhere('icao_code', $loading_details[0]['destination'])
                        ->orWhere('local_code', $loading_details[0]['destination'])
                        ->value('id');
                }

                $pax_counts = $loading_details[0]['pax_counts'] ?? [];
                $detail = $loading_details[0] ?? [];
                
                $sectorData = [
                    'flight_id' => $flight_id,
                    'arrival_id' => $destination_airport_id,
                    'pax_m_actual' => $pax_counts['male'] ?? null,
                    'pax_f_actual' => $pax_counts['female'] ?? null,
                    'pax_ch_actual' => $pax_counts['child'] ?? null,
                    'pax_adults_actual' => $pax_counts['adult'] ?? null,
                    'pax_inf_actual' => $pax_counts['infant'] ?? null,
                    'cargo_in_cabin' => $detail['cargo_in_cabin'] ?? null,
                    'total_dead_weight' => $detail['total_dead_weight'] ?? null,
                    'pax_a_actual' => $detail['pax_f'] ?? null,
                    'pax_c_actual' => $detail['pax_c'] ?? null,
                    'pax_w_actual' => $detail['pax_w'] ?? null,
                    'pax_y_actual' => $detail['pax_y'] ?? null,
                    'deadhead_crew' => $detail['deadhead_crew'] ?? null,
                ];

                // Create or update FlightSectorLdm record
                $flightSector = \App\Models\FlightSectorLdm::updateOrCreate(
                    [
                        'flight_id' => $flight_id,
                        'arrival_id' => $destination_airport_id
                    ],
                    $sectorData
                );

                // Process supplementary info
                if (!empty($supplementary_info[0])) {
                    $suppInfo = $supplementary_info[0];
                    
                    $supplementaryData = [];
                    
                    if (isset($suppInfo['baggage'])) {
                        $supplementaryData['baggage_pcs'] = $suppInfo['baggage']['pieces'] ?? null;
                        $supplementaryData['baggage'] = $suppInfo['baggage']['weight'] ?? null;
                    }
                    
                    if (isset($suppInfo['cargo'])) {
                        $supplementaryData['cargo_pcs'] = $suppInfo['cargo']['pieces'] ?? null;
                        $supplementaryData['cargo'] = $suppInfo['cargo']['weight'] ?? null;
                    }
                    
                    if (isset($suppInfo['mail'])) {
                        $supplementaryData['mail_pcs'] = $suppInfo['mail']['pieces'] ?? null;
                        $supplementaryData['mail'] = $suppInfo['mail']['weight'] ?? null;
                    }
                    
                    $supplementaryData['eic'] = $suppInfo['eic'] ?? null;
                    $supplementaryData['transit'] = $suppInfo['transit'] ?? null;

                    // Update the flight sector with supplementary data
                    if (!empty($supplementaryData)) {
                        $flightSector->update($supplementaryData);
                    }
                }
            }

            \Log::info('ParseLDMHandler: Successfully processed LDM message', [
                'flight_id' => $flight_id,
                'message_id' => $message->id ?? null
            ]);

            return true;
            
        } catch (\Exception $e) {
            \Log::error('ParseLDMHandler Error: ' . $e->getMessage(), [
                'flight_id' => $flight_id,
                'message_id' => $message->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}

if (!function_exists('MVTHandler')) {
    function MVTHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */

        if (!isset($parsedMessage['flight_info'])) {
            return true;
        }

        if (($message->message_type == "CPM" && substr($parsedMessage['flight_info'], 0, 2) === "AI") || ($message->message_type == "LDS" && $parsedMessage['msg_for'] == "AI")) {
            $aFlight = explode("/", $parsedMessage['flight_info']);
            $flightInfo = $aFlight[0];

            // $flightDay = (int) str_pad($aFlight[1], 2, "0", STR_PAD_LEFT);
            // $flightDate = $parsedMessage['flight_date'];
            $flightDateTime = Carbon::parse($message->received_datetime)->format('Y-m-d H:i:s');
            $flightDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
            $flightDay = (int) Carbon::parse($message->received_datetime)->format('d');

            $toTimezone = 'UTC';
            $destination_airport_timezone = "Asia/Calcutta";
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
            $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
            $flightDay = (int) Carbon::parse($flightDateTime)->format('d');


            $airline_iata = substr($flightInfo, 0, 2);
            $airline_icao = substr($flightInfo, 0, 3) ?? null;
            $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
            $airline_id = $airline ? $airline->id : null;
            $airline_iata = $airline ? $airline->iata : null;
            $db_airline_icao = $airline ? $airline->icao : null;
            $charCount = 2;
            if ($airline_icao === $db_airline_icao) {
                $charCount = 3;
            }

            $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flightInfo, $charCount), 0));
            $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
            

            $flight = Flight::select('id')->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
                ->where('flight_identifier', $flight_identifier)
                ->first();
            if (!empty($flight)) {
                $attribute_message = [
                    'flight_id' => $flight->id,
                    'message_type' => $message->message_type,
                    'message_id' => $message->id,
                    'message' => $raw_msg,
                    'subject' => $message->subject ?? '',
                    'source' => $message->source ?? '',
                    'received_datetime' => $message->received_datetime,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ];
                Messages::updateOrCreate(
                    ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                    $attribute_message
                );
                updateImapStatus($message->id);
            }
            return true;
        }

        $aFlight = explode("/", $parsedMessage['flight_info']);
        $flightInfo = $aFlight[0];
        $flightDay = (int) str_pad($aFlight[1], 2, "0", STR_PAD_LEFT);
        $flightDate = $parsedMessage['flight_date'];
        $airline_iata = substr($flightInfo, 0, 2);
        $airline_icao = substr($flightInfo, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        if ($airline_id == 16 || $airline_id == 18 || $airline_id == 24) {
            Airline::where('id', $airline_id)->update([
                'flag_mvt_ldm' => '1'
            ]);
            // if flag_mvt_ldm 1 it means that's pax details come from MVT , 1 is mvt and by default it's from ldm which status is 0
        }

        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flightInfo, $charCount), 0));
        $aircraft = "";
        if (isset($parsedMessage['aircraft_registration'])) {
            $aircraft = registerAircraft($parsedMessage['aircraft_registration'], $airline_id);
        }
        $destination_airport_code = $parsedMessage['destination'] ?? "";
        $final_destination_airport_code = $parsedMessage['final_destination'] ?? "";
        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        $actual_departure = $parsedMessage["actual_departure"] ?? null;
        $estimated_departure = $parsedMessage["estimated_departure"] ?? null;
        $estimated_arrival = $parsedMessage["estimated_arrival"] ?? null;
        $estimated_take_off_time = $parsedMessage["estimated_take_off_time"] ?? null;
        $actual_take_off_time = $parsedMessage["actual_take_off_time"] ?? null;
        $arrival_touchdown = $parsedMessage["arrival_touchdown"] ?? null;
        $arrival_onblock = $parsedMessage["arrival_onblock"] ?? null;
        $return_to_ramp = $parsedMessage["return_to_ramp"] ?? null;
        $forced_return = $parsedMessage["forced_return"] ?? null;
        $forced_onblock = $parsedMessage["forced_onblock"] ?? null;
        $desiredDate = $flightDate;
        $actual_departure_day = empty($parsedMessage["actual_departure_day"]) ? $flightDay : $parsedMessage["actual_departure_day"];
        $estimated_departure_day = empty($parsedMessage["estimated_departure_day"]) ? $flightDay : $parsedMessage["estimated_departure_day"];
        $estimated_take_off_time_day = empty($parsedMessage["estimated_take_off_time_day"]) ? $flightDay : $parsedMessage["estimated_take_off_time_day"];
        $actual_take_off_time_day = empty($parsedMessage["actual_take_off_time_day"]) ? $flightDay : $parsedMessage["actual_take_off_time_day"];
        $estimated_arrival_day = empty($parsedMessage["estimated_arrival_day"]) ? $flightDay : $parsedMessage["estimated_arrival_day"];
        $return_to_ramp_day = empty($parsedMessage["return_to_ramp_day"]) ? $flightDay : $parsedMessage["return_to_ramp_day"];
        $forced_return_day = empty($parsedMessage["forced_return_day"]) ? $flightDay : $parsedMessage["forced_return_day"];
        $forced_onblock_day = empty($parsedMessage["forced_onblock_day"]) ? $flightDay : $parsedMessage["forced_onblock_day"];
        $pax_mvt_total = $parsedMessage['number_of_passengers'] ?? null;
        $pax_mvt_inf = $parsedMessage['infants'] ?? null;
        $baggage_pieces = $parsedMessage['baggage_count'] ?? null;
        $flight_code = $parsedMessage['flight_code'] ?? null;

        $departure_date = dateFlight($estimated_departure_day, $flightDate);
        $arrival_date = !is_null($final_destination_airport_id) ? dateFlight($estimated_arrival_day, $flightDate) : null;
        $etd = !is_null($estimated_departure) ? dateTimeFlight($estimated_departure_day, $estimated_departure, $flightDate) : null;
        $atd = !is_null($actual_departure) ? dateTimeFlight($actual_departure_day, $actual_departure, $flightDate) : null;
        $abn = !is_null($actual_departure) ? dateTimeFlight($actual_take_off_time_day, $actual_take_off_time, $flightDate) : null;
        $etot = !is_null($actual_departure) ? dateTimeFlight($estimated_take_off_time_day, $estimated_take_off_time, $flightDate) : null;
        $eta = !is_null($estimated_arrival) ? dateTimeFlight($estimated_arrival_day, $estimated_arrival, $flightDate) : null;
        $tdn = !is_null($arrival_touchdown) ? dateTimeFlight($estimated_arrival_day, $arrival_touchdown, $flightDate) : null;
        $ata = !is_null($arrival_touchdown) ? dateTimeFlight($estimated_arrival_day, $arrival_onblock, $flightDate) : null;

        $rtr = !is_null($return_to_ramp) ? dateTimeFlight($return_to_ramp_day, $return_to_ramp, $flightDate) : null;
        $fr = !is_null($forced_return) ? dateTimeFlight($forced_return_day, $forced_return, $flightDate) : null;
        $frb = !is_null($forced_onblock) ? dateTimeFlight($forced_onblock_day, $forced_onblock, $flightDate) : null;

        $is_arrival = 0;

        if (isset($parsedMessage['arrival_touchdown']) and !empty($parsedMessage['arrival_touchdown'])) {
            $is_arrival = 1;
        } else if (isset($parsedMessage['arrival_onblock']) and !empty($parsedMessage['arrival_onblock'])) {
            $is_arrival = 1;
        }
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;

        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time',Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        if ($flight_exist) {

            $std = $flight_exist->std;

            $stdParse = Carbon::parse($std);
            $atdParss = Carbon::parse($atd);

            $isUpdateAtd = true;

            if ($atdParss->lessThan($stdParse)) {
                if ($stdParse->diffInHours($atdParss) <= 3) {
                    $isUpdateAtd = true;
                    // 3 ghanty se zyada chhota nahi hai -> update karo
                } else {
                    $isUpdateAtd = false;
                    // 3 ghanty se zyada chhota hai -> update NA karo
                }
            }

            if ($rtr) {
                // In-case of RR (Return to Ramp)
                $duplicate = $flight_exist->replicate([
                    'ldm',
                    'pnl',
                    'edited_by_email',
                    'std',
                    'ptd',
                    'etd',
                    'atd',
                    'abn',
                    'etot',
                    'sta',
                    'pta',
                    'eta',
                    'tdn',
                    'ata',
                    'capacity_f',
                    'capacity_c',
                    'capacity_j',
                    'capacity_w',
                    'capacity_s',
                    'capacity_y',
                    'capacity_m',
                    'pax_a_booked',
                    'pax_c_booked',
                    'pax_w_booked',
                    'pax_y_booked',
                    'pax_inf_booked',
                    'pax_a_actual',
                    'pax_c_actual',
                    'pax_w_actual',
                    'pax_y_actual',
                    'pax_jmp_actual',
                    'pax_inf_actual',
                    'pax_adults_actual',
                    'pax_m_actual',
                    'pax_f_actual',
                    'pax_ch_actual',
                    'pax_mvt_total',
                    'pax_mvt_inf',
                    'baggage',
                    'baggage_pcs',
                    'cargo',
                    'cargo_pcs',
                    'eic',
                    'mail',
                    'mail_pcs',
                    'fuel',
                    'crew',
                    'deadhead_crew',
                    'cargo_in_cabin',
                    'cmp_total_wt',
                    'cmp_1_wt',
                    'cmp_2_wt',
                    'cmp_3_wt',
                    'cmp_4_wt',
                    'cmp_5_wt',
                    'taxi',
                    'trip',
                    'eet',
                    'remark',
                    'gate',
                    'gate_dep',
                    'hex',
                    'pos',
                    'ckin_desk_no',
                    'ckin_secured',
                    'ckin_desk_used',
                    'secured_gate',
                    'ckin_opened',
                    'ckin_closed',
                    'bdg_gate_opened',
                    'bdg_gate_started',
                    'bdg_gate_completed',
                    'ckin_staff',
                    'gate_staff',
                    'spvr',
                    'spvr_remarks',
                    'flight_other',
                    'flight_ramp',
                    'flight_docs_check',
                    'flight_schedule_info',
                    'flight_booking_status',
                    'flight_special',
                    'create_type',
                    'transit',
                    'ctot',
                    'tobt',
                    'eibt',
                    'tsat',
                    'eic_pcs',
                    'transit_pcs',
                    'scrapper_failed',
                    'sdt_three_hours',
                    'note_1',
                    'note_2',
                    'cancellation_reason',
                    'cancellation_received_at',
                    'sod_completed',
                    'removal_reason'
                ]);
                if ($atd) {
                    $duplicate->atd = $atd;
                }
                if ($rtr) {
                    $duplicate->rtr = $rtr;
                }
                $duplicate->created_at = Carbon::now()->toDateTimeString();
                $duplicate->departure_airport_id = $destination_airport_id;
                $duplicate->arrival_airport_id = $destination_airport_id;
                $duplicate->arrival_date = $arrival_date;
                if ($eta) {
                    $duplicate->eta = $eta;
                }
                if (!$isUpdateAtd) {
                    $duplicate->atd = null;
                }
                $duplicate->save();
                $flight = $duplicate;
            } else if ($fr) {
                // In-case of FF (Forced Return)
                $duplicate = $flight_exist->replicate([
                    'ldm',
                    'pnl',
                    'edited_by_email',
                    'std',
                    'ptd',
                    'etd',
                    'atd',
                    'abn',
                    'etot',
                    'sta',
                    'pta',
                    'eta',
                    'tdn',
                    'ata',
                    'capacity_f',
                    'capacity_c',
                    'capacity_j',
                    'capacity_w',
                    'capacity_s',
                    'capacity_y',
                    'capacity_m',
                    'pax_a_booked',
                    'pax_c_booked',
                    'pax_w_booked',
                    'pax_y_booked',
                    'pax_inf_booked',
                    'pax_a_actual',
                    'pax_c_actual',
                    'pax_w_actual',
                    'pax_y_actual',
                    'pax_jmp_actual',
                    'pax_inf_actual',
                    'pax_adults_actual',
                    'pax_m_actual',
                    'pax_f_actual',
                    'pax_ch_actual',
                    'pax_mvt_total',
                    'pax_mvt_inf',
                    'baggage',
                    'baggage_pcs',
                    'cargo',
                    'cargo_pcs',
                    'eic',
                    'mail',
                    'mail_pcs',
                    'fuel',
                    'crew',
                    'deadhead_crew',
                    'cargo_in_cabin',
                    'cmp_total_wt',
                    'cmp_1_wt',
                    'cmp_2_wt',
                    'cmp_3_wt',
                    'cmp_4_wt',
                    'cmp_5_wt',
                    'taxi',
                    'trip',
                    'eet',
                    'remark',
                    'gate',
                    'gate_dep',
                    'hex',
                    'pos',
                    'ckin_desk_no',
                    'ckin_secured',
                    'ckin_desk_used',
                    'secured_gate',
                    'ckin_opened',
                    'ckin_closed',
                    'bdg_gate_opened',
                    'bdg_gate_started',
                    'bdg_gate_completed',
                    'ckin_staff',
                    'gate_staff',
                    'spvr',
                    'spvr_remarks',
                    'flight_other',
                    'flight_ramp',
                    'flight_docs_check',
                    'flight_schedule_info',
                    'flight_booking_status',
                    'flight_special',
                    'create_type',
                    'transit',
                    'ctot',
                    'tobt',
                    'eibt',
                    'tsat',
                    'eic_pcs',
                    'transit_pcs',
                    'scrapper_failed',
                    'sdt_three_hours',
                    'note_1',
                    'note_2',
                    'cancellation_reason',
                    'cancellation_received_at',
                    'sod_completed',
                    'removal_reason'
                ]);
                if ($fr) {
                    $duplicate->fr = $fr;
                }
                if ($frb) {
                    $duplicate->frb = $frb;
                }
                $duplicate->created_at = Carbon::now()->toDateTimeString();
                $duplicate->departure_airport_id = $destination_airport_id;
                $duplicate->arrival_airport_id = $destination_airport_id;
                $duplicate->arrival_date = $arrival_date;
                if (!$isUpdateAtd) {
                    $duplicate->atd = null;
                }
                $duplicate->save();
                $flight = $duplicate;
            } else {
                // Standard Update
                if ($final_destination_airport_id) {
                    $flight_exist->arrival_airport_id = $final_destination_airport_id;
                    $flight_exist->arrival_date = $arrival_date;
                }
                if ($destination_airport_id) {
                    $flight_exist->departure_airport_id = $destination_airport_id;
                }
                if ($etd) {
                    $flight_exist->etd = $etd;
                    /*if (!empty($flight_exist->sta)) {
                        $etd_time = Carbon::parse($etd);
                        $sta_time = Carbon::parse($flight_exist->sta);

                        // Sirf tab 2 ghante add kare jab ETD STA se bara ho
                        if ($etd_time->greaterThan($sta_time)) {
                            $flight_exist->sta = $etd_time->addHours(2)->format('Y-m-d H:i:s');
                        }
                    }*/
                }
                if ($atd && $isUpdateAtd) {
                    $flight_exist->atd = $atd;
                }
                if ($abn) {
                    $flight_exist->abn = $abn;
                }
                if ($etot) {
                    $flight_exist->etot = $etot;
                }
                if ($eta) {
                    $flight_exist->eta = $eta;
                }
                if ($tdn) {
                    $flight_exist->tdn = $tdn;
                }
                if ($ata) {
                    $flight_exist->ata = $ata;
                }
                if ($pax_mvt_total) {
                    $flight_exist->pax_mvt_total = $pax_mvt_total;
                    //Condition for easyjet
                    if (!empty($airline) && ($airline->iata == "U2" || $airline->iata == "EC")) {
                        $flight_exist->capacity_y = "Y" . $pax_mvt_total;
                        $flight_exist->pax_y_actual = $pax_mvt_total;
                    }
                }

                if ($pax_mvt_inf) {
                    $flight_exist->pax_mvt_inf = $pax_mvt_inf;
                }
                if ($baggage_pieces) {
                    $flight_exist->baggage_pcs = $baggage_pieces;
                }
                if ($pax_mvt_inf) {
                    $flight_exist->pax_inf_actual = $pax_mvt_inf;
                }
                if ($airline_id) {
                    $flight_exist->airline_id = $airline_id ?? 0;
                }

                if (!empty($aircraft)) {
                    if ($aircraft->aircraft_type_id) {
                        $flight_exist->aircraft_type_id = $aircraft->aircraft_type_id ?? null;
                    }

                    if ($aircraft->id) {
                        $flight_exist->aircraft_id = $aircraft->id ?? 0;
                    }
                }

                if ($departure_date) {
                    $flight_exist->departure_date = $departure_date;
                }
                if ($arrival_date) {
                    $flight_exist->arrival_date = $arrival_date;
                }

                if ($flight_exist->created_by_email == 0) {
                    $flight_exist->created_by_email = 13;
                } elseif ($flight_exist->created_by_email == 1) {
                    $flight_exist->created_by_email = 13;
                }

                $flight_exist->save();
                $flight = $flight_exist;
            }
        } else {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in mvt");
                return false;
            }
            $flightData = [
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDate,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => $aircraft->id ?? null,
                'aircraft_type_id' => $aircraft->aircraft_type_id ?? null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $departure_date,
                'arrival_date' => $arrival_date,
                'etd' => $etd,
                'atd' => $atd,
                'abn' => $abn,
                'etot' => $etot,
                'eta' => $eta,
                'tdn' => $tdn,
                'ata' => $ata,
                'pax_mvt_total' => $pax_mvt_total,
                'pax_mvt_inf' => $pax_mvt_inf,
                'baggage_pcs' => $baggage_pieces,
                // 'pax_y_actual'          => $pax_mvt_total,
                'pax_inf_actual' => $pax_mvt_inf,
                'creation_source' => 'MVT',
                'created_at' => $flightDate,
            ];
            if ($pax_mvt_total) {
                //Condition for easyjet
                if (!empty($airline) && ($airline->iata == "U2" || $airline->iata == "EC")) {
                    $flightData['capacity_y'] = "Y" . $pax_mvt_total;
                    $flightData['pax_y_actual'] = $pax_mvt_total;
                }
            }

            $flight = Flight::create($flightData);
            // $r = checkFRFlightExist($flightData);
            // if ($r) {
            // } else {
            //     return false;
            // }
        }

        $master_id = __get_flight_number($flight);
        $flight->master_id = $master_id;
        $flight->save();
        // flightSequenceByFlightNumber($flight->flight_datetime);


        if ($atd && $flight && Carbon::parse($atd)->greaterThan(Carbon::now())) {
            MessagesLog::insert([
                'flight_id' => $flight->id,
                'flight_info' => $flight_info_new,
                'message_id' => $message->id,
                'atd' => $atd,
                'ata' => $ata,
                'flight_datetime' => $flightDate,
                'comment' => 'ATD is greater than current time.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            Flight::where('id', $flight->id)->update([
                'atd' => null
            ]);
        }

        if ($ata && $flight && Carbon::parse($ata)->greaterThan(Carbon::now())) {
            MessagesLog::insert([
                'flight_id' => $flight->id,
                'flight_info' => $flight_info_new,
                'message_id' => $message->id,
                'atd' => $atd,
                'ata' => $ata,
                'flight_datetime' => $flightDate,
                'comment' => 'ATA is greater than current time.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            Flight::where('id', $flight->id)->update([
                'ata' => null
            ]);
        }

        if ($tdn && $flight && Carbon::parse($tdn)->greaterThan(Carbon::now())) {
            MessagesLog::insert([
                'flight_id' => $flight->id,
                'flight_info' => $flight_info_new,
                'message_id' => $message->id,
                'atd' => $atd,
                'ata' => $ata,
                'flight_datetime' => $flightDate,
                'comment' => 'TDN is greater than current time.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            Flight::where('id', $flight->id)->update([
                'tdn' => null
            ]);
        }

        if ($abn && $flight && Carbon::parse($abn)->greaterThan(Carbon::now())) {
            MessagesLog::insert([
                'flight_id' => $flight->id,
                'flight_info' => $flight_info_new,
                'message_id' => $message->id,
                'atd' => $atd,
                'ata' => $ata,
                'flight_datetime' => $flightDate,
                'comment' => 'ABN is greater than current time.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            Flight::where('id', $flight->id)->update([
                'abn' => null
            ]);
        }

        /*if($eta && $flight && Carbon::parse($eta)->greaterThan(Carbon::now())) {
            MessagesLog::insert([
                'flight_id'         => $flight->id,
                'flight_info'       => $flight_info_new,
                'message_id'        => $message->id,
                'atd'               => $atd,
                'ata'               => $ata,
                'flight_datetime'   => $flightDate,
                'comment'           => 'ETA is greater than current time.',
                'created_at'        => now(),
                'updated_at'        => now()
            ]);
            Flight::where('id', $flight->id)->update([
                'eta' => null
            ]);
        }*/

        if ($etd && $flight && !empty($flight->sta) && !empty($flight->std)) {
            $sta_datetime = Carbon::parse($flight->sta);
            $std_datetime = Carbon::parse($flight->std);
            if (Carbon::parse($etd)->greaterThan($sta_datetime)) {
                $sta_difference = Carbon::parse($std_datetime)->diffInMinutes($sta_datetime);
                if ($sta_difference > 0) {
                    MessagesLog::insert([
                        'flight_id' => $flight->id,
                        'flight_info' => $flight_info_new,
                        'message_id' => $message->id,
                        'atd' => $atd,
                        'ata' => $ata,
                        'flight_datetime' => $flightDate,
                        'comment' => 'ETD is greater than STA (' . $sta_difference . ' minutes).',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $update_file = Flight::find($flight->id);
                    $update_file->scheduled_arrival_time = Carbon::parse($etd)->addMinutes($sta_difference)->toDateTimeString();
                    $update_file->etd_sta = 1;
                    $update_file->saveQuietly();
                }
            }
        }

        $attribute_message = [
            'flight_id' => $flight->id,
            'message_type' => $parsedMessage['message_type'] ?? '',
            'message_id' => $message->id,
            'message' => $raw_msg,
            'is_arrival' => $is_arrival,
            'subject' => $message->subject ?? '',
            'source' => $message->source ?? '',
            'received_datetime' => $message->received_datetime,
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_at' => Carbon::now()->toDateTimeString()
        ];

        Messages::updateOrCreate(
            ['message' => $message->message, 'received_datetime' => $message->received_datetime],
            $attribute_message
        );
        updateRawMsgs($parsedMessage['flight_info'], $desiredDate, $flight->id);
        updateImapStatus($message->id);
        if (isset($parsedMessage['flight_delay']) and !empty($parsedMessage['flight_delay'])) {
            FlightDelays::where('flight_id', $flight->id)->delete();
            foreach ($parsedMessage['flight_delay'] as $delay) {
                updateDLMsgs([
                    'flight_id' => $flight->id,
                    'delay_type' => $delay['delay_type'] ?? '',
                    'delay_code' => $delay['delay_code'] ?? '',
                    'delay_date' => $delay['delay_time'] ?? '',
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString()
                ]);
            }
        }

        if (
            isset($parsedMessage['alpha_delay_code']) and !empty($parsedMessage['alpha_delay_code']) and
            !empty($parsedMessage['alpha_delay_time']) and ctype_alpha($parsedMessage['alpha_delay_code'])
        ) {
            FlightDelays::where('flight_id', $flight->id)->delete();
            updateDLMsgs([
                'flight_id' => $flight->id,
                'delay_type' => 'DL',
                'delay_code' => $parsedMessage['alpha_delay_code'] ?? '',
                'delay_date' => $parsedMessage['alpha_delay_time'] ?? '',
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString()
            ]);
        } else if (
            isset($parsedMessage['alpha_delay_code1']) and !empty($parsedMessage['alpha_delay_code1']) and
            isset($parsedMessage['alpha_delay_time1']) and !empty($parsedMessage['alpha_delay_time1']) and
            isset($parsedMessage['alpha_delay_code2']) and !empty($parsedMessage['alpha_delay_code2']) and
            isset($parsedMessage['alpha_delay_time2']) and !empty($parsedMessage['alpha_delay_time2'])
        ) {
            FlightDelays::where('flight_id', $flight->id)->delete();
            updateDLMsgs([
                'flight_id' => $flight->id,
                'delay_type' => 'DL',
                'delay_code' => $parsedMessage['alpha_delay_code1'] ?? '',
                'delay_date' => $parsedMessage['alpha_delay_time1'] ?? '',
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString()
            ]);
            updateDLMsgs([
                'flight_id' => $flight->id,
                'delay_type' => 'DL',
                'delay_code' => $parsedMessage['alpha_delay_code2'] ?? '',
                'delay_date' => $parsedMessage['alpha_delay_time2'] ?? '',
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString()
            ]);
        }
        return true;
    }
}

if (!function_exists("checkFRFlightExist")) {
    function checkFRFlightExist($flightDetail)
    {

        $departure_airport = Airport::select('id', 'iata_code', 'icao_code')->where('id', $flightDetail['departure_airport_id'])->first();

        $arrival_airport = Airport::select('id', 'iata_code', 'icao_code')->where('id', $flightDetail['arrival_airport_id'])->first();


        $date = $flightDetail['flight_datetime'];
        $date = Carbon::parse($date)->format('Y-m-d');
        $flight_info = strtolower(str_replace([' ', '-'], '', $flightDetail['flight_info']));
        try {
            $client = new Client();
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];
            $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
            $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight_info, $headers);
            $htmlContent = $client_response->getBody()->getContents();
            $crawler = new Crawler($htmlContent);

            // $flight_id_hex = !empty($crawler->filter('[data-flight]')->attr('data-flight')) ? $crawler->filter('[data-flight]')->attr('data-flight') : "";
            $flight_id_hex = '';
            $dataFlightNode = $crawler->filter('[data-flight]');
            if ($dataFlightNode->count() > 0) {
                $flight_id_hex = $dataFlightNode->attr('data-flight');
            }

            $table = $crawler->filter('#tbl-datatable');
            $data = [];
            if ($table->count() > 0) {
                $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                    if ($tr->filter('td')->count() > 0) {
                        $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                            return trim($td->text());
                        });
                        if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                            $data[] = [
                                'date' => $rowData[2] ?? '-',
                                'from' => $rowData[3] ?? '-',
                                'to' => $rowData[4] ?? '-',
                                'aircraft' => $rowData[5] ?? '', //aircraft_type
                                'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                            ];
                        }
                    }
                });
            }
            $data = collect($data);
            if ($data->isNotEmpty()) {
                $pattern = '/\((.*?)\)/';
                $data = $data->map(function ($item) use ($pattern) {
                    $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];

                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                    if (is_numeric($item['aircraft_reg'])) {
                        $item['aircraft_reg'] = "";
                    }

                    $new_tdn = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Unknown') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Canceled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'cancelled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'Diverted to') !== false) {
                        $new_tdn = $item['tdn'];
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    return $item;
                });
                if (!empty($departure_airport)) {
                    $data = $data->where("from", $departure_airport->iata_code);
                }
                if (!empty($arrival_airport)) {
                    $data = $data->where("to", $arrival_airport->iata_code);
                }

                $datum = $data->where('date', $date)->first();
                if (isset($datum) && count($datum) > 0) {
                    return true;
                } else {
                    \Log::info("checkFRFlightExist empty 1 : " . json_encode($flightDetail));
                    return false;
                }
            } else {
                \Log::info("checkFRFlightExist Empty " . json_encode($flightDetail));
                return false;
            }
        } catch (Exception $e) {
            \Log::info('flightDiverted Error :' . json_encode($flightDetail) . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('PNLHandler')) {
    function PNLHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = true;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        $aircraft_config = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time',Carbon::parse($flightDateTime)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        /*if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PNLHandler");
                return false;
            }
            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching PNL',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            return true;
            // $flight_exist = Flight::where('flight_info', $flight_info_new)
            //     ->where('flight_day', $flightDay)
            //     ->whereDate('flight_datetime', $flightDate)
            //     ->where(function ($query) use ($destination_airport_id) {
            //         if ($destination_airport_id) {
            //             $query->where('departure_airport_id', $destination_airport_id)
            //                 ->orWhere('departure_airport_id', 0)
            //                 ->orWhereNull('departure_airport_id');
            //         }
            //     })
            //     ->where(function ($query) use ($final_destination_airport_id) {
            //         if ($final_destination_airport_id) {
            //             $query->where('arrival_airport_id', $final_destination_airport_id)
            //                 ->orWhere('arrival_airport_id', 0)
            //                 ->orWhereNull('arrival_airport_id');
            //         }
            //     })
            //     ->first();
        }*/
        if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'timezone')->where('id', $destination_airport_id)->first();
                $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                if ($destination_airport_timezone > 0) {
                    $flight_std = $flight_std->addHours($destination_airport_timezone);
                } else if ($destination_airport_timezone < 0) {
                    $flight_std = $flight_std->subHours($destination_airport_timezone);
                }
            }


            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDay = $flightDay - 1;
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                    ->whereDate('scheduled_departure_time', $flightDate)
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            /*if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }*/
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PNLHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 1,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'PNL',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            // flightSequenceByFlightNumber($flight->flight_datetime);
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists('PRLHandler')) {
    function PRLHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = false;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        // $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        $aircraft_config = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        // $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        // $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        // $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        // $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $departure_airport = "";
        $arrival_airport = "";
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $departure_airport = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->first();
            $destination_airport_id = $departure_airport->id;
        }

        if ($final_destination_airport_code) {
            $arrival_airport = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->first();
            $final_destination_airport_id = $arrival_airport->id;
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        //Convert TimeZone
        $flightDateTime = Carbon::parse($message->received_datetime)->format('Y-m-d H:i:s');
        $flightDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
        $flightDay = (int) Carbon::parse($message->received_datetime)->format('d');
        if (!empty($departure_airport) && ($departure_airport->handling_airport != 1)) {
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $destination_airport_timezone = $departure_airport->tz_database_time_zone ?? "";
            if (!empty($destination_airport_timezone)) {
                $toTimezone = 'UTC';
                $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
                $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
                $flightDay = (int) Carbon::parse($flightDateTime)->format('d');
            }
        }
        //Convert TimeZone
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('flight_datetime', Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PRLHandler");
                return false;
            }

            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching PRL',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('flight_datetime', Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
        }
        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'timezone')->where('id', $destination_airport_id)->first();
                $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                if ($destination_airport_timezone > 0) {
                    $flight_std = $flight_std->addHours($destination_airport_timezone);
                } else if ($destination_airport_timezone < 0) {
                    $flight_std = $flight_std->subHours($destination_airport_timezone);
                }
            }

            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDay = $flightDay - 1;
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flight_exist = Flight::where('flight_info', $flight_info_new)
                    ->where('flight_day', $flightDay)
                    ->whereDate('flight_datetime', $flightDate)
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                // $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            /*if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }*/
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PRLHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 2,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'PRL',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            // flightSequenceByFlightNumber($flight->flight_datetime);
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists("convertTimezone")) {
    function convertTimezone($dateTime, $fromTimezone, $toTimezone, $format = 'Y-m-d H:i:s')
    {
        try {
            // Create DateTime object with the source timezone
            $date = new DateTime($dateTime, new DateTimeZone($fromTimezone));

            // Convert to destination timezone
            $date->setTimezone(new DateTimeZone($toTimezone));

            // Return formatted date-time
            return $date->format($format);
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}

if (!function_exists('PALHandler')) {
    function PALHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = true;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');

        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('flight_datetime',Carbon::parse($flightDateTime)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        /*if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PALHandler");
                return false;
            }
            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching PAL',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            
                ->whereDate('flight_datetime', $flightDateTime)
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
        }*/

        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'tz_database_time_zone')->where('id', $destination_airport_id)->first();

                $destination_airport_timezone = $destination_airport_timezone->tz_database_time_zone ?? "";
                if (!empty($destination_airport_timezone)) {
                    $toTimezone = 'UTC';
                    $flight_std = convertTimezone($flight_std, $destination_airport_timezone, $toTimezone);
                    $flight_std = Carbon::parse($flight_std);
                }
                // if ($destination_airport_timezone > 0) {
                //     $flight_std = $flight_std->addHours($destination_airport_timezone);
                // } else if ($destination_airport_timezone < 0) {
                //     $flight_std = $flight_std->subHours($destination_airport_timezone);
                // }
            }


            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flightDay = (int) Carbon::parse($flightDate)->format('d');

                $flightDateTime = $flightDate;
                $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                    ->whereDate('flight_datetime', Carbon::parse($flightDateTime)->toDateString())
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PALHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 3,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'created_at' => Carbon::now()->toDateTimeString(),
                'creation_source' => "PAL"
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            // flightSequenceByFlightNumber($flight->flight_datetime);

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists('CALHandler')) {
    function CALHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = true;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('flight_datetime', Carbon::parse($flightDate)->toDateString())
           
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();

        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        /*if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in CALHandler");
                return false;
            }

            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching CAL',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('flight_datetime', $flightDate)
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
        }*/
        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'timezone', 'tz_database_time_zone')->where('id', $destination_airport_id)->first();

                $destination_airport_timezone = $destination_airport_timezone->tz_database_time_zone ?? "";
                if (!empty($destination_airport_timezone)) {
                    $toTimezone = 'UTC';
                    $flight_std = convertTimezone($flight_std, $destination_airport_timezone, $toTimezone);
                    $flight_std = Carbon::parse($flight_std);
                }

                // $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                // if ($destination_airport_timezone > 0) {
                //     $flight_std = $flight_std->addHours($destination_airport_timezone);
                // } else if ($destination_airport_timezone < 0) {
                //     $flight_std = $flight_std->subHours($destination_airport_timezone);
                // }
            }

            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                // $flightDay = $flightDay - 1;
                // $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');

                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flightDay = (int) Carbon::parse($flightDate)->format('d');
                $flightDateTime = $flightDate;

                $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                    ->whereDate('flight_datetime', Carbon::parse($flightDate)->toDateString())
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/
        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in CALHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 4,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'created_at' => Carbon::now()->toDateTimeString(),
                'creation_source' =>    'CAL'
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            // flightSequenceByFlightNumber($flight->flight_datetime);

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            updateImapStatus($message->id);
        }

        return true;
    }
}

if (!function_exists('PSMHandler')) {
    function PSMHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = false;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';

        // $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        // $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');

        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        // $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $departure_airport = "";
        $arrival_airport = "";
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $departure_airport = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->first();
            $destination_airport_id = $departure_airport->id;
        }

        if ($final_destination_airport_code) {
            $arrival_airport = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->first();
            $final_destination_airport_id = $arrival_airport->id;
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        //Convert TimeZone
        $flightDateTime = Carbon::parse($message->received_datetime)->format('Y-m-d H:i:s');
        $flightDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
        $flightDay = (int) Carbon::parse($message->received_datetime)->format('d');
        if (!empty($departure_airport) && ($departure_airport->handling_airport != 1)) {
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $destination_airport_timezone = $departure_airport->tz_database_time_zone ?? "";
            if (!empty($destination_airport_timezone)) {
                $toTimezone = 'UTC';
                $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
                $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
                $flightDay = (int) Carbon::parse($flightDateTime)->format('d');
            }
        }
        //Convert TimeZone
      
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PSMHandler");
                return false;
            }
            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching PSM',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            if (!empty($message)) {
                IMAPMsgs::where("id",$message->id)->delete();
            }
            $message->delete();
            return true;
            /*$flight_exist = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('scheduled_departure_time',Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();*/
        }
        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'timezone')->where('id', $destination_airport_id)->first();
                $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                if ($destination_airport_timezone > 0) {
                    $flight_std = $flight_std->addHours($destination_airport_timezone);
                } else if ($destination_airport_timezone < 0) {
                    $flight_std = $flight_std->subHours($destination_airport_timezone);
                }
            }

            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDay = $flightDay - 1;
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flight_exist = Flight::where('flight_info', $flight_info_new)
                    ->where('flight_day', $flightDay)
                    ->whereDate('flight_datetime', $flightDate)
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                // $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            /*if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }*/
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PSMHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 5,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'PSM',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            // flightSequenceByFlightNumber($flight->flight_datetime);

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];
            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists('PTMHandler')) {
    function PTMHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = false;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';

        // $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        // //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        // $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');

        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        // $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        // $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        // $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $departure_airport = "";
        $arrival_airport = "";
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $departure_airport = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->first();
            $destination_airport_id = $departure_airport->id;
        }

        if ($final_destination_airport_code) {
            $arrival_airport = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->first();
            $final_destination_airport_id = $arrival_airport->id;
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        //Convert TimeZone
        $flightDateTime = Carbon::parse($message->received_datetime)->format('Y-m-d H:i:s');
        $flightDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
        $flightDay = (int) Carbon::parse($message->received_datetime)->format('d');
        if (!empty($departure_airport) && ($departure_airport->handling_airport != 1)) {
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $destination_airport_timezone = $departure_airport->tz_database_time_zone ?? "";
            if (!empty($destination_airport_timezone)) {
                $toTimezone = 'UTC';
                $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
                $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
                $flightDay = (int) Carbon::parse($flightDateTime)->format('d');
            }
        }
        //Convert TimeZone
        $currentMonth = Carbon::now('UTC')->month;
        $currentYear  = Carbon::now('UTC')->year;
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();

        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PTMHandler");
                return false;
            }

            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching PTM',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);
            $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
        }
        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            if ($destination_airport_id) {
                $destination_airport_timezone = Airport::select('id', 'timezone')->where('id', $destination_airport_id)->first();
                $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                if ($destination_airport_timezone > 0) {
                    $flight_std = $flight_std->addHours($destination_airport_timezone);
                } else if ($destination_airport_timezone < 0) {
                    $flight_std = $flight_std->subHours($destination_airport_timezone);
                }
            }

            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDay = $flightDay - 1;
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flight_exist = Flight::where('flight_info', $flight_info_new)
                    ->where('flight_day', $flightDay)
                    ->whereDate('flight_datetime', $flightDate)
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                // $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            // if ($flight_exist->created_by_email == 0) {
            //     $flight_exist->created_by_email = 13;
            // } elseif ($flight_exist->created_by_email == 1) {
            //     $flight_exist->created_by_email = 13;
            // }
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in PTMHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 6,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'PTM',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            // flightSequenceByFlightNumber($flight->flight_datetime);
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists('TPMHandler')) {
    function TPMHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = false;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';

        // $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        // $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');

        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        // $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        // $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        // $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));
        $flight_info_new_nospace = trim($airline_iata . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $departure_airport = "";
        $arrival_airport = "";
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $departure_airport = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->first();
            $destination_airport_id = $departure_airport->id;
        }
        if ($final_destination_airport_code) {
            $arrival_airport = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->first();
            $final_destination_airport_id = $arrival_airport->id;
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        //Convert TimeZone
        $flightDateTime = Carbon::parse($message->received_datetime)->format('Y-m-d H:i:s');
        $flightDate = Carbon::parse($message->received_datetime)->format('Y-m-d');
        $flightDay = (int) Carbon::parse($message->received_datetime)->format('d');
        if (!empty($departure_airport) && ($departure_airport->handling_airport != 1)) {
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $destination_airport_timezone = $departure_airport->tz_database_time_zone ?? "";
            if (!empty($destination_airport_timezone)) {
                $toTimezone = 'UTC';
                $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
                $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
                $flightDay = (int) Carbon::parse($flightDateTime)->format('d');
            }
        } elseif (!empty($arrival_airport) && ($arrival_airport->handling_airport == 1)) {
            $flightDateTimeParse = Carbon::parse($flightDateTime);
            $destination_airport_timezone = $arrival_airport->tz_database_time_zone ?? "";
            if (!empty($destination_airport_timezone)) {
                $toTimezone = 'UTC';
                $flightDateTime = convertTimezone($flightDateTimeParse, $destination_airport_timezone, $toTimezone);
                $flightDate = Carbon::parse($flightDateTime)->format("Y-m-d");
                $flightDay = (int) Carbon::parse($flightDateTime)->format('d');
            }
        }
        //Convert TimeZone

        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time',Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
        /*
         * ===========================
         * Generate Flight using CRF
         * ===========================
         */
        if (empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in TPMHandler");
                return false;
            }
            $crf_message_body = "CRF\n{$flight_info_new_nospace}/{$flightDay}";
            $new_message = IMAPMsgs::create([
                'message_type' => 'CRF',
                'message_no' => 0,
                'message' => utf8_encode($crf_message_body),
                'source' => 'System',
                'subject' => 'Generated By System for attaching TPM',
                'attachment' => "",
                'received_datetime' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $raw_crf_msg = $new_message->message ?? null;
            CRFHandler($new_message, $raw_crf_msg);

            $flight_exist = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('departure_airport_id', $destination_airport_id)
                            ->orWhere('departure_airport_id', 0)
                            ->orWhereNull('departure_airport_id');
                    }
                })
                ->where(function ($query) use ($final_destination_airport_id) {
                    if ($final_destination_airport_id) {
                        $query->where('arrival_airport_id', $final_destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
        }

        /*if ($flight_exist and $flight_exist->std) {
            $flight_std = Carbon::parse($flight_exist->std);
            $destination_airport_timezone = Airport::select('id', 'timezone')->where('id', $flight_exist->departure_airport_id)->first();

            if ($destination_airport_timezone) {
                $destination_airport_timezone = $destination_airport_timezone->timezone ?? 0;
                if ($destination_airport_timezone > 0) {
                    $flight_std = $flight_std->addHours($destination_airport_timezone);
                } else if ($destination_airport_timezone < 0) {
                    $flight_std = $flight_std->subHours($destination_airport_timezone);
                }
            }

            $currentflightDate = Carbon::parse($flightDate);
            if ($flight_std && !$flight_std->isSameDay($currentflightDate)) {
                $flightDay = $flightDay - 1;
                $flightDate = Carbon::parse($flightDate)->subDay()->format('Y-m-d');
                $flight_exist = Flight::where('flight_info', $flight_info_new)
                    ->where('flight_day', $flightDay)
                    ->whereDate('flight_datetime', $flightDate)
                    ->where(function ($query) use ($destination_airport_id) {
                        if ($destination_airport_id) {
                            $query->where('departure_airport_id', $destination_airport_id)
                                ->orWhere('departure_airport_id', 0)
                                ->orWhereNull('departure_airport_id');
                        }
                    })
                    ->where(function ($query) use ($final_destination_airport_id) {
                        if ($final_destination_airport_id) {
                            $query->where('arrival_airport_id', $final_destination_airport_id)
                                ->orWhere('arrival_airport_id', 0)
                                ->orWhereNull('arrival_airport_id');
                        }
                    })
                    ->first();
            }
        }*/

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                // $flight_exist->arrival_date = $flightDateTime;
            }
            /*if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }*/
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $isValid = airlineHandlingAirport($airline_id, $destination_airport_id, $final_destination_airport_id);
            if (!$isValid) {
                \Log::info("Not handling flight in TPMHandler");
                return false;
            }
            $flight = Flight::create([
                'pnl' => 7,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'TPM',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            // flightSequenceByFlightNumber($flight->flight_datetime);
            updateImapStatus($message->id);
        }
        return true;
    }
}

if (!function_exists('LIRHandler')) {
    function LIRHandler($parsedMessage, $message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $allowed_insert = false;
        $flight = null;
        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        //$aircraft_config                    = $parsedMessage['flight_details']['aircraft_config'] ?? '';
        $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }

        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;
        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();

        if ($flight_exist) {
            if ($final_destination_airport_id) {
                $flight_exist->arrival_airport_id = $final_destination_airport_id;
                $flight_exist->arrival_date = $flightDateTime;
            }
            if ($destination_airport_id) {
                $flight_exist->departure_airport_id = $destination_airport_id;
            }
            if ($flight_exist->created_by_email == 0) {
                $flight_exist->created_by_email = 13;
            } elseif ($flight_exist->created_by_email == 1) {
                $flight_exist->created_by_email = 13;
            }
            $flight_exist->save();
            $flight = $flight_exist;
        } else if ($allowed_insert && empty($flight_exist)) {
            $flight = Flight::create([
                'pnl' => 7,
                'flight_info' => $flight_info_new,
                'flight_day' => $flightDay,
                'flight_identifier' => $flight_identifier,
                'flight_datetime' => $flightDateTime,
                'created_by_email' => 1,
                'airline_id' => $airline_id,
                'aircraft_id' => null,
                'aircraft_type_id' => null,
                'departure_airport_id' => $destination_airport_id,
                'arrival_airport_id' => $final_destination_airport_id,
                'departure_date' => $flightDateTime,
                'arrival_date' => $flightDateTime,
                'etd' => null,
                'atd' => null,
                'abn' => null,
                'etot' => null,
                'eta' => null,
                'tdn' => null,
                'ata' => null,
                'creation_source' => 'LIR',
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);
            $master_id = __get_flight_number($flight);
            $flight->master_id = $master_id;
            $flight->save();
        }

        if ($flight) {
            // flightSequenceByFlightNumber($flight->flight_datetime);

            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            updateImapStatus($message->id);
        }
        return true;
    }
}

//Pending
if (!function_exists('LDSHandler')) {
    function LDSHandler($parsed_LDS, $message, $raw_msg): bool
    {
      
        if ((!isset($parsed_LDS) || empty($parsed_LDS)) || !isset($parsed_LDS['flight_date'])) {
            \Log::info('Flight details not found in LDS message ' . json_encode($message));
            return true;
        }
        $allowed_insert = false;

        // $flight = Flight::find($message->flight_id);
        // if (!$flight) {
        //     \Log::info('Flight not found in LDS message ' . json_encode($message));
        //     return true;
        // }
        $flight_sector_id = 0;
        $airline_iata = $parsed_LDS['airline_code'] ?? '';
        $flight_number = $parsed_LDS['flight'] ?? '';
        $flight_day = (int) $parsed_LDS['flight_day'] ?? '';
        $flight_date = $parsed_LDS['flight_date'] ?? '';

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');

        $flight_datetime_carbon = Carbon::parse($flight_date)->setTimeFromTimeString($received_time);
        $flight_datetime = $flight_datetime_carbon->toDateTimeString();


        // $flightIdentifier = $flight_number . '/' . $flight_day;
        $flightInfo = $flight_number;

        $destination = $parsed_LDS['to'] ?? '';
        $arrival_airportId = getAirportIdByIataCode($destination);
        $departure_airportId = getAirportIdByIataCode($parsed_LDS['from']);

        $airline_iata = substr($flightInfo, 0, 2);
        $airline_icao = substr($flightInfo, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();

        //AC Reg
        $aircraft = "";
        if (isset($parsed_LDS['a_c_reg'])) {
            $aircraft = registerAircraft($parsed_LDS['a_c_reg'], $airline?->id);
        }
        //AC Reg

        $db_airline_icao = $airline ? $airline->icao : null;
        $db_airline_iata = $airline ? $airline->iata : $airline_iata;
        $charCount = 2;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }
        $flight_info_new = trim($db_airline_iata . ' ' . ltrim(substr($flightInfo, $charCount), 0));
        $airline_iata = $airline ? $airline->iata : null;

        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flight_day;
        // dd($flight_identifier,Carbon::parse($flight_datetime)->toDateString());
        
        $flight = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flight_datetime)->toDateString())
            ->where(function ($query) use ($departure_airportId) {
                if ($departure_airportId) {
                    $query->where('departure_airport_id', $departure_airportId)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($arrival_airportId) {
                if ($arrival_airportId) {
                    $query->where('arrival_airport_id', $arrival_airportId)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();
            // dd($flight);
          
        if ($flight) {
            //Update existing flight with LDS data
            if (isset($parsed_LDS['pax_adults_actual'])) {
                $flight->pax_adults_actual = $parsed_LDS['pax_adults_actual'];
            }
            if (isset($parsed_LDS['cargo'])) {
                $flight->cargo = $parsed_LDS['cargo'];
            }
            if (isset($parsed_LDS['baggage'])) {
                $flight->baggage = $parsed_LDS['baggage'];
            }
            if (isset($parsed_LDS['crew'])) {
                $flight->crew = $parsed_LDS['crew'];
            }

            if (isset($aircraft) && !empty($aircraft)) {
                $flight->aircraft_id = $aircraft->id;
            }

            if ($flight->created_by_email == 0) {
                $flight->created_by_email = 13;
            } else if ($flight->created_by_email == 1) {
                $flight->created_by_email = 13;
            }

            $flight->save();
        } elseif ($allowed_insert ) {
            
            //Create new flight record
            $airline_id = $airline->id;

            $isValid = airlineHandlingAirport($airline_id, $departure_airportId, $arrival_airportId);
            if (!$isValid) {
                \Log::info("Not handling flight in LDSHandler");
                return false;
            }
            $flight = Flight::create([
                'airline_id' => $airline_id,
                'flight_info' => $flight_info_new,
                'flight_identifier' => $flight_identifier,
                'flight_day' => $flight_day,
                'lds' => 1,
                'created_by_email' => 1,
                'flight_datetime' => $flight_datetime,
                'arrival_airport_id' => $arrival_airportId,
                'departure_airport_id' => $departure_airportId,
                'departure_date' => $flight_datetime,
                'arrival_date' => $flight_datetime,
                'aircraft_id'   =>  !empty($aircraft)?$aircraft->id:null,
                'pax_adults_actual' => $parsed_LDS['pax_adults_actual'] ?? null,
                'cargo' => $parsed_LDS['cargo'] ?? null,
                'baggage' => $parsed_LDS['baggage'] ?? null,
                'crew'  =>  $parsed_LDS['crew']??null,
                'creation_source' => 'LDS',
                'created_at' => now()->toDateString(),
            ]);
            $master_id = __get_flight_number($flight);
            // dd($master_id); 
            $flight->master_id = $master_id;
            $flight->save();
        }
        if ($flight) {
            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => $message->message_type,
                'message_id' => $message->id,
                'message' => $message->message,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];

            $messageRecord = Messages::updateOrCreate(
                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                $attribute_message
            );
            updateImapStatus($message->id);
            // Handle Loadsheet record
            $existingRecord = Loadsheet::where('flight_id', $flight->id)->first();
            if ($existingRecord) {
                $loadsheetData = [
                    'message_id' => $message->id,
                    'flight_id' => $flight->id,
                    'from' => $parsed_LDS['from'] ?? null,
                    'to' => $parsed_LDS['to'] ?? null,
                    'flight' => $parsed_LDS['flight'] ?? null,
                    'a_c_reg' => $parsed_LDS['a_c_reg'] ?? null,
                    'ac_type' => $parsed_LDS['aircraft_type'] ?? null,
                    'version' => $parsed_LDS['version'] ?? null,
                    'crew' => $parsed_LDS['crew'] ?? null,
                    'flight_date' => $parsed_LDS['flight_date'] ? Carbon::createFromFormat('dMY', $parsed_LDS['flight_date'])->format('Y-m-d') : null,
                    'time' => $parsed_LDS['time'] ?? null,
                    'file_type' => $parsed_LDS['file_type'] ?? null,
                    'edno' => $parsed_LDS['edno'] ?? null,
                    'prepared_by' => $parsed_LDS['prepared_by_name'] ?? null,
                    'checked_by' => $parsed_LDS['checked_by'] ?? null,
                    'approved_by' => $parsed_LDS['approved_by'] ?? null,
                    'captains_name' => $parsed_LDS['captains_name'] ?? null,
                    'trip_fuel' => $parsed_LDS['trip_fuel'] ?? null,
                    'take_off_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                    'taxi_fuel' => $parsed_LDS['taxi_fuel'] ?? null,
                    'total_traffic_load' => $parsed_LDS['total_traffic_load'] ?? null,
                    'dry_operating_weight' => $parsed_LDS['dry_operating_weight'] ?? null,
                    'zero_fuel_weight_actual' => $parsed_LDS['zero_fuel_weight_actual'] ?? null,
                    'zero_fuel_weight_max' => $parsed_LDS['zero_fuel_weight_max'] ?? null,
                    'take_off_weight_actual' => $parsed_LDS['take_off_weight_actual'] ?? null,
                    'take_off_weight_max' => $parsed_LDS['take_off_weight_max'] ?? null,
                    'landing_weight_actual' => $parsed_LDS['landing_weight_actual'] ?? null,
                    'landing_weight_max' => $parsed_LDS['landing_weight_max'] ?? null,
                    'load_in_compartments' => $parsed_LDS['load_in_compartments'] ?? null,
                    'compartment_1' => $parsed_LDS['compartment_1'] ?? null,
                    'compartment_2' => $parsed_LDS['compartment_2'] ?? null,
                    'compartment_3' => $parsed_LDS['compartment_3'] ?? null,
                    'compartment_4' => $parsed_LDS['compartment_4'] ?? null,
                    'compartment_5' => $parsed_LDS['compartment_5'] ?? null,
                    'compartment_0' => $parsed_LDS['compartment_0'] ?? null,
                    'passenger_cabin_bag' => $parsed_LDS['passenger_cabin_bag'] ?? null,
                    'male' => $parsed_LDS['male'] ?? null,
                    'female' => $parsed_LDS['female'] ?? null,
                    'male_cabin_bag' => $parsed_LDS['male_cabin_bag'] ?? null,
                    'total_passengers' => $parsed_LDS['total_passengers'] ?? null,
                    'extra' => $parsed_LDS['extra'] ?? null,
                    'zone_seat_a' => $parsed_LDS['zone_seat_a'] ?? null,
                    'zone_seat_b' => $parsed_LDS['zone_seat_b'] ?? null,
                    'zone_seat_c' => $parsed_LDS['zone_seat_c'] ?? null,
                    'zone_seat_d' => $parsed_LDS['zone_seat_d'] ?? null,
                    'bi' => $parsed_LDS['bi'] ?? null,
                    'doi' => $parsed_LDS['doi'] ?? null,
                    'dli' => $parsed_LDS['dli'] ?? null,
                    'lizfw' => $parsed_LDS['lizfw'] ?? null,
                    'macdlw' => $parsed_LDS['macdlw'] ?? null,
                    'maczfw' => $parsed_LDS['maczfw'] ?? null,
                    'litow' => $parsed_LDS['litow'] ?? null,
                    'mactow' => $parsed_LDS['mactow'] ?? null,
                    'lilaw' => $parsed_LDS['lilaw'] ?? null,
                    'maclaw' => $parsed_LDS['maclaw'] ?? null,
                    'zfmac_1' => $parsed_LDS['zfmac_1'] ?? null,
                    'zfmac_2' => $parsed_LDS['zfmac_2'] ?? null,
                    'zfmac_3' => $parsed_LDS['zfmac_3'] ?? null,
                    'tomac_1' => $parsed_LDS['tomac_1'] ?? null,
                    'tomac_2' => $parsed_LDS['tomac_2'] ?? null,
                    'tomac_3' => $parsed_LDS['tomac_3'] ?? null,
                    'smlaa_si_dow' => $parsed_LDS['dow'] ?? null,
                    'smlaa_underload_before_lmc' => $parsed_LDS['smlaa_underload_before_lmc'] ?? null,
                    'smlaa_taxi_fuel' => $parsed_LDS['smlaa_taxi_fuel'] ?? null,
                    'smlaa_taxi_wgt' => $parsed_LDS['smlaa_taxi_wgt'] ?? null,
                    'smlaa_max' => $parsed_LDS['smlaa_max'] ?? null,
                    'smlaa_pantry_code' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                    'smlaa_ioannis_1' => $parsed_LDS['smlaa_ioannis_1'] ?? null,
                    'smlaa_ioannis_2' => $parsed_LDS['smlaa_ioannis_2'] ?? null,
                    'smlaa_ioannis_3' => $parsed_LDS['smlaa_ioannis_3'] ?? null,
                    'raw_message' => $raw_msg ?? null,
                    'processed_at' => now(),
                ];
                // Update existing record
                $existingRecord->update($loadsheetData);
            } else {
                // Create new record
                    $loadsheetData = [
                    'message_id' => $message->id,
                    'flight_id' => $flight->id,
                    'from' => $parsed_LDS['from'] ?? null,
                    'to' => $parsed_LDS['to'] ?? null,
                    'flight' => $parsed_LDS['flight'] ?? null,
                    'a_c_reg' => $parsed_LDS['a_c_reg'] ?? null,
                    'ac_type' => $parsed_LDS['aircraft_type'] ?? null,
                    'version' => $parsed_LDS['version'] ?? null,
                    'crew' => $parsed_LDS['crew'] ?? null,
                    'flight_date' => $parsed_LDS['flight_date'] ? Carbon::createFromFormat('dMY', $parsed_LDS['flight_date'])->format('Y-m-d') : null,
                    'time' => $parsed_LDS['time'] ?? null,
                    'file_type' => $parsed_LDS['file_type'] ?? null,
                    'edno' => $parsed_LDS['edno'] ?? null,
                    'prepared_by' => $parsed_LDS['prepared_by_name'] ?? null,
                    'checked_by' => $parsed_LDS['checked_by'] ?? null,
                    'approved_by' => $parsed_LDS['approved_by'] ?? null,
                    'captains_name' => $parsed_LDS['captains_name'] ?? null,
                    'trip_fuel' => $parsed_LDS['trip_fuel'] ?? null,
                    'take_off_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                    'taxi_fuel' => $parsed_LDS['taxi_fuel'] ?? null,
                    'total_traffic_load' => $parsed_LDS['total_traffic_load'] ?? null,
                    'dry_operating_weight' => $parsed_LDS['dry_operating_weight'] ?? null,
                    'zero_fuel_weight_actual' => $parsed_LDS['zero_fuel_weight_actual'] ?? null,
                    'zero_fuel_weight_max' => $parsed_LDS['zero_fuel_weight_max'] ?? null,
                    'take_off_weight_actual' => $parsed_LDS['take_off_weight_actual'] ?? null,
                    'take_off_weight_max' => $parsed_LDS['take_off_weight_max'] ?? null,
                    'landing_weight_actual' => $parsed_LDS['landing_weight_actual'] ?? null,
                    'landing_weight_max' => $parsed_LDS['landing_weight_max'] ?? null,
                    'load_in_compartments' => $parsed_LDS['load_in_compartments'] ?? null,
                    'compartment_1' => $parsed_LDS['compartment_1'] ?? null,
                    'compartment_2' => $parsed_LDS['compartment_2'] ?? null,
                    'compartment_3' => $parsed_LDS['compartment_3'] ?? null,
                    'compartment_4' => $parsed_LDS['compartment_4'] ?? null,
                    'compartment_5' => $parsed_LDS['compartment_5'] ?? null,
                    'compartment_0' => $parsed_LDS['compartment_0'] ?? null,
                    'passenger_cabin_bag' => $parsed_LDS['passenger_cabin_bag'] ?? null,
                    'male' => $parsed_LDS['male'] ?? null,
                    'female' => $parsed_LDS['female'] ?? null,
                    'male_cabin_bag' => $parsed_LDS['male_cabin_bag'] ?? null,
                    'total_passengers' => $parsed_LDS['total_passengers'] ?? null,
                    'extra' => $parsed_LDS['extra'] ?? null,
                    'zone_seat_a' => $parsed_LDS['zone_seat_a'] ?? null,
                    'zone_seat_b' => $parsed_LDS['zone_seat_b'] ?? null,
                    'zone_seat_c' => $parsed_LDS['zone_seat_c'] ?? null,
                    'zone_seat_d' => $parsed_LDS['zone_seat_d'] ?? null,
                    'bi' => $parsed_LDS['bi'] ?? null,
                    'doi' => $parsed_LDS['doi'] ?? null,
                    'dli' => $parsed_LDS['dli'] ?? null,
                    'lizfw' => $parsed_LDS['lizfw'] ?? null,
                    'macdlw' => $parsed_LDS['macdlw'] ?? null,
                    'maczfw' => $parsed_LDS['maczfw'] ?? null,
                    'litow' => $parsed_LDS['litow'] ?? null,
                    'mactow' => $parsed_LDS['mactow'] ?? null,
                    'lilaw' => $parsed_LDS['lilaw'] ?? null,
                    'maclaw' => $parsed_LDS['maclaw'] ?? null,
                    'zfmac_1' => $parsed_LDS['zfmac_1'] ?? null,
                    'zfmac_2' => $parsed_LDS['zfmac_2'] ?? null,
                    'zfmac_3' => $parsed_LDS['zfmac_3'] ?? null,
                    'tomac_1' => $parsed_LDS['tomac_1'] ?? null,
                    'tomac_2' => $parsed_LDS['tomac_2'] ?? null,
                    'tomac_3' => $parsed_LDS['tomac_3'] ?? null,
                    'smlaa_si_dow' => $parsed_LDS['dow'] ?? null,
                    'smlaa_underload_before_lmc' => $parsed_LDS['smlaa_underload_before_lmc'] ?? null,
                    'smlaa_taxi_fuel' => $parsed_LDS['smlaa_taxi_fuel'] ?? null,
                    'smlaa_taxi_wgt' => $parsed_LDS['smlaa_taxi_wgt'] ?? null,
                    'smlaa_max' => $parsed_LDS['smlaa_max'] ?? null,
                    'smlaa_pantry_code' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                    'smlaa_ioannis_1' => $parsed_LDS['smlaa_ioannis_1'] ?? null,
                    'smlaa_ioannis_2' => $parsed_LDS['smlaa_ioannis_2'] ?? null,
                    'smlaa_ioannis_3' => $parsed_LDS['smlaa_ioannis_3'] ?? null,
                    'raw_message' => $raw_msg ?? null,
                    'processed_at' => now(),
                ];
                Loadsheet::create($loadsheetData);
            }

            // Map the relevant data for TRC table
            $trcData = [
                'flight_id' => $flight->id,
                'pantry' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                'crew' => $parsed_LDS['crew'] ?? null,
                'dow' => $parsed_LDS['dow'] ?? null,
                'doi_trc' => $parsed_LDS['doi'] ?? null,
                'mtow' => $parsed_LDS['mtow'] ?? null,
                'rtow' => null, // Not found in FlightCommPDF data
                'eet' => $parsed_LDS['eet'] ?? null,
                'taxi' => $parsed_LDS['taxi_fuel'] ?? null,
                'tof_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                'trip' => $parsed_LDS['trip_fuel'] ?? null
            ];

            // Try to find existing TRC record
            $trc = TRC::where('flight_id', $flight->id)->first();
            if ($trc) {
                // Update existing record
                $trc->update(array_filter($trcData));
            } else {
                // Create new record
                TRC::create(array_filter($trcData));
            }

            $zoneData = [
                'flight_id' => $flight->id,
                'oa' => $parsed_LDS['zone_seat_a'] ?? null,
                'ob' => $parsed_LDS['zone_seat_b'] ?? null,
                'oc' => $parsed_LDS['zone_seat_c'] ?? null,
                'od' => $parsed_LDS['zone_seat_d'] ?? null,
                'oe' => $parsed_LDS['zone_seat_e'] ?? null,
            ];
            $zone = ZoneSeating::where('flight_id', $flight->id)->first();
            if ($zone) {
                $zone->update(array_filter($zoneData));
            } else {
                ZoneSeating::create($zoneData);
            }
        }

        return true;
    }
}


if (!function_exists('parseFlightDate')) {
    /**
     * Parse a flight date in format like '20OCT25' → '2025-10-20'
     *
     * @param  string  $value
     * @return string|null
     */
    function parseFlightDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $value = strtoupper(trim($value));

        $monthMap = [
            'JAN' => '01',
            'FEB' => '02',
            'MAR' => '03',
            'APR' => '04',
            'MAY' => '05',
            'JUN' => '06',
            'JUL' => '07',
            'AUG' => '08',
            'SEP' => '09',
            'OCT' => '10',
            'NOV' => '11',
            'DEC' => '12',
        ];

        if (preg_match('/(\d{2})([A-Z]{3})(\d{2})/', $value, $matches)) {
            $day = $matches[1];
            $month = $monthMap[$matches[2]] ?? null;
            $year = '20' . $matches[3]; // assume 20xx

            if ($month) {
                try {
                    return Carbon::createFromFormat('Y-m-d', "{$year}-{$month}-{$day}")
                        ->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            }
        }

        return null;
    }
}


if (!function_exists('LDSPDFHandler')) {
    function LDSPDFHandler($parsed_LDS, $message, $raw_msg,$flight): bool
    {
      
        $airline_iata = $parsed_LDS['airline_code'] ?? '';
        $flight_number = $parsed_LDS['flight'] ?? '';
        $flightInfo = $flight_number;

        $airline_iata = substr($flightInfo, 0, 2);
        $airline_icao = substr($flightInfo, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();

        $airline_iata = $airline ? $airline->iata : null;

        if ($flight) {
            if (isset($parsed_LDS['pax_adults_actual'])) {
                $flight->pax_adults_actual = $parsed_LDS['pax_adults_actual'];
            }
            if (isset($parsed_LDS['cargo'])) {
                $flight->cargo = $parsed_LDS['cargo'];
            }
            if (isset($parsed_LDS['baggage'])) {
                $flight->baggage = $parsed_LDS['baggage'];
            }
            if (isset($parsed_LDS['crew'])) {
                $flight->crew = $parsed_LDS['crew'];
            }

            $flight->save();
            $attribute_message = [
                'flight_id' => $flight->id,
                'message_type' => 'LDS',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => 'PDF',//$message->subject ?? '',
                'source' => 'PDF',//$message->source ?? '',
                'received_datetime' => now(),
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];
            // dd($attribute_message);

            $messageRecord = Messages::updateOrCreate(
                ['message' => $raw_msg, 'received_datetime' => now()],
                $attribute_message
            );
            updateImapStatus($message->id);
           // Handle Loadsheet record
            $existingRecord = Loadsheet::where('flight_id', $flight->id)->first();
            if ($existingRecord) {
                $loadsheetData = [
                    'message_id' => $message->id,
                    'flight_id' => $flight->id,
                    'from' => $parsed_LDS['from'] ?? null,
                    'to' => $parsed_LDS['to'] ?? null,
                    'flight' => $parsed_LDS['flight'] ?? null,
                    'a_c_reg' => $parsed_LDS['a_c_reg'] ?? null,
                    'ac_type' => $parsed_LDS['aircraft_type'] ?? null,
                    'version' => $parsed_LDS['version'] ?? null,
                    'crew' => $parsed_LDS['crew'] ?? null,
                    'flight_date' => parseFlightDate($parsed_LDS['flight_date']),
                    'time' => $parsed_LDS['time'] ?? null,
                    'file_type' => $parsed_LDS['file_type'] ?? null,
                    'edno' => $parsed_LDS['edno'] ?? null,
                    'prepared_by' => $parsed_LDS['prepared_by_name'] ?? null,
                    'checked_by' => $parsed_LDS['checked_by'] ?? null,
                    'approved_by' => $parsed_LDS['approved_by'] ?? null,
                    'captains_name' => $parsed_LDS['captains_name'] ?? null,
                    'trip_fuel' => $parsed_LDS['trip_fuel'] ?? null,
                    'take_off_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                    'taxi_fuel' => $parsed_LDS['taxi_fuel'] ?? null,
                    'total_traffic_load' => $parsed_LDS['total_traffic_load'] ?? null,
                    'dry_operating_weight' => $parsed_LDS['dry_operating_weight'] ?? null,
                    'zero_fuel_weight_actual' => $parsed_LDS['zero_fuel_weight_actual'] ?? null,
                    'zero_fuel_weight_max' => $parsed_LDS['zero_fuel_weight_max'] ?? null,
                    'take_off_weight_actual' => $parsed_LDS['take_off_weight_actual'] ?? null,
                    'take_off_weight_max' => $parsed_LDS['take_off_weight_max'] ?? null,
                    'landing_weight_actual' => $parsed_LDS['landing_weight_actual'] ?? null,
                    'landing_weight_max' => $parsed_LDS['landing_weight_max'] ?? null,
                    'load_in_compartments' => $parsed_LDS['load_in_compartments'] ?? null,
                    'compartment_1' => $parsed_LDS['compartment_1'] ?? null,
                    'compartment_2' => $parsed_LDS['compartment_2'] ?? null,
                    'compartment_3' => $parsed_LDS['compartment_3'] ?? null,
                    'compartment_4' => $parsed_LDS['compartment_4'] ?? null,
                    'compartment_5' => $parsed_LDS['compartment_5'] ?? null,
                    'compartment_0' => $parsed_LDS['compartment_0'] ?? null,
                    'passenger_cabin_bag' => $parsed_LDS['passenger_cabin_bag'] ?? null,
                    'male' => $parsed_LDS['male'] ?? null,
                    'female' => $parsed_LDS['female'] ?? null,
                    'male_cabin_bag' => $parsed_LDS['male_cabin_bag'] ?? null,
                    'total_passengers' => $parsed_LDS['total_passengers'] ?? null,
                    'extra' => $parsed_LDS['extra'] ?? null,
                    'zone_seat_a' => $parsed_LDS['zone_seat_a'] ?? null,
                    'zone_seat_b' => $parsed_LDS['zone_seat_b'] ?? null,
                    'zone_seat_c' => $parsed_LDS['zone_seat_c'] ?? null,
                    'zone_seat_d' => $parsed_LDS['zone_seat_d'] ?? null,
                    'bi' => $parsed_LDS['bi'] ?? null,
                    'doi' => $parsed_LDS['doi'] ?? null,
                    'dli' => $parsed_LDS['dli'] ?? null,
                    'lizfw' => $parsed_LDS['lizfw'] ?? null,
                    'macdlw' => $parsed_LDS['macdlw'] ?? null,
                    'maczfw' => $parsed_LDS['maczfw'] ?? null,
                    'litow' => $parsed_LDS['litow'] ?? null,
                    'mactow' => $parsed_LDS['mactow'] ?? null,
                    'lilaw' => $parsed_LDS['lilaw'] ?? null,
                    'maclaw' => $parsed_LDS['maclaw'] ?? null,
                    'zfmac_1' => $parsed_LDS['zfmac_1'] ?? null,
                    'zfmac_2' => $parsed_LDS['zfmac_2'] ?? null,
                    'zfmac_3' => $parsed_LDS['zfmac_3'] ?? null,
                    'tomac_1' => $parsed_LDS['tomac_1'] ?? null,
                    'tomac_2' => $parsed_LDS['tomac_2'] ?? null,
                    'tomac_3' => $parsed_LDS['tomac_3'] ?? null,
                    'smlaa_si_dow' => $parsed_LDS['dow'] ?? null,
                    'smlaa_underload_before_lmc' => $parsed_LDS['smlaa_underload_before_lmc'] ?? null,
                    'smlaa_taxi_fuel' => $parsed_LDS['smlaa_taxi_fuel'] ?? null,
                    'smlaa_taxi_wgt' => $parsed_LDS['smlaa_taxi_wgt'] ?? null,
                    'smlaa_max' => $parsed_LDS['smlaa_max'] ?? null,
                    'smlaa_pantry_code' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                    'smlaa_ioannis_1' => $parsed_LDS['smlaa_ioannis_1'] ?? null,
                    'smlaa_ioannis_2' => $parsed_LDS['smlaa_ioannis_2'] ?? null,
                    'smlaa_ioannis_3' => $parsed_LDS['smlaa_ioannis_3'] ?? null,
                    'raw_message' => $raw_msg ?? null,
                    'processed_at' => now(),
                ];
                  $existingRecord->update($loadsheetData);
               
            } else {
              
                // Create new record
                    $loadsheetData = [
                    'message_id' => $message->id,
                    'flight_id' => $flight->id,
                    'from' => $parsed_LDS['from'] ?? null,
                    'to' => $parsed_LDS['to'] ?? null,
                    'flight' => $parsed_LDS['flight'] ?? null,
                    'a_c_reg' => $parsed_LDS['a_c_reg'] ?? null,
                    'ac_type' => $parsed_LDS['aircraft_type'] ?? null,
                    'version' => $parsed_LDS['version'] ?? null,
                    'crew' => $parsed_LDS['crew'] ?? null,
                    'flight_date' => parseFlightDate($parsed_LDS['flight_date']),
                    'time' => $parsed_LDS['time'] ?? null,
                    'file_type' => $parsed_LDS['file_type'] ?? null,
                    'edno' => $parsed_LDS['edno'] ?? null,
                    'prepared_by' => $parsed_LDS['prepared_by_name'] ?? null,
                    'checked_by' => $parsed_LDS['checked_by'] ?? null,
                    'approved_by' => $parsed_LDS['approved_by'] ?? null,
                    'captains_name' => $parsed_LDS['captains_name'] ?? null,
                    'trip_fuel' => $parsed_LDS['trip_fuel'] ?? null,
                    'take_off_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                    'taxi_fuel' => $parsed_LDS['taxi_fuel'] ?? null,
                    'total_traffic_load' => $parsed_LDS['total_traffic_load'] ?? null,
                    'dry_operating_weight' => $parsed_LDS['dry_operating_weight'] ?? null,
                    'zero_fuel_weight_actual' => $parsed_LDS['zero_fuel_weight_actual'] ?? null,
                    'zero_fuel_weight_max' => $parsed_LDS['zero_fuel_weight_max'] ?? null,
                    'take_off_weight_actual' => $parsed_LDS['take_off_weight_actual'] ?? null,
                    'take_off_weight_max' => $parsed_LDS['take_off_weight_max'] ?? null,
                    'landing_weight_actual' => $parsed_LDS['landing_weight_actual'] ?? null,
                    'landing_weight_max' => $parsed_LDS['landing_weight_max'] ?? null,
                    'load_in_compartments' => $parsed_LDS['load_in_compartments'] ?? null,
                    'compartment_1' => $parsed_LDS['compartment_1'] ?? null,
                    'compartment_2' => $parsed_LDS['compartment_2'] ?? null,
                    'compartment_3' => $parsed_LDS['compartment_3'] ?? null,
                    'compartment_4' => $parsed_LDS['compartment_4'] ?? null,
                    'compartment_5' => $parsed_LDS['compartment_5'] ?? null,
                    'compartment_0' => $parsed_LDS['compartment_0'] ?? null,
                    'passenger_cabin_bag' => $parsed_LDS['passenger_cabin_bag'] ?? null,
                    'male' => $parsed_LDS['male'] ?? null,
                    'female' => $parsed_LDS['female'] ?? null,
                    'male_cabin_bag' => $parsed_LDS['male_cabin_bag'] ?? null,
                    'total_passengers' => $parsed_LDS['total_passengers'] ?? null,
                    'extra' => $parsed_LDS['extra'] ?? null,
                    'zone_seat_a' => $parsed_LDS['zone_seat_a'] ?? null,
                    'zone_seat_b' => $parsed_LDS['zone_seat_b'] ?? null,
                    'zone_seat_c' => $parsed_LDS['zone_seat_c'] ?? null,
                    'zone_seat_d' => $parsed_LDS['zone_seat_d'] ?? null,
                    'bi' => $parsed_LDS['bi'] ?? null,
                    'doi' => $parsed_LDS['doi'] ?? null,
                    'dli' => $parsed_LDS['dli'] ?? null,
                    'lizfw' => $parsed_LDS['lizfw'] ?? null,
                    'macdlw' => $parsed_LDS['macdlw'] ?? null,
                    'maczfw' => $parsed_LDS['maczfw'] ?? null,
                    'litow' => $parsed_LDS['litow'] ?? null,
                    'mactow' => $parsed_LDS['mactow'] ?? null,
                    'lilaw' => $parsed_LDS['lilaw'] ?? null,
                    'maclaw' => $parsed_LDS['maclaw'] ?? null,
                    'zfmac_1' => $parsed_LDS['zfmac_1'] ?? null,
                    'zfmac_2' => $parsed_LDS['zfmac_2'] ?? null,
                    'zfmac_3' => $parsed_LDS['zfmac_3'] ?? null,
                    'tomac_1' => $parsed_LDS['tomac_1'] ?? null,
                    'tomac_2' => $parsed_LDS['tomac_2'] ?? null,
                    'tomac_3' => $parsed_LDS['tomac_3'] ?? null,
                    'smlaa_si_dow' => $parsed_LDS['dow'] ?? null,
                    'smlaa_underload_before_lmc' => $parsed_LDS['smlaa_underload_before_lmc'] ?? null,
                    'smlaa_taxi_fuel' => $parsed_LDS['smlaa_taxi_fuel'] ?? null,
                    'smlaa_taxi_wgt' => $parsed_LDS['smlaa_taxi_wgt'] ?? null,
                    'smlaa_max' => $parsed_LDS['smlaa_max'] ?? null,
                    'smlaa_pantry_code' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                    'smlaa_ioannis_1' => $parsed_LDS['smlaa_ioannis_1'] ?? null,
                    'smlaa_ioannis_2' => $parsed_LDS['smlaa_ioannis_2'] ?? null,
                    'smlaa_ioannis_3' => $parsed_LDS['smlaa_ioannis_3'] ?? null,
                    'raw_message' => $raw_msg ?? null,
                    'processed_at' => now(),
                ];
              
                Loadsheet::create($loadsheetData);
            }
            // Map the relevant data for TRC table
            $trcData = [
                'flight_id' => $flight->id,
                'pantry' => $parsed_LDS['smlaa_pantry_code'] ?? null,
                'crew' => $parsed_LDS['crew'] ?? null,
                'dow' => $parsed_LDS['dow'] ?? null,
                'doi_trc' => $parsed_LDS['doi'] ?? null,
                'mtow' => $parsed_LDS['mtow'] ?? null,
                'rtow' => null, // Not found in FlightCommPDF data
                'eet' => $parsed_LDS['eet'] ?? null,
                'taxi' => $parsed_LDS['taxi_fuel'] ?? null,
                'tof_fuel' => $parsed_LDS['take_off_fuel'] ?? null,
                'trip' => $parsed_LDS['trip_fuel'] ?? null
            ];
            // Try to find existing TRC record
            $trc = TRC::where('flight_id', $flight->id)->first();
            if ($trc) {
                $trc->update(array_filter($trcData));
            } else {
                TRC::create(array_filter($trcData));
            }

            $zoneData = [
                'flight_id' => $flight->id,
                'oa' => $parsed_LDS['zone_seat_a'] ?? null,
                'ob' => $parsed_LDS['zone_seat_b'] ?? null,
                'oc' => $parsed_LDS['zone_seat_c'] ?? null,
                'od' => $parsed_LDS['zone_seat_d'] ?? null,
                'oe' => $parsed_LDS['zone_seat_e'] ?? null,
            ];
            $zone = ZoneSeating::where('flight_id', $flight->id)->first();
            if ($zone) {
                   $zone->update(array_filter($zoneData));
            } else {
                ZoneSeating::create($zoneData);
            }
        }
        return true;
    }
}

//Pending
if (!function_exists('CPMHandler')) {
    /**
     * Process CPM (Cargo/Pax Manifest) messages for flight cargo operations
     * 
     * @param array $parsedMessage The parsed message array containing flight and ULD data
     * @param array $message The raw message data
     * @param string $raw_msg The raw message string
     * @param int $flight_id The flight identifier
     * @return bool Success status
     */
    function CPMHandler($parsedMessage, $message, $raw_msg, $flight_id): bool
    {
       
        try {
            // Handle both old format (raw message parsing) and new format (parsed array)
            if (is_array($parsedMessage) && !empty($parsedMessage)) {
                // New format: Use the parsed message array
                return processParsedCpmMessage($parsedMessage, $flight_id,$message);
            }
            
            // Old format: Parse from raw message
            return processRawCpmMessage($message, $flight_id,$message);
            
        } catch (\Exception $e) {
            \Log::error('CPMHandler Error: ' . $e->getMessage(), [
                'flight_id' => $flight_id,
                'message' => $message,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}

if (!function_exists('processParsedCpmMessage')) {
    /**
     * Process already parsed CPM message array
     * 
     * @param array $parsedMessage The parsed message data
     * @param int $flight_id The flight identifier
     * @return bool Success status
     */
    function processParsedCpmMessage($parsedMessage, $flight_id,$message): bool
    {
        foreach ($parsedMessage as $messageData) {
            if (!isset($messageData['flight_no']) || !isset($messageData['ulds'])) {
                continue;
            }

            // Create or Update CPM main message
            $cpmMessage = CpmParsedMessage::updateOrCreate(
                ['flight_id' => $flight_id],
                [
                    'flight_no' => $messageData['flight_no'],
                    'day' => $messageData['day'] ?? null,
                    'airport' => $messageData['aircraft_registration'] ?? null,
                    'special_instructions' => $message['message'] ?? null,
                    'updated_at' => now(),
                ]
            );

            $parsedMessageId = $cpmMessage->id;

            // Process each ULD/position entry
            foreach ($messageData['ulds'] as $uldData) {
                $position = $uldData['position'] ?? null;
                
                if (!$position) {
                    continue;
                }

                // Handle status-only entries (N, NIL)
                if (isset($uldData['status'])) {
                    \DB::table('cpm_message_details')->updateOrInsert(
                        ['cpm_message_id' => $parsedMessageId, 'position' => $position],
                        [
                            'status' => strtoupper($uldData['status']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                    continue;
                }

                // Handle bulk cargo (position 5)
                if ($position == "5" && isset($uldData['bulk'])) {
                    // Delete old bulk rows for this message+position (to avoid duplicates)
                    \DB::table('cpm_message_details')
                        ->where('cpm_message_id', $parsedMessageId)
                        ->where('position', $position)
                        ->delete();

                    // Insert each bulk item
                    foreach ($uldData['bulk'] as $bulkItem) {
                        \DB::table('cpm_message_details')->insert([
                            'cpm_message_id' => $parsedMessageId,
                            'position' => $position,
                            'destination' => $bulkItem['destination'] ?? null,
                            'weight' => isset($bulkItem['weight']) ? (int) $bulkItem['weight'] : null,
                            'compartment' => $bulkItem['cargo'] ?? null,
                            'is_bulk' => true,
                            'remarks' => $uldData['remarks'] ?? null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    continue;
                }

                // Handle normal ULD entries
                \DB::table('cpm_message_details')->updateOrInsert(
                    ['cpm_message_id' => $parsedMessageId, 'position' => $position],
                    [
                        'uld' => $uldData['uld'] ?? null,
                        'destination' => $uldData['destination'] ?? null,
                        'weight' => isset($uldData['weight']) ? (int) $uldData['weight'] : null,
                        'compartment' => $uldData['cargo'] ?? null,
                        'remarks' => $uldData['remarks'] ?? null,
                        'is_bulk' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return true;
    }
}

if (!function_exists('processRawCpmMessage')) {
    /**
     * Process raw CPM message (legacy format)
     * 
     * @param array $message The raw message data
     * @param int $flight_id The flight identifier
     * @return bool Success status
     */
    function processRawCpmMessage($message, $flight_id): bool
    {
        if (stripos($message['message'], 'CPM') === false) {
            return true;
        }

        $lines = preg_split("/[\r\n]+/", trim($message['message']));

        // Flight header line (e.g. "EI352/20.EIDEK")
        $header = $lines[1] ?? null;
        if (!$header) {
            return false;
        }

        preg_match('/([A-Z0-9]+)\/(\d{2})\.(\w+)/', $header, $headerMatches);
        $flightNo = $headerMatches[1] ?? null;
        $day = $headerMatches[2] ?? null;
        $airport = $headerMatches[3] ?? null;

        // Create or Update CPM main message
        $parsedMessage = CpmParsedMessage::updateOrCreate(
            ['flight_id' => $flight_id],
            [
                'flight_no' => $flightNo,
                'day' => $day,
                'airport' => $airport,
                'special_instructions' => $message['message'],
                'updated_at' => now(),
            ]
        );

        $parsedMessageId = $parsedMessage->id;

        foreach (array_slice($lines, 2) as $line) {
            $line = trim($line);

            // Special Instructions
            if (str_starts_with($line, 'SI')) {
                \DB::table('cpm_message_details')->updateOrInsert(
                    ['cpm_message_id' => $parsedMessageId, 'remarks' => trim(str_replace('SI', '', $line))],
                    ['created_at' => now(), 'updated_at' => now()]
                );
                continue;
            }

            // Extra note without dash (e.g. "42/AKH43038BA/T5S")
            if (!str_starts_with($line, '-')) {
                $parts = explode('/', $line);
                \DB::table('cpm_message_details')->updateOrInsert(
                    ['cpm_message_id' => $parsedMessageId, 'position' => $parts[0] ?? null],
                    [
                        'uld' => $parts[1] ?? null,
                        'remarks' => $parts[2] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
                continue;
            }

            // Regular dash lines
            if (preg_match('/-(\d{2})\/(.+)/', $line, $matches)) {
                $position = $matches[1] ?? null;
                $data = explode('/', $matches[2]);

                // Handle NIL or N statuses
                if (in_array(strtoupper($data[0]), ['N', 'NIL'])) {
                    \DB::table('cpm_message_details')->updateOrInsert(
                        ['cpm_message_id' => $parsedMessageId, 'position' => $position],
                        [
                            'status' => strtoupper($data[0]),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                    continue;
                }

                // Handle Bulk (position 5) with multiple triplets
                if ($position == "5") {
                    $remarks = null;
                    // If last part has remarks (e.g. BL.BBC.VR3 → compartment=BL, remarks=BBC.VR3)
                    if (str_contains(end($data), '.')) {
                        $last = array_pop($data);
                        [$lastCompartment, $remarks] = explode('.', $last, 2);
                        $data[] = $lastCompartment;
                    }
                    // Delete old bulk rows for this message+position (to avoid duplicates)
                    \DB::table('cpm_message_details')
                        ->where('cpm_message_id', $parsedMessageId)
                        ->where('position', $position)
                        ->delete();

                    // Group into triplets → [destination, weight, compartment]
                    for ($i = 0; $i < count($data); $i += 3) {
                        if (!isset($data[$i + 2]))
                            continue; // skip incomplete triplets

                        \DB::table('cpm_message_details')->insert([
                            'cpm_message_id' => $parsedMessageId,
                            'position' => $position,
                            'destination' => $data[$i] ?? null,
                            'weight' => isset($data[$i + 1]) ? (int) $data[$i + 1] : null,
                            'compartment' => $data[$i + 2] ?? null,
                            'is_bulk' => true,
                            'remarks' => $remarks,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    continue;
                }

                // Normal ULD
                \DB::table('cpm_message_details')->updateOrInsert(
                    ['cpm_message_id' => $parsedMessageId, 'position' => $position],
                    [
                        'uld' => $data[0] ?? null,
                        'destination' => $data[1] ?? null,
                        'weight' => isset($data[2]) ? (int) $data[2] : null,
                        'compartment' => $data[3] ?? null,
                        'remarks' => $data[4] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return true;
    }
}

if (!function_exists('parseULD')) {
    function parseULD($uldNumber)
    {
        // Parse ULD number to extract type, serial, and airline code
        // Example: AKH67640BA -> type: AKH, serial: 67640, airline: BA
        $pattern = '/^([A-Z]{3})(\d{4,5})([A-Z]{2})$/';

        if (preg_match($pattern, $uldNumber, $matches)) {
            return [
                'uld_type' => $matches[1],
                'uld_serial' => $matches[2],
                'airline_code' => $matches[3],
            ];
        }

        // If pattern doesn't match, return empty values
        return [
            'uld_type' => '',
            'uld_serial' => '',
            'airline_code' => '',
        ];
    }
}

if (!function_exists('UCMHandler')) {
    function UCMHandler($parsedMessage, $message, $raw_msg): bool
    {
        if (stripos($message['message'], 'UCM') === false)
            return true;

        // Create parser instance
        $parser = new \App\Libraries\UCMMessageParser($message['message']);
        $parsedData = $parser->parse();

        // Extract flight details
        $flightDetails = [
            'flight_number' => $parsedData['flight_number'] ?? '',
            'flight_name' => substr($parsedData['flight_number'] ?? '', 0, 2),
            'flight_date' => now()->format('Y-m-d'),
            'registration' => $parsedData['registration'] ?? '',
            'airport_name' => $parsedData['departure'] ?? '',
        ];

        // Save flight
        $ucmMessage = \App\Models\UCMMessage::updateOrCreate(
            ['flight_id' => $message['flight_id']],
            [
                'flight_number' => $flightDetails['flight_number'],
                'flight_name' => $flightDetails['flight_name'],
                'flight_date' => $flightDetails['flight_date'],
                'registration' => $flightDetails['registration'],
                'airport_name' => $flightDetails['airport_name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $parsedMessageId = $ucmMessage->id;

        // ✅ Loop over inbound + outbound ULDS
        $uldMovements = array_merge(
            $parsedData['inbound'] ?? [],
            $parsedData['outbound'] ?? []
        );

        foreach ($uldMovements as $uld) {
            \App\Models\UCMUldMovement::updateOrCreate(
                [
                    'ucm_id' => $parsedMessageId,
                    'uld_number' => $uld['uld_number'] ?? '',
                ],
                [
                    'destination' => $parsedData['arrival'] ?? '',
                    'position' => $uld['position'] ?? '',
                    'uld_type' => $uld['uld_type'] ?? '',
                    'uld_serial' => $uld['uld_number'] ?? '',
                    'airline_code' => $uld['airline'] ?? '',
                    'updated_at' => now(),
                ]
            );
        }


        return true;
    }

}

if (!function_exists('CRFHandler')) {
    function CRFHandler($message, $raw_msg): bool
    {
        /*
         * ======================================
         * Adjusting new record for Flight tables
         * ======================================
         * */
        if (empty($raw_msg)) {
            return true;
        }

        $lines = explode("\n", $raw_msg);
        if (isset($lines[1]) and !empty($lines[1])) {
            insertCRFFlight($lines[1], $message, $raw_msg);
        }
        return true;
    }
}

if (!function_exists('DIVHandler')) {
    function DIVHandler($parsedMessage, $message, $raw_msg): bool
    {
        if (!isset($parsedMessage['flight_details']) || empty($parsedMessage['flight_details']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $flight_details = $parsedMessage['flight_details'] ?? [];
        $flight_number = $parsedMessage['flight_details']['flight_number'] ?? '';
        $flightDate = $parsedMessage['flight_details']['flight_date'] ?? date('Y-m-d');
        $flightDay = (int) $parsedMessage['flight_details']['flight_day'] ?? date('d');
        $destination_airport_code = $parsedMessage['flight_details']['destination'] ?? '';
        $final_destination_airport_code = $parsedMessage['flight_details']['final_destination'] ?? '';
        $airline_iata = substr($flight_number, 0, 2);
        $airline_icao = substr($flight_number, 0, 3) ?? null;
        $airline = Airline::where('iata', $airline_iata)->orWhere('icao', $airline_icao)->first();
        $airline_id = $airline ? $airline->id : null;
        $airline_iata = $airline ? $airline->iata : null;
        $db_airline_icao = $airline ? $airline->icao : null;
        $charCount = 2;
        $desiredDate = $flightDate;
        if ($airline_icao === $db_airline_icao) {
            $charCount = 3;
        }

        $received_time = Carbon::parse($message->received_datetime)->format('H:i:s');
        $flightDateTime = Carbon::parse($flightDate)->setTimeFromTimeString($received_time)->format('Y-m-d H:i:s');
        $flight_info_new = trim($airline_iata . ' ' . ltrim(substr($flight_number, $charCount), 0));

        $destination_airport_id = null;
        $final_destination_airport_id = null;
        $parsedMessage['received_datetime'] = $message->received_datetime;
        $estimated_arrival = $flight_details["estimated_arrival"] ?? null;
        $estimated_arrival_day = empty($flight_details["estimated_arrival_day"]) ? $flightDay : $flight_details["estimated_arrival_day"];
        $arrival_date = !is_null($final_destination_airport_id) ? dateFlight($estimated_arrival_day, $flightDate) : null;
        $eta = !is_null($estimated_arrival) ? dateTimeFlight($estimated_arrival_day, $estimated_arrival, $flightDate) : null;

        if ($destination_airport_code) {
            $destination_airport_id = Airport::where('iata_code', $destination_airport_code)
                ->orWhere('icao_code', $destination_airport_code)
                ->orWhere('local_code', $destination_airport_code)
                ->value('id');
        }

        if ($final_destination_airport_code) {
            $final_destination_airport_id = Airport::where('iata_code', $final_destination_airport_code)
                ->orWhere('icao_code', $final_destination_airport_code)
                ->orWhere('local_code', $final_destination_airport_code)
                ->value('id');
        }

        if ($destination_airport_id === $final_destination_airport_id) {
            $destination_airport_id = null;
        }
       
        $flight_identifier = preg_replace('/\s+/', '', $flight_info_new).'/'.$flightDay;

        $flight_exist = Flight::where('flight_identifier', $flight_identifier)
            ->whereDate('scheduled_departure_time', Carbon::parse($flightDate)->toDateString())
            ->where(function ($query) use ($destination_airport_id) {
                if ($destination_airport_id) {
                    $query->where('departure_airport_id', $destination_airport_id)
                        ->orWhere('departure_airport_id', 0)
                        ->orWhereNull('departure_airport_id');
                }
            })
            ->where(function ($query) use ($final_destination_airport_id) {
                if ($final_destination_airport_id) {
                    $query->where('arrival_airport_id', $final_destination_airport_id)
                        ->orWhere('arrival_airport_id', 0)
                        ->orWhereNull('arrival_airport_id');
                }
            })
            ->first();

        if (!$flight_exist) {
            $flight_exist2 = Flight::where('flight_identifier', $flight_identifier)
                ->whereDate('scheduled_departure_time',Carbon::parse($flightDate)->toDateString())
                ->where(function ($query) use ($destination_airport_id) {
                    if ($destination_airport_id) {
                        $query->where('arrival_airport_id', $destination_airport_id)
                            ->orWhere('arrival_airport_id', 0)
                            ->orWhereNull('arrival_airport_id');
                    }
                })
                ->first();
            if ($flight_exist2) {
                $original_flight_id = $flight_exist2->id;
                $original_flight_datetime = $flight_exist2->flight_datetime;
                $duplicate = $flight_exist2->replicate([
                    'ldm',
                    'pnl',
                    'edited_by_email',
                    'std',
                    'ptd',
                    'etd',
                    'atd',
                    'abn',
                    'etot',
                    'sta',
                    'pta',
                    'eta',
                    'tdn',
                    'ata',
                    'capacity_f',
                    'capacity_c',
                    'capacity_j',
                    'capacity_w',
                    'capacity_s',
                    'capacity_y',
                    'capacity_m',
                    'pax_a_booked',
                    'pax_c_booked',
                    'pax_w_booked',
                    'pax_y_booked',
                    'pax_inf_booked',
                    'pax_a_actual',
                    'pax_c_actual',
                    'pax_w_actual',
                    'pax_y_actual',
                    'pax_jmp_actual',
                    'pax_inf_actual',
                    'pax_adults_actual',
                    'pax_m_actual',
                    'pax_f_actual',
                    'pax_ch_actual',
                    'pax_mvt_total',
                    'pax_mvt_inf',
                    'baggage',
                    'baggage_pcs',
                    'cargo',
                    'cargo_pcs',
                    'eic',
                    'mail',
                    'mail_pcs',
                    'fuel',
                    'crew',
                    'deadhead_crew',
                    'cargo_in_cabin',
                    'cmp_total_wt',
                    'cmp_1_wt',
                    'cmp_2_wt',
                    'cmp_3_wt',
                    'cmp_4_wt',
                    'cmp_5_wt',
                    'taxi',
                    'trip',
                    'eet',
                    'remark',
                    'gate',
                    'gate_dep',
                    'hex',
                    'pos',
                    'ckin_desk_no',
                    'ckin_secured',
                    'ckin_desk_used',
                    'secured_gate',
                    'ckin_opened',
                    'ckin_closed',
                    'bdg_gate_opened',
                    'bdg_gate_started',
                    'bdg_gate_completed',
                    'ckin_staff',
                    'gate_staff',
                    'spvr',
                    'spvr_remarks',
                    'flight_other',
                    'flight_ramp',
                    'flight_docs_check',
                    'flight_schedule_info',
                    'flight_booking_status',
                    'flight_special',
                    'create_type',
                    'transit',
                    'ctot',
                    'tobt',
                    'eibt',
                    'tsat',
                    'eic_pcs',
                    'transit_pcs',
                    'scrapper_failed',
                    'sdt_three_hours',
                    'note_1',
                    'note_2',
                    'cancellation_reason',
                    'cancellation_received_at',
                    'sod_completed',
                    'removal_reason'
                ]);
                $duplicate->created_at = Carbon::now()->toDateTimeString();
                $duplicate->created_by_email = 26;
                $duplicate->departure_airport_id = $final_destination_airport_id;
                $duplicate->arrival_airport_id = $destination_airport_id;
                $duplicate->arrival_date = $arrival_date;
                $duplicate->creation_source = "DIV";
                if ($eta) {
                    $duplicate->eta = $eta;
                }
                $duplicate->save();

                $newId = $duplicate->id;

                $master_id = __get_flight_number($duplicate);
                $duplicate->master_id = $master_id;
                $duplicate->save();

                $attribute_message_new = [
                    'flight_id' => $duplicate->id,
                    'message_type' => $parsedMessage['message_type'] ?? '',
                    'message_id' => $message->id,
                    'message' => $raw_msg,
                    'is_arrival' => 1,
                    'subject' => $message->subject ?? '',
                    'source' => $message->source ?? '',
                    'received_datetime' => $message->received_datetime,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ];

                Messages::create($attribute_message_new);

                $original_flight = Flight::find($original_flight_id);
                $original_flight->original_arrival_id = $original_flight->arrival_airport_id;
                $original_flight->arrival_airport_id = $final_destination_airport_id;
                $original_flight->created_by_email = 26;
                $original_flight->save();

                $attribute_message_old = [
                    'flight_id' => $original_flight->id,
                    'message_type' => $parsedMessage['message_type'] ?? '',
                    'message_id' => $message->id,
                    'message' => $raw_msg,
                    'is_arrival' => 1,
                    'subject' => $message->subject ?? '',
                    'source' => $message->source ?? '',
                    'received_datetime' => $message->received_datetime,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ];
                Messages::create($attribute_message_old);
                updateImapStatus($message->id);
                // flightSequenceByFlightNumber($original_flight_datetime);

                return true;
            }
        }
        return true;
    }
}

if (!function_exists('ACDMHandler')) {
    function ACDMHandler($parsedMessage, $message, $raw_msg): bool
    {
        if (!isset($parsedMessage['callsign']) || empty($parsedMessage['callsign']) || empty($parsedMessage['message_type'])) {
            return true;
        }

        $callsign = $parsedMessage['callsign'] ?? [];
        $flight_exist = Flight::where('call_sign', $callsign)->orderby('id', 'DESC')->first();
        if (!empty($flight_exist)) {
            $attribute_message_new = [
                'flight_id' => $flight_exist->id,
                'message_type' => $parsedMessage['message_type'] ?? '',
                'message_id' => $message->id,
                'message' => $raw_msg,
                'is_arrival' => 0,
                'subject' => $message->subject ?? '',
                'source' => $message->source ?? '',
                'received_datetime' => $message->received_datetime,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ];
            Messages::create($attribute_message_new);
            updateImapStatus($message->id);
        }

        return true;
    }
}

if (!function_exists('updateImapStatus')) {
    /**
     * Include additional Msgs using identifier.
     *
     * @param $identifier
     * @param $date
     * @param $flight_id
     *
     * @return boolean
     */
    function updateImapStatus($id)
    {
        //Log::info("messagessssssssssssssssssssss". $id);
        IMAPMsgs::where('id', $id)->update(['is_pending' => 0]);
        return true;
    }
}

if (!function_exists('updateRawMsgs')) {
    /**
     * Include additional Msgs using identifier.
     *
     * @param $identifier
     * @param $date
     * @param $flight_id
     *
     * @return boolean
     */
    function updateRawMsgs($identifier, $date, $flight_id)
    {
        $new_message = [];
        if (!empty($flight_id) and !empty($identifier)) {
            $messages = IMAPMsgs::whereDate('received_datetime', Carbon::parse($date)->toDateString())
                ->where('message', 'LIKE', "%{$identifier}%")
                ->where('message_type', '!=', "MVT")
                ->where('message_type', '!=', "MVA")
                ->where('message_type', '!=', "LDM")
                ->where('message_type', '!=', "PNL")
                ->where('message_type', '!=', "PRL")
                ->where('message_type', '!=', "PSM")
                ->where('message_type', '!=', "CAL")
                ->where('message_type', '!=', "PAL")
                ->where('message_type', '!=', "PTM")
                ->where('message_type', '!=', "TPM")
                ->where('message_type', '!=', "LIR")
                ->whereNotNull('message_type')
                ->get();
            foreach ($messages as $message) {
                $new_message = [
                    'flight_id' => $flight_id,
                    'message_type' => $message->message_type,
                    'message_id' => $message->id,
                    'message' => $message->message,
                    'is_arrival' => 0,
                    'subject' => $message->subject ?? '',
                    'source' => $message->source ?? '',
                    'received_datetime' => $message->received_datetime,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ];
                Messages::updateOrCreate(
                    ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                    $new_message
                );
                updateImapStatus($message->id);
            }
        }
        return true;
    }
}

if (!function_exists('updateDLMsgs')) {
    /**
     * Save Delay Codes against flights.
     * @param $flight_id
     * @param $delay_data
     *
     * @return boolean
     */
    function updateDLMsgs($delay_data)
    {
        if (!empty($delay_data)) {

            $flight_delay = FlightDelays::updateOrCreate(
                [
                    'flight_id' => $delay_data['flight_id'],
                    'delay_code' => $delay_data['delay_code'],
                    'delay_date' => $delay_data['delay_date']
                ],
                $delay_data
            );

            try {
                $flight = Flight::select('airline_id')->where('id', $delay_data['flight_id'])->first();
                if (!empty($flight)) {
                    $dc = $delay_data['delay_code'];
                    $delay_code = DelayCode::where('airline', $flight->airline_id)
                        ->where(function ($query) use ($dc) {
                            $query->where('alpha_code', $dc)
                                ->orWhere('numeric_code', $dc);
                        })
                        ->exists();
                    if (!$delay_code) {
                        $data = [
                            'flight_delay_id' => $flight_delay->id,
                            'airline' => $flight->airline_id,
                            'delay_type' => $flight_delay->delay_type,
                        ];

                        if (is_numeric($flight_delay->delay_code)) {
                            $data['numeric_code'] = $flight_delay->delay_code; // If it's a number
                        } else {
                            $data['alpha_code'] = $flight_delay->delay_code; // If it's alphanumeric
                        }
                        // Log::info(json_encode($data));
                        \App\Models\Admin\DelayCode::create($data);
                    }
                }
            } catch (Exception $e) {
                Log::error('Error occurred in updateDLMsgs function : ' . $e->getMessage());
            }
        }
        return true;
    }
}

if (!function_exists('dateTimeFlight')) {
    function dateTimeFlight($estimated_departure_day, $estimated_departure_time, $flightDate = null)
    {
        if ($estimated_departure_day == null || $estimated_departure_time == null)
            return null;

        // Check if $flightDate is a valid date
        if ($flightDate && ($timestamp = strtotime($flightDate)) !== false) {
            $currentMonth = date('m', $timestamp);
            $currentYear = date('Y', $timestamp);
        } else {
            // Get the current month and year
            $currentMonth = now()->format('m');
            $currentYear = now()->format('Y');
        }

        $datetimeString = "$currentYear-$currentMonth-$estimated_departure_day $estimated_departure_time";
        $carbonDateTime = Carbon::createFromFormat('Y-m-d Hi', $datetimeString);
        return $carbonDateTime->format('Y-m-d H:i:s');
    }
}

if (!function_exists('dateFlight')) {
    function dateFlight($estimated_departure_day, $flightDate = null)
    {
        if ($estimated_departure_day == null)
            return null;

        // Check if $flightDate is a valid date
        if ($flightDate && ($timestamp = strtotime($flightDate)) !== false) {
            $currentMonth = date('m', $timestamp);
            $currentYear = date('Y', $timestamp);
        } else {
            // Get the current month and year
            $currentMonth = now()->format('m');
            $currentYear = now()->format('Y');
        }

        // Combine day, month, year, and time components
        $datetimeString = "$currentYear-$currentMonth-$estimated_departure_day";

        // Create a Carbon instance from the combined string
        $carbonDateTime = Carbon::createFromFormat('Y-m-d', $datetimeString);

        // Format the Carbon instance to "yyyy-MM-dd HH:mm:ss"
        return $carbonDateTime->format('Y-m-d');
    }
}

if (!function_exists('formatTimestamps')) {
    function formatTimestamps($timestamp)
    {
        $formats = [
            'date_time' => $timestamp ? Carbon::parse($timestamp)->format('Y-m-d H:i') : '',
            'date' => $timestamp ? Carbon::parse($timestamp)->format('d M y') : '--',
            'day_time' => $timestamp ? Carbon::parse($timestamp)->format('d H:i') : '--',
            'time' => $timestamp ? Carbon::parse($timestamp)->format('H:i') : '--',
        ];

        return $formats;
    }
}

// get airport id by iata code
if (!function_exists('getAirportIdByIataCode')) {
    function getAirportIdByIataCode($iata_code)
    {
        if (!empty($iata_code)) {
            return Airport::where('iata_code', $iata_code)
                ->orWhere('icao_code', $iata_code)
                ->orWhere('local_code', $iata_code)
                ->value('id');
        }
    }
}

if (!function_exists('getAirlineIdByIataCode')) {
    function getAirlineIdByIataCode($iata_code)
    {
        $airline = Airline::where('iata', $iata_code)->first();
        return $airline ? $airline->id : null;
    }
}

if (!function_exists('check_msg_available')) {
    function check_msg_available($flight_messages, $type)
    {
        $style = '';

        // Handle both arrays and collections
        if (is_array($flight_messages)) {
            if (is_array($type)) {
                if (!empty($flight_messages) && collect($flight_messages)->whereIn('message_type', $type)->count() > 0) {
                    $style = 'style="background: #6bf106;"';
                }
            } else {
                if (!empty($flight_messages) && collect($flight_messages)->where('message_type', $type)->count() > 0) {
                    $style = 'style="background: #6bf106;"';
                }
            }
        } else {
            // Handle Eloquent collections
            if (is_array($type)) {
                if (!empty($flight_messages) && $flight_messages->whereIn('message_type', $type)->count() > 0) {
                    $style = 'style="background: #6bf106;"';
                }
            } else {
                if (!empty($flight_messages) && $flight_messages->where('message_type', $type)->count() > 0) {
                    $style = 'style="background: #6bf106;"';
                }
            }
        }

        return $style;
    }
}


if (!function_exists('registerAircraft')) {
    function registerAircraft($aircraftRegistration, $airline_id)
    {
        if (!preg_match('/^[a-zA-Z0-9]/', $aircraftRegistration) || strlen($aircraftRegistration) > 6 || strlen($aircraftRegistration) < 5) {
            return "";
        }
        # aircraft insertion
        $existingAircraft = Aircraft::where('mvt_name', $aircraftRegistration)->first();
        if (!$existingAircraft) {
            $first_letter = substr($aircraftRegistration, 0, 1);
            $first_two_letter = substr($aircraftRegistration, 0, 2);
            $first_three_letter = substr($aircraftRegistration, 0, 3);
            $prefix = AircraftRegistrationPrefix::where('prefix', $first_two_letter)
                ->orWhere('prefix', $first_three_letter)
                ->orWhere('prefix', $first_letter)
                ->first();
            if ($prefix) {
                $aircraft_regis_prefix = $prefix->prefix . '-' . substr($aircraftRegistration, strlen($prefix->prefix));
                $aircraft_attr = ['prefix_id' => $prefix->id, 'name' => $aircraft_regis_prefix, 'icao_code' => $aircraft_regis_prefix, 'airline_id' => $airline_id];
            } else {
                $aircraft_regis_prefix = substr($aircraftRegistration, 0, 2) . '-' . substr($aircraftRegistration, 2);
                $aircraft_attr = ['prefix_id' => null, 'name' => $aircraft_regis_prefix, 'icao_code' => $aircraft_regis_prefix, 'airline_id' => $airline_id];
            }
            $aircraft = Aircraft::firstOrCreate($aircraft_attr, $aircraft_attr);
        } else {
            $aircraft = $existingAircraft;
        }

        return $aircraft;
    }
}

if (!function_exists('utcToDateTime')) {
    function utcToDateTime($utcTime)
    {
        $currentTime = gmdate("Y-m-d");
        $dateTimeString = $currentTime . " " . substr($utcTime, 0, 2) . ":" . substr($utcTime, 2);
        $dateTime = DateTime::createFromFormat('Y-m-d H:i', $dateTimeString, new DateTimeZone('UTC'));
        return $dateTime;
    }
}

if (!function_exists('getAvailableDateTime')) {
    function getAvailableDateTime($flight_id)
    {
        $datetime = [
            'arrival' => null,
            'departure' => null
        ];
        $flight = Flight::select('sta', 'pta', 'eta', 'tdn', 'ata', 'std', 'ptd', 'etd', 'atd', 'abn', 'etot')
            ->where('id', $flight_id)
            ->first();

        if ($flight) {
            switch ($flight) {
                case (!empty($flight->ata) && $flight->ata !== '--' && Carbon::parse($flight->ata)->lt(Carbon::now())):
                    $datetime['arrival'] = $flight->ata;
                    break;
                case (!empty($flight->eta) && $flight->eta !== '--'):
                    $datetime['arrival'] = $flight->eta;
                    break;
                case (!empty($flight->pta) && $flight->pta !== '--'):
                    $datetime['arrival'] = $flight->pta;
                    break;
                case (!empty($flight->tdn) && $flight->tdn !== '--' && Carbon::parse($flight->tdn)->lt(Carbon::now())):
                    $datetime['arrival'] = $flight->tdn;
                    break;
                case (!empty($flight->sta) && $flight->sta !== '--'):
                    $datetime['arrival'] = $flight->sta;
                    break;
            }

            switch ($flight) {
                case (!empty($flight->atd) && $flight->atd !== '--' && Carbon::parse($flight->atd)->lt(Carbon::now())):
                    $datetime['departure'] = $flight->atd;
                    break;
                case (!empty($flight->etd) && $flight->etd !== '--'):
                    $datetime['departure'] = $flight->etd;
                    break;
                case (!empty($flight->ptd) && $flight->ptd !== '--'):
                    $datetime['departure'] = $flight->ptd;
                    break;
                case (!empty($flight->abn) && $flight->abn !== '--' && Carbon::parse($flight->abn)->lt(Carbon::now())):
                    $datetime['departure'] = $flight->abn;
                    break;
                case (!empty($flight->etot) && $flight->etot !== '--'):
                    $datetime['departure'] = $flight->etot;
                    break;
                case (!empty($flight->std) && $flight->std !== '--'):
                    $datetime['departure'] = $flight->std;
                    break;
            }
        }

        return $datetime;
    }
}

if (!function_exists('fetchHandlingFlightDateTime')) {
    function fetchHandlingFlightDateTime($flight)
    {
        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        $handling_flight_datetime = null;

        if (in_array($flight->departure_airport_id, $h_airports)) {
            $handling_flight_datetime = $flight->scheduled_departure_time;
        } elseif (in_array($flight->arrival_airport_id, $h_airports)) {
            $handling_flight_datetime = $flight->scheduled_arrival_time;
        }

        return $handling_flight_datetime;
    }
}

if (!function_exists('checkOverlap')) {
    function checkOverlap($flight1, $flight2)
    {
        return $flight1['scheduled_departure_time'] < $flight2['scheduled_arrival_time'] &&
            $flight1['scheduled_arrival_time'] > $flight2['scheduled_departure_time'];
    }
}

if (!function_exists('sortFlights')) {
    if (!function_exists('sortFlights')) {
        function sortFlights($flights)
        {
            usort($flights, function ($a, $b) {
                $a['airline_id'] = $a['airline_id'] ?? PHP_INT_MAX;
                $b['airline_id'] = $b['airline_id'] ?? PHP_INT_MAX;
                $a['aircraft_id'] = $a['aircraft_id'] ?? PHP_INT_MAX;
                $b['aircraft_id'] = $b['aircraft_id'] ?? PHP_INT_MAX;
                $a['scheduled_departure_time'] = $a['scheduled_departure_time'] ?? PHP_INT_MAX;
                $b['scheduled_departure_time'] = $b['scheduled_departure_time'] ?? PHP_INT_MAX;
                $a['departure_airport_id'] = $a['departure_airport_id'] ?? PHP_INT_MAX;
                $b['departure_airport_id'] = $b['departure_airport_id'] ?? PHP_INT_MAX;
                $a['arrival_airport_id'] = $a['arrival_airport_id'] ?? PHP_INT_MAX;
                $b['arrival_airport_id'] = $b['arrival_airport_id'] ?? PHP_INT_MAX;

                if ($a['airline_id'] === $b['airline_id']) {
                    if ($a['aircraft_id'] === $b['aircraft_id']) {
                        if ($a['scheduled_departure_time'] === $b['scheduled_departure_time']) {
                            if ($a['departure_airport_id'] === $b['departure_airport_id']) {
                                return $a['arrival_airport_id'] <=> $b['arrival_airport_id'];
                            }
                            return $a['departure_airport_id'] <=> $b['departure_airport_id'];
                        }
                        return $a['scheduled_departure_time'] <=> $b['scheduled_departure_time'];
                    }
                    return $a['aircraft_id'] <=> $b['aircraft_id'];
                }
                return $a['airline_id'] <=> $b['airline_id'];
            });

            $flights = array_reduce($flights, function ($carry, $flight) {
                $carry[$flight['airline_id']][] = $flight;
                return $carry;
            }, []);

            $sortNum = 1;
            $prevFlight = null;
            $overlap = false;
            foreach ($flights as $airline_id => &$airline_flights) {
                foreach ($airline_flights as &$flight) {
                    if ($prevFlight) {
                        if (
                            $prevFlight['aircraft_id'] === $flight['aircraft_id'] ||
                            substr($prevFlight['flight_info'], 0, -1) === substr($flight['flight_info'], 0, -1) ||
                            (!$overlap && $prevFlight['scheduled_arrival_time'] <= $flight['scheduled_departure_time'])
                        ) {
                            $flight['sort_num'] = $sortNum;
                            $overlap = false;
                        } else {
                            $flight['sort_num'] = ++$sortNum;
                            $overlap = true;
                        }
                    } else {
                        $flight['sort_num'] = $sortNum;
                    }
                    $prevFlight = $flight;
                }
            }
            return $flights;
        }
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($path, $file, $fileName = '')
    {
        $name = "";
        if (!empty($fileName)) {
            $name = $fileName;
        } else {
            $name = Str::random(10);
            $name .= '.' . $file->getClientOriginalExtension();
        }
        $filePath = $path . $name;
    }
}

if (!function_exists('stringToDays')) {
    function stringToDays($day)
    {
        return match (strtolower($day)) {
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
            'sunday' => 7,
            default => null,
        };
    }
}

if (!function_exists('dateFormatting')) {
    function dateFormatting($date)
    {
        $format_date = "";
        switch (true) {
            case strpos($date, '.') !== false:
                $format = "d.m";
                $date_array = explode('.', $date);
                if (($date_array[0] <= 31) && ($date_array[1] <= 12)) {
                    $format = "d.m";
                } elseif (($date_array[0] <= 12) && ($date_array[1] <= 31)) {
                    $format = "m.d";
                }
                if (strlen($date_array[2]) == 2) {
                    $format = $format . ".y";
                } else {
                    $format = $format . ".Y";
                }
                $format_date = Carbon::createFromFormat($format, $date)->format('Y-m-d');
                break;
            case strpos($date, '/') !== false:
                $format = "d/m";
                $date_array = explode('/', $date);
                if (($date_array[0] <= 31) && ($date_array[1] <= 12)) {
                    $format = "d/m";
                } elseif (($date_array[0] <= 12) && ($date_array[1] <= 31)) {
                    $format = "m/d";
                }
                if (strlen($date_array[2]) == 2) {
                    $format = $format . "/y";
                } else {
                    $format = $format . "/Y";
                }
                $format_date = Carbon::createFromFormat($format, $date)->format('Y-m-d');
                break;
            case strpos($date, ',') !== false:
                $format = "d,m";
                $date_array = explode(',', $date);
                if (($date_array[0] <= 31) && ($date_array[1] <= 12)) {
                    $format = "d,m";
                } elseif (($date_array[0] <= 12) && ($date_array[1] <= 31)) {
                    $format = "m,d";
                }
                if (strlen($date_array[2]) == 2) {
                    $format = $format . ",y";
                } else {
                    $format = $format . ",Y";
                }
                $format_date = Carbon::createFromFormat($format, $date)->format('Y-m-d');
                break;

            case is_numeric($date):
                $format_date = Date::excelToDateTimeObject($date)->format('Y-m-d');
                break;
            case Carbon::createFromFormat('dMY', $date)->isValid() !== false:
                $format_date = Carbon::createFromFormat('dMY', $date)->format('Y-m-d');
                break;
            case preg_match('/^\d+$/', $date) !== false:
                $format_date = Date::excelToDateTimeObject($date)->format('Y-m-d');
                break;
        }
        return $format_date;
    }
}

if (!function_exists('dateTimeFormat')) {
    function dateTimeFormat($dateTime)
    {
        return Carbon::parse($dateTime)->format('Y-m-d H:i');
    }
}

if (!function_exists('ajax_form_response')) {
    function ajax_form_response($output, $status = true, $message = '', $format = 'json', $status_code = 200)
    {
        $response = [
            'status' => $status ? true : false,
            'message' => $status ? $message : (is_array($output) ? implode("\n", $output) : $output),
            // 'paging'  => self::$pagination ?: new stdClass(),
        ];
        if (!$status) {
            $response['error_code'] = $message;
            $response['message'] = is_array($output) ? implode("\n", $output) : $output;
        } else {
            if (is_array($output) && count($output)) {
                $response['body'] = $output;
            } elseif (!is_array($output) && !empty($output)) {
                $response['body'] = $output;
            } else {
                $response['body'] = (object) [];
            }
        }

        // if ($status) {
        //     $msg = $response['message']??"Success";
        //     Flasher::addSuccess($msg);
        // } else {
        //     $msg = $response['message']??"Failed";
        //     Flasher::addError($msg);
        // }
        // $response['flasher'] = Flasher::render();

        return response()->json($response, $status_code, ['Content-type' => 'application/json; charset=utf-8'], JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE);
    }
}

if (!function_exists('allAirlines')) {
    function allAirlines()
    {
        return Airline::where('active', 'Y')->get();
    }
}

if (!function_exists('timeChangeWithTimezone')) {
    function timeChangeWithTimezone($time, $timezone)
    {
        $timezone = (float) $timezone;
        $initialTime = Carbon::createFromFormat('H:i', $time);

        if ($timezone < 0) {
            $resultTime = $initialTime->addHours(abs($timezone));
        } else {
            $resultTime = $initialTime->subHours(abs($timezone));
        }

        return $formattedResultTime = $resultTime->format('H:i');
    }
}

if (!function_exists('getFlightData')) {
    function getFlightData($flight_id)
    {
        $flight_q = Flight::where('id', $flight_id)->first();
        $update_data = [];
        $history_data = [];

        if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
            $date = $flight_q->flight_datetime;
            $date = Carbon::parse($date)->format('Y-m-d');
            $flight = strtolower(str_replace([' ', '-'], '', $flight_q->flight_info));
            try {
                $client = new Client();
                $userAgents = [
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
                ];
                $randomUserAgent = $userAgents[array_rand($userAgents)];
                $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);
                // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
                $flight_id_hex = '';
                $dataFlightNode = $crawler->filter('[data-flight]');
                if ($dataFlightNode->count() > 0) {
                    $flight_id_hex = $dataFlightNode->attr('data-flight');
                }


                $table = $crawler->filter('#tbl-datatable');
                $data = [];
                if ($table->count() > 0) {
                    $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                        if ($tr->filter('td')->count() > 0) {
                            $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                return trim($td->text());
                            });
                            if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                                $data[] = [
                                    'date' => $rowData[2] ?? '-',
                                    'from' => $rowData[3] ?? '-',
                                    'to' => $rowData[4] ?? '-',
                                    'aircraft' => $rowData[5] ?? '', //aircraft_type
                                    'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                    'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                    'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                    'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                    'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                                ];
                            }
                        }
                    });
                }
                $data = collect($data);
                if ($data->isNotEmpty()) {
                    $pattern = '/\((.*?)\)/';
                    $data = $data->map(function ($item) use ($pattern) {
                        $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                        preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                        preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                        $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                        preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                        if (is_numeric($item['aircraft_reg'])) {
                            $item['aircraft_reg'] = "";
                        }

                        $new_tdn = "";
                        if (stripos($item['tdn'], 'Estimated departure') !== false) {
                            $new_tdn = '';
                        } else if (stripos($item['tdn'], 'Estimated') !== false) {
                            $new_tdn = '';
                        } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                            $new_tdn = '';
                        } else if (stripos($item['tdn'], 'Unknown') !== false) {
                            $new_tdn = '';
                        } else if (stripos($item['tdn'], 'Canceled') !== false) {
                            $new_tdn = 'cancelled';
                        } else {
                            $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                        }
                        $item['tdn'] = $new_tdn;
                        return $item;
                    });
                    $result = $data->where('date', $date)->first();
                    if (isset($result) && count($result) > 0) {
                        $departure_airport_id = 0;
                        $arrival_airport_id = 0;
                        $da_timezone = "";
                        $aa_timezone = "";

                        $departure_airport = Airport::where('iata_code', $result['from'])
                            ->orWhere('icao_code', $result['from'])
                            ->first();
                        if (!empty($departure_airport)) {
                            $departure_airport_id = $departure_airport->id;
                            $da_timezone = $departure_airport->timezone;
                        }
                        $arrival_airport = Airport::where('iata_code', $result['to'])
                            ->orWhere('icao_code', $result['to'])
                            ->first();
                        if (!empty($arrival_airport)) {
                            $arrival_airport_id = $arrival_airport->id;
                            $aa_timezone = $arrival_airport->timezone;
                        }

                        if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
                            $flight_q->update(['scrapper_failed' => 3]);
                            return;
                        }

                        if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
                            $flight_q->update(['scrapper_failed' => 3]);
                            return;
                        }

                        if (!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
                            $result['aircraft_reg'] = "";
                        }

                        if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
                            $update_data['departure_airport_id'] = $departure_airport_id;
                            $history_data['departure_airport_id'] = $departure_airport_id;
                            $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
                        }
                        if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
                            $update_data['arrival_airport_id'] = $arrival_airport_id;
                            $history_data['arrival_airport_id'] = $departure_airport_id;
                            $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
                        }

                        //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
                        __get_flight_number($flight_q);
                        //}

                        $std = $result['std'];
                        $abn = $result['abn'];
                        $sta = $result['sta'];
                        $tdn = $result['tdn'];

                        if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
                            $tdn = '';
                        }

                        if (!empty($tdn) && $tdn === "cancelled") {
                            $tdn = "";
                            $update_data['status'] = 'Cancelled';
                            $update_data['cancellation_reason'] = 'By Crawler';

                            $history_data['status'] = 'Cancelled';
                            $history_data['cancellation_reason'] = 'By Crawler';
                            $history_data['old_status'] = $flight_q->status;
                            $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                        }

                        if (!empty($std) && $std != "—" && ($flight_q->std === "" || $flight_q->std === null)) {
                            $update_data['std'] = $result['date'] . " " . $std;

                            if ($flight_q->created_by_email === 0) {
                                $update_data['created_by_email'] = 13;
                            } else if ($flight_q->created_by_email === 1) {
                                $update_data['created_by_email'] = 13;
                            }

                            $history_data['std'] = $result['date'] . " " . $std;
                            $history_data['old_std'] = $flight_q->std;
                        }

                        if (!empty($abn) && $abn != "—" && ($flight_q->abn === "" || $flight_q->abn === null)) {
                            $abn = $result['date'] . " " . $abn;
                            $update_data['abn'] = $abn;
                            $update_data['scheduled_departure_time'] = $abn;

                            $history_data['abn'] = $abn;
                            $history_data['old_abn'] = $flight_q->abn;
                            $history_data['scheduled_departure_time'] = $abn;
                            $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                        }

                        if (!empty($sta) && $sta != "—" && ($flight_q->sta === "" || $flight_q->sta === null)) {
                            $update_data['sta'] = $result['date'] . " " . $sta;

                            $history_data['sta'] = $result['date'] . " " . $sta;
                            $history_data['old_sta'] = $flight_q->sta;
                        }

                        if (!empty($tdn) && $tdn != "—" && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                            $tdn = $result['date'] . " " . $tdn;
                            $update_data['tdn'] = $tdn;
                            $update_data['scheduled_arrival_time'] = $tdn;

                            $history_data['tdn'] = $tdn;
                            $history_data['old_tdn'] = $flight_q->tdn;
                            $history_data['scheduled_arrival_time'] = $tdn;
                            $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                        }

                        if (empty($flight_q->aircraft_id) && !empty($result['aircraft_reg'])) {
                            $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
                            if ($aircraft && !empty($aircraft->id)) {
                                $update_data['aircraft_id'] = $aircraft->id;

                                $history_data['aircraft_id'] = $aircraft->id;
                                $history_data['old_aircraft_id'] = $flight_q->airline_id;
                                $history_data['is_processed'] = 0;
                            }
                        }


                        if (!empty($result['aircraft'])) {
                            $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                ->where(function ($q) use ($result) {
                                    $q->where('icao', $result['aircraft'])
                                        ->orWhere('iata_name', $result['aircraft']);
                                })
                                ->first();
                            if ($aircraft_type) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;

                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                            } else {
                                $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
                                    $q->where('icao', $result['aircraft'])
                                        ->orWhere('iata', $result['aircraft']);
                                })->first();
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'name' => $mat->name,
                                        'icao' => $mat->icao,
                                        'iata_name' => $mat->iata,
                                        'creation_source' => 'getFlightData',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    }
                                } else {
                                    $icao = null;
                                    $iata = null;
                                    if (strlen($result['aircraft']) == 3) {
                                        $iata = $result['aircraft'];
                                    } else {
                                        $icao = $result['aircraft'];
                                    }
                                    $mat = \App\Models\Admin\MasterAircraftType::create([
                                        'icao' => $icao,
                                        'iata' => $iata,
                                    ]);

                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $flight_q->airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'icao' => $mat->icao,
                                            'iata' => $mat->iata,
                                            'creation_source' => 'getFlightData',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                        }
                                    }
                                }
                                // $aircraft_type = AircraftType::create([
                                //     'airline_id' => $flight_q->airline_id,
                                //     'icao' => $result['aircraft'],
                                // ]);
                                // $update_data['aircraft_type_id'] = $aircraft_type->id;

                                // $history_data['aircraft_type_id'] = $aircraft_type->id;
                                // $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                            }
                        }
                        // dd($result);
                        $flight_q->update($update_data);
                        // Log::info('getFlightData called #' . $flight_q->id);
                        $flight_q->update(['scrapper_failed' => 2]);

                        if ($flight_id_hex) {
                            $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
                            $response = Http::get($flightRadarUrl);
                            if ($response->successful()) {
                                $response_object = $response->object();
                                $new_callsign = $response_object->identification->callsign ?? "";
                                $new_gate1 = $response_object->airport->origin->info->gate ?? "";
                                $new_gate2 = $response_object->airport->destination->info->gate ?? "";
                                $new_hex = $response_object->aircraft->hex ?? "";

                                if ($new_callsign) {
                                    $update_data['call_sign'] = $new_callsign;

                                    $history_data['call_sign'] = $new_callsign;
                                    $history_data['old_call_sign'] = $flight_q->call_sign;

                                    $flight_q->update(['call_sign' => $new_callsign]);
                                }
                                if ($new_gate1) {
                                    $update_data['gate'] = $new_gate1;

                                    $history_data['gate'] = $new_gate1;
                                    $history_data['old_gate'] = $flight_q->gate;

                                    $flight_q->update(['gate' => $new_gate1]);
                                }
                                if ($new_gate2) {
                                    $update_data['gate_dep'] = $new_gate2;

                                    $history_data['gate_dep'] = $new_gate2;
                                    $history_data['old_gate_dep'] = $flight_q->gate_dep;

                                    $flight_q->update(['gate_dep' => $new_gate2]);
                                }
                                if ($new_hex) {
                                    $update_data['hex'] = $new_hex;

                                    $history_data['hex'] = $new_hex;
                                    $history_data['old_hex'] = $flight_q->hex;

                                    $flight_q->update(['hex' => $new_hex]);
                                }
                            }
                        }

                        if ($history_data) {
                            $history_data['flight_id'] = $flight_id;
                            $history_data['created_at'] = now();
                            $history_data['updated_at'] = now();
                            $history_data['function_name'] = 'getFlightData';
                            CrawlerHistory::create($history_data);
                        }
                    } else {
                        $flight_q->update(['scrapper_failed' => 1]);
                    }
                } else {
                    $flight_q->update(['scrapper_failed' => 1]);
                }
            } catch (Exception $e) {
                $flight_q->update(['scrapper_failed' => 1]);
                Log::error('Error occurred in getFlightData function : ' . $e->getMessage());
            }
        }
    }
}

if (!function_exists('getFlightDataByAircraftReg')) {
    function getFlightDataByAircraftReg($flight_id)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight = Flight::with('flightNumber', 'aircraft', 'arrivalAirport', 'departureAirport')
            ->where('id', $flight_id)
            ->first();
        $pairedFlight = "";
        $type = "";
        if (!empty($flight->flightNumber)) {
            if (in_array($flight->departure_airport_id, $h_airports)) {
                $type = "Outbound";
                if ($flight->flightNumber->paired_id == null) { // Outbound
                    $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                } else {
                    $pairedFlight = FlightNumber::where('id', $flight->flightNumber->paired_id)->first();
                }
            } elseif (in_array($flight->arrival_airport_id, $h_airports)) { //Inbound
                $type = "Inbound";
                if ($flight->flightNumber->paired_id == null) {
                    $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                } else {
                    $pairedFlight = FlightNumber::where('id', $flight->flightNumber->paired_id)->first();
                    if (!empty($pairedFlight) && $pairedFlight->paired_id > 0) {
                        $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                    }
                }
            }
        }

        if (!empty($pairedFlight)) {
            $existFlight = Flight::where('flight_info', $pairedFlight->flight_info)
                ->whereDate('scheduled_departure_time', Carbon::parse($flight->flight_datetime)->toDateString())
                ->first();
            if (empty($existFlight)) {
                $flight_info = $pairedFlight->flight_info;
                if (str_starts_with($flight_info, 'EC ')) {
                    $flight_info = 'U2' . substr($flight_info, 2); // Remove 'EC' and prepend 'U2'
                }

                $flight_info = str_replace(' ', '', $flight_info);
                $my_time = Carbon::now('UTC');
                $time = $my_time->toDateTimeString();
                $message_datetime = $time;
                $message_id = '000';
                $message_subject = 'scrapper entry';
                $message_source = 'scrapper';
                $message_received = $time;
                $message_body = "CRF\n" . $flight_info;
                $message_type = IMAPMsgs::getMsgType($message_body);
                if (empty($message_type)) {
                    $message_type = Str::before($message_body, "\n");
                }
                if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                    $new_message = IMAPMsgs::create([
                        'message_type' => trim($message_type),
                        'message_no' => $message_id,
                        'message' => $message_body,
                        'source' => $message_source,
                        'subject' => $message_subject,
                        'attachment' => "",
                        'received_datetime' => $message_received,
                        'created_at' => Carbon::now('UTC')->toDateTimeString(),
                    ]);
                    createFlightSchedule($new_message);
                }
                // Log::info('getFlightDataByAircraftReg scrapper : ' . $flight->id . "=" . $flight->flight_info . "=" . $pairedFlight->flight_info);
                $flight->update(['is_processed' => 1]);
            } else {
                $flight->update(['is_processed' => 1]);
            }
        } else {
            if (!empty($flight->aircraft)) {
                $date = $flight->scheduled_arrival_time;
                $date = Carbon::parse($date)->format('Y-m-d');
                try {
                    $client = new Client();
                    $userAgents = [
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
                    ];
                    $randomUserAgent = $userAgents[array_rand($userAgents)];
                    $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                    $client_response = $client->get("https://www.flightradar24.com/data/aircraft/" . $flight->aircraft?->icao_code, $headers);
                    $htmlContent = $client_response->getBody()->getContents();
                    $crawler = new Crawler($htmlContent);

                    // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
                    $flight_id_hex = '';
                    $dataFlightNode = $crawler->filter('[data-flight]');
                    if ($dataFlightNode->count() > 0) {
                        $flight_id_hex = $dataFlightNode->attr('data-flight');
                    }

                    $table = $crawler->filter('#tbl-datatable');
                    $data = [];
                    if ($table->count() > 0) {
                        $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                            if ($tr->filter('td')->count() > 0) {
                                $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                    return trim($td->text());
                                });
                                if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                                    $data[] = [
                                        'date' => $rowData[2] ?? '-',
                                        'from' => $rowData[3] ?? '-',
                                        'to' => $rowData[4] ?? '-',
                                        'flight_info' => $rowData[5] ?? '',

                                    ];
                                }
                            }
                        });
                    }
                    $data = collect($data);
                    if ($data->isNotEmpty()) {
                        $pattern = '/\((.*?)\)/';
                        $data = $data->map(function ($item) use ($pattern) {
                            $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                            preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                            preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                            $item['flight_info'] = trim(preg_replace('/\((.*?)\)/', '', $item['flight_info']));

                            return $item;
                        });
                        $dep_iata_code = $flight->departureAirport?->iata_code;
                        $arr_iata_code = $flight->arrivalAirport?->iata_code;
                        $result = $data->where('date', '>=', $date)->where('from', $arr_iata_code)->where('to', $dep_iata_code)->first();
                        if (isset($result) && count($result) > 0) {
                            $fi = str_replace(' ', '', $result['flight_info']);
                            $my_time = Carbon::now('UTC');
                            $time = $my_time->toDateTimeString();
                            $message_datetime = $time;
                            $message_id = '000';
                            $message_subject = 'scrapper entry';
                            $message_source = 'scrapper';
                            $message_received = $time;
                            $message_body = "CRF\n" . $fi;

                            $message_type = IMAPMsgs::getMsgType($message_body);
                            if (empty($message_type)) {
                                $message_type = Str::before($message_body, "\n");
                            }
                            if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                                $new_message = IMAPMsgs::create([
                                    'message_type' => trim($message_type),
                                    'message_no' => $message_id,
                                    'message' => $message_body,
                                    'source' => $message_source,
                                    'subject' => $message_subject,
                                    'attachment' => "",
                                    'received_datetime' => $message_received,
                                    'created_at' => Carbon::now('UTC')->toDateTimeString(),
                                ]);
                                createFlightSchedule($new_message);
                            }
                            // Log::info('getFlightDataByAircraftReg scrapper : ' . $flight->id . "=" . $flight->flight_info . "=" . $result['flight_info']);
                            $flight->update(['is_processed' => 1]);
                        } else {
                            $flight->update(['is_processed' => 1]);
                        }
                    } else {
                        $flight->update(['is_processed' => 1]);
                    }
                } catch (Exception $e) {
                    $flight->update(['is_processed' => 1]);
                    Log::error('Error occurred in getFlightDataByAircraftReg function : ' . $flight->id . "=" . $flight->aircraft?->icao_code . $e->getMessage());
                }
            } else {
                Log::info('getFlightDataByAircraftReg scrapper do nothing : ' . $flight->id . "=" . $flight->flight_info);
                $flight->update(['is_processed' => 1]);
            }
        }
    }
}

if (!function_exists('getFlightDataByAircraftReg7Days')) {
    function getFlightDataByAircraftReg7Days($flight_id)
    {
        $h_airports = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight = Flight::with('flightNumber', 'aircraft')
            ->where('id', $flight_id)
            ->first();
        $pairedFlight = "";
        $pairedFlightName = "";
        $type = "";
        if (!empty($flight->flightNumber)) {
            if (in_array($flight->departure_airport_id, $h_airports)) {
                $type = "Outbound";
                if ($flight->flightNumber->paired_id == null) { // Outbound
                    $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                } else {
                    $pairedFlight = FlightNumber::where('id', $flight->flightNumber->paired_id)->first();
                }
            } elseif (in_array($flight->arrival_airport_id, $h_airports)) { //Inbound
                $type = "Inbound";
                if ($flight->flightNumber->paired_id == null) {
                    $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                } else {
                    $pairedFlight = FlightNumber::where('id', $flight->flightNumber->paired_id)->first();
                    if (!empty($pairedFlight) && $pairedFlight->paired_id > 0) {
                        $pairedFlight = FlightNumber::where('paired_id', $flight->flightNumber->id)->first();
                    }
                }
            }
        }

        $pairedFlightName = !empty($pairedFlight) ? $pairedFlight->flight_info : "";

        if (!empty($pairedFlight)) {
            $existFlight = Flight::where('flight_info', $pairedFlight->flight_info)
                ->whereDate('scheduled_departure_time', Carbon::parse($flight->flight_datetime)->format('Y-m-d'))
                // ->where('flight_identifier', $pairedFlight->flight_identifier)
                ->first();
            if (empty($existFlight)) {
                $flight_info = str_replace(' ', '', $pairedFlight->flight_info);
                $my_time = Carbon::now('UTC');
                $time = $my_time->toDateTimeString();
                $message_datetime = $time;
                $message_id = '000';
                $message_subject = 'scrapper entry';
                $message_source = 'scrapper';
                $message_received = $time;
                $message_body = "CRF\n" . $flight_info;
                $message_type = IMAPMsgs::getMsgType($message_body);
                if (empty($message_type)) {
                    $message_type = Str::before($message_body, "\n");
                }
                if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                    $new_message = IMAPMsgs::create([
                        'message_type' => trim($message_type),
                        'message_no' => $message_id,
                        'message' => $message_body,
                        'source' => $message_source,
                        'subject' => $message_subject,
                        'attachment' => "",
                        'received_datetime' => $message_received,
                        'created_at' => Carbon::now('UTC')->toDateTimeString(),
                    ]);
                    createFlightSchedule($new_message);
                }
                // Log::info('getFlightDataByAircraftReg7Days scrapper : ' . $flight->id . "=" . $flight->flight_info . "=" . $pairedFlight->flight_info);
                $flight->update(['is_processed' => 1]);
            } else {
                $flight->update(['is_processed' => 1]);
            }
        } else {
            if (!empty($flight->aircraft)) {
                $date = $flight->scheduled_arrival_time;
                $date = Carbon::parse($date)->format('Y-m-d');
                try {
                    $client = new Client();
                    $userAgents = [
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
                    ];
                    $randomUserAgent = $userAgents[array_rand($userAgents)];
                    $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                    $client_response = $client->get("https://www.flightradar24.com/data/aircraft/" . $flight->aircraft?->icao_code, $headers);
                    $htmlContent = $client_response->getBody()->getContents();
                    $crawler = new Crawler($htmlContent);
                    $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
                    $table = $crawler->filter('#tbl-datatable');
                    $data = [];
                    if ($table->count() > 0) {
                        $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                            if ($tr->filter('td')->count() > 0) {
                                $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                    return trim($td->text());
                                });
                                if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                                    $data[] = [
                                        'date' => $rowData[2] ?? '-',
                                        'from' => $rowData[3] ?? '-',
                                        'to' => $rowData[4] ?? '-',
                                        'flight_info' => $rowData[5] ?? '',

                                    ];
                                }
                            }
                        });
                    }
                    $data = collect($data);
                    if ($data->isNotEmpty()) {
                        $pattern = '/\((.*?)\)/';
                        $data = $data->map(function ($item) use ($pattern) {
                            $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                            preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                            preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                            $item['flight_info'] = trim(preg_replace('/\((.*?)\)/', '', $item['flight_info']));

                            return $item;
                        });
                        $arr_iata_code = $flight->arrivalAirport?->iata_code;
                        $result = $data->where('date', '>=', $date)->where('from', $arr_iata_code)->first();
                        if (isset($result) && count($result) > 0) {
                            $fi = str_replace(' ', '', $result['flight_info']);
                            $my_time = Carbon::now('UTC');
                            $time = $my_time->toDateTimeString();
                            $message_datetime = $time;
                            $message_id = '000';
                            $message_subject = 'scrapper entry';
                            $message_source = 'scrapper';
                            $message_received = $time;
                            $message_body = "CRF\n" . $fi;

                            $message_type = IMAPMsgs::getMsgType($message_body);
                            if (empty($message_type)) {
                                $message_type = Str::before($message_body, "\n");
                            }
                            if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                                $new_message = IMAPMsgs::create([
                                    'message_type' => trim($message_type),
                                    'message_no' => $message_id,
                                    'message' => $message_body,
                                    'source' => $message_source,
                                    'subject' => $message_subject,
                                    'attachment' => "",
                                    'received_datetime' => $message_received,
                                    'created_at' => Carbon::now('UTC')->toDateTimeString(),
                                ]);
                                createFlightSchedule($new_message);
                            }
                            // Log::info('getFlightDataByAircraftReg7Days scrapper : ' . $flight->id . "=" . $flight->flight_info . "=" . $result['flight_info']);
                            $flight->update(['is_processed' => 1]);
                        } else {
                            Log::error('getFlightDataByAircraftReg7Days 0 result : ' . $flight->id . "=" . $flight->flight_info . $e->getMessage());
                            $flight->update(['is_processed' => 5]);
                        }
                    } else {
                        Log::error('getFlightDataByAircraftReg7Days empty : ' . $flight->id . "=" . $flight->flight_info . $e->getMessage());
                        $flight->update(['is_processed' => 4]);
                    }
                } catch (Exception $e) {
                    $flight->update(['is_processed' => 3]);
                    Log::error('Error occurred in getFlightDataByAircraftReg7Days : ' . $flight->id . "=" . $flight->flight_info . $e->getMessage());
                }
            } else {
                Log::info('getFlightDataByAircraftReg7Days scrapper do nothing : ' . $flight->id . "=" . $flight->flight_info);
                $flight->update(['is_processed' => 3]);
            }
        }
    }
}

if (!function_exists('getFlightDataApi')) {
    function getFlightDataApi($flight_id)
    {
        if (checkFALimits()) {
            try {
                $flight_q = Flight::where('id', $flight_id)->first();
                $update_data = [];
                $history_data = [];

                if ($flight_q) {
                    $airline = $flight_q->airline;
                    if ($airline) {
                        $flight_no = $flight_q->flight_info;
                        $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                        $flightaware = new FlightAware();
                        $params = [
                            'ident_type' => 'registration',
                            'start' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T00:00:00Z',
                            'end' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T23:59:59Z',
                            'max_pages' => 1,
                        ];
                        $response = $flightaware->getFlightById($flight_icao, $params);
                        //Cache::put('flightaware_api', $response, now()->addMinutes(20));
                        //$response = Cache::get('flightaware_api');
                        if ($response['flights']) {
                            $flight_data = $response['flights'][0];
                            $departure_airport_id = 0;
                            $arrival_airport_id = 0;

                            $departure_airport = Airport::where('iata_code', $flight_data['origin']['code_iata'])->orWhere('icao_code', $flight_data['origin']['code_icao'])->first();
                            if (!empty($departure_airport)) {
                                $departure_airport_id = $departure_airport->id;
                            }
                            $arrival_airport = Airport::where('iata_code', $flight_data['destination']['code_iata'])->orWhere('icao_code', $flight_data['destination']['code_icao'])->first();
                            if (!empty($arrival_airport)) {
                                $arrival_airport_id = $arrival_airport->id;
                            }

                            if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
                                $flight_q->update(['fr_status' => 2]);
                                return;
                            }

                            if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
                                $flight_q->update(['fr_status' => 2]);
                                return;
                            }

                            if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
                                $update_data['departure_airport_id'] = $departure_airport_id;
                                $history_data['departure_airport_id'] = $departure_airport_id;
                                $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
                            }
                            if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
                                $update_data['arrival_airport_id'] = $arrival_airport_id;
                                $history_data['arrival_airport_id'] = $departure_airport_id;
                                $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
                            }

                            if (!empty($flight_data) && $flight_data['cancelled'] === true) {
                                $update_data['status'] = 'Cancelled';
                                $update_data['cancellation_reason'] = 'By Crawler';

                                $history_data['status'] = 'Cancelled';
                                $history_data['cancellation_reason'] = 'By Crawler';
                                $history_data['old_status'] = $flight_q->status;
                                $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                            }

                            __get_flight_number($flight_q);

                            if (!empty($flight_data) && !empty($flight_data['scheduled_out']) and ($flight_q->std === "" || $flight_q->std === null)) {
                                $update_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();

                                if ($flight_q->created_by_email === 0) {
                                    $update_data['created_by_email'] = 13;
                                } else if ($flight_q->created_by_email === 1) {
                                    $update_data['created_by_email'] = 13;
                                }

                                $history_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();
                                $history_data['old_std'] = $flight_q->std;
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                                $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                $update_data['abn'] = $abn;
                                $update_data['scheduled_departure_time'] = $abn;

                                $history_data['abn'] = $abn;
                                $history_data['old_abn'] = $flight_q->abn;
                                $history_data['scheduled_departure_time'] = $abn;
                                $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_out']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                                $atd = Carbon::parse($flight_data['actual_out'])->toDateTimeString();
                                $update_data['atd'] = $atd;

                                $history_data['atd'] = $atd;
                                $history_data['old_atd'] = $flight_q->atd;
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_in']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                                $ata = Carbon::parse($flight_data['actual_in'])->toDateTimeString();
                                $update_data['ata'] = $ata;

                                $history_data['ata'] = $ata;
                                $history_data['old_ata'] = $flight_q->ata;
                            }

                            if (!empty($flight_data) && !empty($flight_data['scheduled_in']) and ($flight_q->sta === "" || $flight_q->sta === null)) {
                                $update_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                                $history_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                                $history_data['old_sta'] = $flight_q->sta;
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                                $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                $update_data['tdn'] = $tdn;
                                $update_data['scheduled_arrival_time'] = $tdn;

                                $history_data['tdn'] = $tdn;
                                $history_data['old_tdn'] = $flight_q->tdn;
                                $history_data['scheduled_arrival_time'] = $tdn;
                                $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                            }

                            if (empty($flight_q->aircraft_id) && !empty($flight_data['registration'])) {
                                $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                                if ($aircraft && !empty($aircraft->id)) {
                                    $update_data['aircraft_id'] = $aircraft->id;

                                    $history_data['aircraft_id'] = $aircraft->id;
                                    $history_data['old_aircraft_id'] = $flight_q->airline_id;
                                }
                            }

                            if (empty($flight_q->aircraft_type_id) && !empty($flight_data['aircraft_type'])) {
                                $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                    ->where(function ($q) use ($flight_data) {
                                        $q->where('icao', $flight_data['aircraft_type'])->orWhere('iata_name', $flight_data['aircraft_type']);
                                    })->first();
                                if ($aircraft_type) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                } else {
                                    /*$aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'icao' => $flight_data['aircraft_type'],
                                    ]);
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;*/
                                    $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                                        $q->where('icao', $flight_data['aircraft_type'])
                                            ->orWhere('iata', $flight_data['aircraft_type']);
                                    })->first();
                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $flight_q->airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'name' => $mat->name,
                                            'icao' => $mat->icao,
                                            'iata_name' => $mat->iata,
                                            'creation_source' => 'getFlightDataApi',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                        }
                                    } else {
                                        $icao = null;
                                        $iata = null;
                                        if (strlen($flight_data['aircraft_type']) == 3) {
                                            $iata = $flight_data['aircraft_type'];
                                        } else {
                                            $icao = $flight_data['aircraft_type'];
                                        }
                                        $mat = \App\Models\Admin\MasterAircraftType::create([
                                            'icao' => $icao,
                                            'iata' => $iata,
                                        ]);

                                        if (!empty($mat)) {
                                            $aircraft_type = AircraftType::create([
                                                'airline_id' => $flight_q->airline_id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'icao' => $mat->icao,
                                                'iata' => $mat->iata,
                                                'creation_source' => 'getFlightDataApi',
                                            ]);
                                            if (!empty($aircraft_type)) {
                                                $update_data['aircraft_type_id'] = $aircraft_type->id;

                                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                            }
                                        }
                                    }
                                }
                            }

                            if (empty($flight_q->call_sign) && !empty($flight_data['atc_ident'])) {
                                $update_data['call_sign'] = $flight_data['atc_ident'];

                                $history_data['call_sign'] = $flight_data['atc_ident'];
                                $history_data['old_call_sign'] = $flight_q->call_sign;
                            }

                            if (empty($flight_q->gate) && !empty($flight_data['gate_destination'])) {
                                $update_data['gate'] = $flight_data['gate_destination'];

                                $history_data['gate'] = $flight_data['gate_destination'];
                                $history_data['old_gate'] = $flight_q->gate;
                            }

                            if (empty($flight_q->gate_dep) && !empty($flight_data['gate_origin'])) {
                                $update_data['gate_dep'] = $flight_data['gate_origin'];

                                $history_data['gate_dep'] = $flight_data['gate_origin'];
                                $history_data['old_gate_dep'] = $flight_q->gate_dep;
                            }

                            /*New Fields*/
                            if (empty($flight_q->actual_runway_off) && !empty($flight_data['actual_runway_off'])) {
                                $update_data['actual_runway_off'] = $flight_data['actual_runway_off'];
                            }
                            if (empty($flight_q->actual_runway_on) && !empty($flight_data['actual_runway_on'])) {
                                $update_data['actual_runway_on'] = $flight_data['actual_runway_on'];
                            }
                            if (empty($flight_q->terminal_origin) && !empty($flight_data['terminal_origin'])) {
                                $update_data['terminal_origin'] = $flight_data['terminal_origin'];
                            }
                            if (empty($flight_q->terminal_destination) && !empty($flight_data['terminal_destination'])) {
                                $update_data['terminal_destination'] = $flight_data['terminal_destination'];
                            }
                            if (empty($flight_q->codeshares) && !empty($flight_data['codeshares'])) {
                                $update_data['codeshares'] = implode(',', $flight_data['codeshares']);
                            }
                            if (empty($flight_q->codeshares_iata) && !empty($flight_data['codeshares_iata'])) {
                                $update_data['codeshares_iata'] = implode(',', $flight_data['codeshares_iata']);
                            }

                            $flight_q->update($update_data);
                            // Log::info('getFlightDataAPI called #' . $flight_q->id);
                            $flight_q->update(['fr_status' => 1]);

                            if ($history_data) {
                                $history_data['flight_id'] = $flight_id;
                                $history_data['created_at'] = now();
                                $history_data['updated_at'] = now();
                                $history_data['function_name'] = 'getFlightDataApi';
                                CrawlerHistory::create($history_data);
                            }
                        } else {
                            $flight_q->update(['fr_status' => 2]);
                        }
                    }
                }
            } catch (Exception $e) {
                $flight_q->update(['scrapper_failed' => 3]);
            } catch (Exception $e) {
                $flight_q->update(['fr_status' => 2]);

                Log::error('Error occurred in getFlightDataApi function : ' . $e->getMessage());
            }
        }
    }
}


if (!function_exists('updateFlightStackDataApi')) {
    function updateFlightStackDataApi($flight_id, $callFrom = "")
    {
        $flight_q = Flight::with('airline')->where('id', $flight_id)->first();
        try {
            $update_data = [];
            $history_data = [];

            if ($flight_q) {
                $airline = $flight_q->airline;
                if ($airline) {
                    $flight_no = $flight_q->flight_info;
                    $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                    $flight_iata = str_replace(' ', '', $flight_q->flight_info);

                    $responseData = Http::get('https://api.aviationstack.com/v1/flights', [
                        'access_key' => '9ee23b6f23ad36fc127100bad5e4cb0d',
                        'flight_iata' => $flight_iata,
                        'flight_date' => Carbon::parse($flight_q->flight_datetime)->toDateString(),
                    ]);

                    if ($responseData->failed()) {
                        return response()->json(['error' => 'API request failed'], 500);
                    }

                    $response = $responseData->json();

                    if (count($response['data']) < 1) {
                        if ($callFrom == "UpdateMissingData") {
                            $flight_q->update(['scrapper_failed' => 3]);
                        } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                            $flight_q->update(['sdt_three_hours' => 3]);
                        } elseif ($callFrom == "UpdateFlightSDTOneHourData") {
                            $flight_q->update(['sdt_one_hour' => 3]);
                        } elseif ($callFrom == "UpdateFlightSTD15MinData") {
                            $flight_q->update(['sdt_15_min' => 3]);
                        }

                        return;
                    }
                    $todayFlight = $response['data'][0];
                    if ($todayFlight) {
                        dd($todayFlight);
                        $flight_data = $todayFlight;
                        $departure_airport_id = 0;
                        $arrival_airport_id = 0;

                        $departureIata = $flight_data['departure']['iata'] ?? null;
                        $arrivalIata = $flight_data['arrival']['iata'] ?? null;

                        $departure_airport = Airport::where('iata_code', $departureIata)->orWhere('icao_code', $departureIata)->first();

                        if (!empty($departure_airport)) {
                            $departure_airport_id = $departure_airport->id;
                        }
                        $arrival_airport = Airport::where('iata_code', $arrivalIata)->orWhere('icao_code', $arrivalIata)->first();
                        if (!empty($arrival_airport)) {
                            $arrival_airport_id = $arrival_airport->id;
                        }

                        if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
                            if ($callFrom == "UpdateMissingData") {
                                $flight_q->update(['scrapper_failed' => 3]);
                            } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                                $flight_q->update(['sdt_three_hours' => 3]);
                            }
                            return;
                        }

                        if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
                            if ($callFrom == "UpdateMissingData") {
                                $flight_q->update(['scrapper_failed' => 3]);
                            } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                                $flight_q->update(['sdt_three_hours' => 3]);
                            }
                            return;
                        }

                        if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
                            $update_data['departure_airport_id'] = $departure_airport_id;
                            $history_data['departure_airport_id'] = $departure_airport_id;
                            $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
                        }
                        if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
                            $update_data['arrival_airport_id'] = $arrival_airport_id;
                            $history_data['arrival_airport_id'] = $departure_airport_id;
                            $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
                        }

                        __get_flight_number($flight_q);

                        if (!empty($flight_data) && !empty($flight_data['departure']['scheduled']) and ($flight_q->std === "" || $flight_q->std === null)) {
                            $update_data['std'] = Carbon::parse($flight_data['departure']['scheduled'])->toDateTimeString();

                            if ($flight_q->created_by_email === 0 || $flight_q->created_by_email === 1) {
                                $update_data['created_by_email'] = 13;
                            }

                            $history_data['std'] = Carbon::parse($flight_data['departure']['scheduled'])->toDateTimeString();
                            $history_data['old_std'] = $flight_q->std;
                        }

                        if (!empty($flight_data) && !empty($flight_data['departure']['actual']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                            $abn = Carbon::parse($flight_data['departure']['actual'])->toDateTimeString();
                            $update_data['abn'] = $abn;
                            $update_data['scheduled_departure_time'] = $abn;

                            $history_data['abn'] = $abn;
                            $history_data['old_abn'] = $flight_q->abn;
                            $history_data['scheduled_departure_time'] = $abn;
                            $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                        }

                        // if (!empty($flight_data) && !empty($flight_data['departure']['actual']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                        //     $atd = Carbon::parse($flight_data['departure']['actual'])->toDateTimeString();
                        //     $update_data['atd'] = $atd;

                        //     $history_data['atd'] = $atd;
                        //     $history_data['old_atd'] = $flight_q->atd;
                        // }

                        // if (!empty($flight_data) && !empty($flight_data['arrival']['actual']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                        //     $ata = Carbon::parse($flight_data['arrival']['actual'])->toDateTimeString();
                        //     $update_data['ata'] = $ata;

                        //     $history_data['ata'] = $ata;
                        //     $history_data['old_ata'] = $flight_q->ata;
                        // }

                        if (!empty($flight_data) && !empty($flight_data['arrival']['scheduled']) && ($flight_q->sta === "" || $flight_q->sta === null)) {
                            $update_data['sta'] = Carbon::parse($flight_data['arrival']['scheduled'])->toDateTimeString();
                            $history_data['sta'] = Carbon::parse($flight_data['arrival']['scheduled'])->toDateTimeString();
                            $history_data['old_sta'] = $flight_q->sta;
                        }

                        if (!empty($flight_data) && !empty($flight_data['arrival']['actual']) && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                            $tdn = Carbon::parse($flight_data['arrival']['actual'])->toDateTimeString();
                            $update_data['tdn'] = $tdn;
                            $update_data['scheduled_arrival_time'] = $tdn;

                            $history_data['tdn'] = $tdn;
                            $history_data['old_tdn'] = $flight_q->tdn;
                            $history_data['scheduled_arrival_time'] = $tdn;
                            $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                        }

                        if (empty($flight_q->aircraft_id) && !empty($flight_data['aircraft']['registration'])) {
                            $aircraft = registerAircraft(str_replace('-', '', $flight_data['aircraft']['registration']), $flight_q->airline_id);

                            if ($aircraft && !empty($aircraft->id)) {
                                $update_data['aircraft_id'] = $aircraft->id;

                                $history_data['aircraft_id'] = $aircraft->id;
                                $history_data['old_aircraft_id'] = $flight_q->airline_id;
                            }
                        }

                        if (empty($flight_q->aircraft_type_id) && !empty($flight_data['aircraft']['icao'])) {
                            $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                ->where(function ($q) use ($flight_data) {
                                    $q->where('icao', $flight_data['aircraft']['icao'])
                                        ->orWhere('iata_name', $flight_data['aircraft']['iata']);
                                })->first();

                            if ($aircraft_type) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                            } else {
                                /*$aircraft_type = AircraftType::create([
                                    'airline_id' => $flight_q->airline_id,
                                    'icao' => $flight_data['aircraft']['icao'],
                                    'iata_name' => $flight_data['aircraft']['iata'],
                                ]);

                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;*/
                                $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                                    $q->where('icao', $flight_data['aircraft']['icao'])
                                        ->orWhere('iata', $flight_data['aircraft']['iata']);
                                })->first();
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'name' => $mat->name,
                                        'icao' => $mat->icao,
                                        'iata_name' => $mat->iata,
                                        'creation_source' => 'updateFlightStackDataApi',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    }
                                } else {

                                    $mat = \App\Models\Admin\MasterAircraftType::create([
                                        'icao' => $flight_data['aircraft']['icao'],
                                        'iata' => $flight_data['aircraft']['iata'],
                                    ]);

                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $flight_q->airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'icao' => $mat->icao,
                                            'iata' => $mat->iata,
                                            'creation_source' => 'updateFlightStackDataApi',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                        }
                                    }
                                }
                            }
                        }

                        if (empty($flight_q->call_sign) && !empty($flight_data['flight']['icao'])) {
                            $update_data['call_sign'] = $flight_data['flight']['icao'];
                            $history_data['call_sign'] = $flight_data['flight']['icao'];
                            $history_data['old_call_sign'] = $flight_q->call_sign;
                        }

                        if (empty($flight_q->gate) && !empty($flight_data['arrival']['gate'])) {
                            $update_data['gate'] = $flight_data['arrival']['gate'];
                            $history_data['gate'] = $flight_data['arrival']['gate'];
                            $history_data['old_gate'] = $flight_q->gate;
                        }

                        if (empty($flight_q->gate_dep) && !empty($flight_data['departure']['gate'])) {
                            $update_data['gate_dep'] = $flight_data['departure']['gate'];
                            $history_data['gate_dep'] = $flight_data['departure']['gate'];
                            $history_data['old_gate_dep'] = $flight_q->gate_dep;
                        }

                        /*New Fields*/
                        if (empty($flight_q->actual_runway_off) && !empty($flight_data['departure']['actual_runway'])) {
                            $update_data['actual_runway_off'] = formatDate($flight_data['departure']['actual_runway']);
                        }
                        if (empty($flight_q->actual_runway_on) && !empty($flight_data['arrival']['actual_runway'])) {
                            $update_data['actual_runway_on'] = formatDate($flight_data['arrival']['actual_runway']);
                        }
                        if (empty($flight_q->terminal_origin) && !empty($flight_data['departure']['terminal'])) {
                            $update_data['terminal_origin'] = $flight_data['departure']['terminal'];
                        }
                        if (empty($flight_q->terminal_destination) && !empty($flight_data['arrival']['terminal'])) {
                            $update_data['terminal_destination'] = $flight_data['arrival']['terminal'];
                        }
                        // if (empty($flight_q->codeshares) && !empty($flight_data['flight']['codeshared'])) {
                        //     $update_data['codeshares'] = is_array($flight_data['flight']['codeshared'])
                        //         ? implode(',', $flight_data['flight']['codeshared'])
                        //         : $flight_data['flight']['codeshared'];
                        // }
                        // if (empty($flight_q->codeshares_iata) && !empty($flight_data['flight']['iata'])) {
                        //     $update_data['codeshares_iata'] = $flight_data['flight']['iata'];
                        // }
                        if ($callFrom == "UpdateMissingData") {
                            $update_data['scrapper_failed'] = 2;
                        } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                            $update_data['sdt_three_hours'] = 1;
                        } elseif ($callFrom == "UpdateFlightSDTOneHourData") {
                            $update_data['sdt_one_hour'] = 1;
                        } elseif ($callFrom == "UpdateFlightSTD15MinData") {
                            $update_data['sdt_15_min'] = 1;
                        }
                        $flight_q->update($update_data);
                        // Log::info('Flight ID# ' . $flight_q->id . ' Flight Num# ' . $flight_q->flight_info . ' updated by updateFlightStackDataApi ' . $callFrom);

                        if ($history_data) {
                            $history_data['flight_id'] = $flight_id;
                            $history_data['created_at'] = now();
                            $history_data['updated_at'] = now();
                            $history_data['function_name'] = $callFrom;
                            CrawlerHistory::create($history_data);
                        }
                    } else {
                        if ($callFrom == "UpdateMissingData") {
                            $flight_q->update(['scrapper_failed' => 3]);
                        } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                            $flight_q->update(['sdt_three_hours' => 3]);
                        } elseif ($callFrom == "UpdateFlightSDTOneHourData") {
                            $flight_q->update(['sdt_one_hour' => 3]);
                        } elseif ($callFrom == "UpdateFlightSTD15MinData") {
                            $flight_q->update(['sdt_15_min' => 3]);
                        }
                        // Log::info('Missing scrap through updateFlightStackDataApi Flight ID# ' . $flight_q->id . ' Flight Num# ' . $flight_q->flight_info);
                    }
                }
            }
        } catch (Exception $e) {
            if ($callFrom == "UpdateMissingData") {
                $flight_q->update(['scrapper_failed' => 3]);
            } elseif ($callFrom == "UpdateFlightSDTThreeHoursData") {
                $flight_q->update(['sdt_three_hours' => 3]);
            } elseif ($callFrom == "UpdateFlightSDTOneHourData") {
                $flight_q->update(['sdt_one_hour' => 3]);
            } elseif ($callFrom == "UpdateFlightSTD15MinData") {
                $flight_q->update(['sdt_15_min' => 3]);
            }
            Log::error('Error occurred in updateFlightStackDataApi : ' . $e->getMessage());
        }
    }
}

function formatDate($dateTime)
{
    return $dateTime ? Carbon::parse($dateTime)->format('Y-m-d H:i:s') : null;
}

if (!function_exists('flightCreateByFlightInfo')) {
    function flightCreateByFlightInfo()
    {
        // $testDate = Carbon::parse('2024-11-15'); // Set a specific date for testing
        // $startDate = $testDate->copy()->subDays(6); // Last Sunday, November 10
        // $endDate = $testDate->copy()->subDay(); // Last Friday, November 15
        // dd($startDate,$endDate);
        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today()->subDay();

        $flight = Flight::select(
            'id',
            'airline_id',
            'master_id',
            'flight_day',
            'flight_datetime',
            'flight_info',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_airport_id',
            'arrival_airport_id',
            'aircraft_id',
            'aircraft_type_id',
            'created_at'
        )
            ->where('airline_id', '>', 0)
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->where('departure_airport_id', '>', 0)
            ->where('arrival_airport_id', '>', 0)
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->where('c_next_week', 0)
            ->where('status', 'Active')
            ->orderBy('scheduled_departure_time', 'ASC')
            ->first();
        if (!empty($flight)) {
            $airline_id = $flight->airline_id;
            $departure_airport_id = $flight->departure_airport_id;
            $arrival_airport_id = $flight->arrival_airport_id;
            $isValid = airlineHandlingAirport($airline_id, $departure_airport_id, $arrival_airport_id);
            if ($isValid) {
                $givenDate = Carbon::parse($flight->flight_datetime); // Example given date
                $nextDate = $givenDate->copy()->addWeek(); // Get the same day in the next week

                $exist_flight = Flight::where('flight_datetime', $nextDate->toDateTimeString())
                    ->where('flight_info', $flight->flight_info)
                    ->where('master_id', $flight->master_id)
                    ->exists();
                if (!$exist_flight) {


                    $date = Carbon::parse($nextDate)->format('Y-m-d');
                    $flight_info = strtolower(str_replace([' ', '-'], '', $flight->flight_info));

                    if (str_starts_with($flight_info, 'EC')) {
                        $flight_info = 'U2' . substr($flight_info, 2); // Remove 'EC' and prepend 'U2'
                    }

                    try {
                        $client = new Client();
                        $userAgents = [
                            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
                        ];
                        $randomUserAgent = $userAgents[array_rand($userAgents)];
                        $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                        $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight_info, $headers);
                        $htmlContent = $client_response->getBody()->getContents();
                        $crawler = new Crawler($htmlContent);

                        // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
                        $flight_id_hex = '';
                        $dataFlightNode = $crawler->filter('[data-flight]');
                        if ($dataFlightNode->count() > 0) {
                            $flight_id_hex = $dataFlightNode->attr('data-flight');
                        }

                        $table = $crawler->filter('#tbl-datatable');
                        $data = [];
                        if ($table->count() > 0) {
                            $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                                if ($tr->filter('td')->count() > 0) {
                                    $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                        return trim($td->text());
                                    });
                                    if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                                        $data[] = [
                                            'date' => $rowData[2] ?? '-',
                                            'from' => $rowData[3] ?? '-',
                                            'to' => $rowData[4] ?? '-',
                                            'flight_info' => $rowData[5] ?? '',

                                        ];
                                    }
                                }
                            });
                        }
                        $data = collect($data);
                        if ($data->isNotEmpty()) {
                            $pattern = '/\((.*?)\)/';
                            $data = $data->map(function ($item) use ($pattern) {
                                $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                                preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                                preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                                $item['flight_info'] = trim(preg_replace('/\((.*?)\)/', '', $item['flight_info']));

                                return $item;
                            });

                            $result = $data->where('date', $date)->first();
                            if (isset($result) && count($result) > 0) {
                                $my_time = Carbon::now('UTC');
                                $time = $my_time->toDateTimeString();
                                $message_datetime = $time;
                                $message_id = '000';
                                $message_subject = 'scrapper entry';
                                $message_source = 'scrapper';
                                $message_received = $time;
                                $message_body = "CRF\n" . $flight_info;

                                $message_type = IMAPMsgs::getMsgType($message_body);
                                if (empty($message_type)) {
                                    $message_type = Str::before($message_body, "\n");
                                }
                                if (IMAPMsgs::where(['message' => $message_body])->whereDate('received_datetime', $my_time->format('Y-m-d'))->count() == 0) {
                                    $new_message = IMAPMsgs::create([
                                        'message_type' => trim($message_type),
                                        'message_no' => $message_id,
                                        'message' => $message_body,
                                        'source' => $message_source,
                                        'subject' => $message_subject,
                                        'attachment' => "",
                                        'received_datetime' => $message_received,
                                        'created_at' => Carbon::now('UTC')->toDateTimeString(),
                                    ]);
                                    createFlightSchedule($new_message);
                                }
                                // Log::info("New flight create flightCreateByFlightInfo : " . $flight->flight_datetime . "==" . $nextDate->toDateTimeString() . '==' . $flight->flight_info);
                                $flight->update(['c_next_week' => 1]);
                            } else {
                                Log::error('flightCreateByFlightInfo message exists : ' . $flight->id . "=" . $flight->flight_info);
                                $flight->update(['c_next_week' => 2]);
                            }
                        } else {
                            Log::error('flightCreateByFlightInfo empty : ' . $flight->id . "=" . $flight->flight_info);
                            $flight->update(['c_next_week' => 2]);
                        }
                    } catch (Exception $e) {
                        $flight->update(['c_next_week' => 2]);
                        Log::error('Error occurred in flightCreateByFlightInfo  : ' . $flight->id . "=" . $flight->flight_info . $e->getMessage());
                    }
                    //End search and create
                } else {
                    // Log::info("Flight already exists: ".$flight->id);
                    $flight->update(['c_next_week' => 3]);
                }
            } else {
                \Log::info("No handling flight. (Auto Removed): " . $flight->id . ' ' . $flight->flight_info);
                $flight->update([
                    'status' => 'Removed',
                    'removal_reason' => 'No handling flight. (Auto Removed)',
                ]);
                \App\Models\Admin\FlightSequences::where('flight_id', $flight->id)->delete();
                $flight->delete();
            }
        }
    }
}

if (!function_exists('flightStatusFromFightRadar')) {
    function flightStatusFromFightRadar($flight, $flight_data)
    {
        $date = $flight->flight_datetime;
        $date = Carbon::parse($date)->format('Y-m-d');
        $flight_info = strtolower(str_replace([' ', '-'], '', $flight->flight_info));
        try {
            $client = new Client();
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];
            $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
            $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight_info, $headers);
            $htmlContent = $client_response->getBody()->getContents();
            $crawler = new Crawler($htmlContent);

            // $flight_id_hex = !empty($crawler->filter('[data-flight]')->attr('data-flight')) ? $crawler->filter('[data-flight]')->attr('data-flight') : "";
            $flight_id_hex = '';
            $dataFlightNode = $crawler->filter('[data-flight]');
            if ($dataFlightNode->count() > 0) {
                $flight_id_hex = $dataFlightNode->attr('data-flight');
            }

            $table = $crawler->filter('#tbl-datatable');
            $data = [];
            if ($table->count() > 0) {
                $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                    if ($tr->filter('td')->count() > 0) {
                        $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                            return trim($td->text());
                        });
                        if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                            $data[] = [
                                'date' => $rowData[2] ?? '-',
                                'from' => $rowData[3] ?? '-',
                                'to' => $rowData[4] ?? '-',
                                'aircraft' => $rowData[5] ?? '', //aircraft_type
                                'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                            ];
                        }
                    }
                });
            }
            $data = collect($data);
            if ($data->isNotEmpty()) {
                $pattern = '/\((.*?)\)/';
                $data = $data->map(function ($item) use ($pattern) {
                    $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];

                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                    if (is_numeric($item['aircraft_reg'])) {
                        $item['aircraft_reg'] = "";
                    }

                    $new_tdn = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Unknown') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Canceled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'cancelled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'Diverted to') !== false) {
                        $new_tdn = $item['tdn'];
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    return $item;
                });

                if ($flight_data['origin']) {
                    $data = $data->where('from', $flight_data['origin']['code_iata']);
                }
                if ($flight_data['destination']) {
                    $data = $data->where('to', $flight_data['destination']['code_iata']);
                }
                $datum = $data->where('date', $date)->first();
                if (isset($datum) && count($datum) > 0) {
                    $tdn = $datum['tdn'];
                    if (!empty($tdn) && $tdn === "cancelled") {
                        return true;
                    } else {
                        return false;
                    }
                } else {
                    \Log::info("flightStatusFromFightRadar Empty 2 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
                    return false;
                }
            } else {
                \Log::info("flightStatusFromFightRadar Empty 1 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
                return false;
            }
        } catch (Exception $e) {
            \Log::info('flightStatusFromFightRadar Error' . $flight->flight_info . ' ID# ' . $flight->id . ' ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('updateFlightData12AM')) {
    function updateFlightData12AM()
    {
        set_time_limit(3600);
        $h_airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        $currentDate = Carbon::yesterday();
        $startDate = $currentDate->copy()->startOfDay();
        $endDate = $currentDate->copy()->endOfDay();

        // $targetDate = Carbon::create(2024, 11, 12);
        // $startDate = $targetDate->copy()->startOfDay();
        // $endDate = $targetDate->copy()->endOfDay();

        $flights = Flight::where('is_processed', '<>', 2)
            ->whereNotNull('airline_id')
            ->where('flight_datetime', '>=', $startDate)
            ->where('flight_datetime', '<=', $endDate)
            ->where(function ($query) {
                $query->whereNull('ata')
                    ->orWhereNull('atd');
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->get();
        // \Log::info("Starting Update Missing data at 12 AM " . $startDate . '--' . $endDate . '--' . count($flights));
        foreach ($flights as $key => $flight_q) {
            if (checkFALimits()) {
                try {
                    $update_data = [];
                    $history_data = [];
                    if ($flight_q) {
                        $airline = $flight_q->airline;
                        if ($airline) {
                            $flight_no = $flight_q->flight_info;
                            $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                            $flightaware = new FlightAware();
                            $params = [
                                'ident_type' => 'registration',
                                'start' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T00:00:00Z',
                                'end' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T23:59:59Z',
                                'max_pages' => 1,
                            ];
                            $response = $flightaware->getFlightById($flight_icao, $params);
                            if ($response['flights']) {
                                $flight_data = [];
                                if (count($response['flights']) > 0) {
                                    $depAriportIata = ($flight_q->departureAirport) ? $flight_q->departureAirport->iata_code : "";
                                    $arrAriportIata = ($flight_q->arrivalAirport) ? $flight_q->arrivalAirport->iata_code : "";
                                    foreach ($response['flights'] as $key => $f) {
                                        if ($f['origin']['code_iata'] == $depAriportIata && $f['destination']['code_iata'] == $arrAriportIata) {
                                            $flight_data = $f;
                                        }
                                    }
                                } else {
                                    $flight_data = $response['flights'][0];
                                }
                                if (count($flight_data) < 1) {
                                    $flight_q->update([$flag => $fr_status]);
                                    continue;
                                }

                                \App\Models\Admin\FlightDataApiResponse::create([
                                    'flight_id' => $flight_q->id,
                                    'flight_info' => $flight_q->flight_info,
                                    'api_response' => json_encode($flight_data),
                                    'call_function' => 'updateFlightData12AM',
                                    'type' => 'AF',
                                ]);

                                $atd_val = "";
                                $ata_val = "";

                                if (!empty($flight_data) && $flight_data['cancelled'] === true) {
                                    $r = flightStatusFromFightRadar($flight_q, $flight_data);
                                    if ($r) {
                                        $update_data['status'] = 'Cancelled';
                                        $update_data['cancellation_reason'] = 'By Crawler';

                                        $history_data['status'] = 'Cancelled';
                                        $history_data['cancellation_reason'] = 'By Crawler';
                                        $history_data['old_status'] = $flight_q->status;
                                        $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                                    } else {
                                        $update_data['status'] = 'Active';
                                        $update_data['cancellation_reason'] = '';

                                        $history_data['status'] = 'Active';
                                        $history_data['cancellation_reason'] = '';
                                        $history_data['old_status'] = $flight_q->status;
                                        $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                                    }
                                }

                                if (!empty($flight_data) && !empty($flight_data['scheduled_out']) and ($flight_q->std === "" || $flight_q->std === null)) {
                                    $update_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();

                                    if ($flight_q->created_by_email === 0) {
                                        $update_data['created_by_email'] = 13;
                                    } else if ($flight_q->created_by_email === 1) {
                                        $update_data['created_by_email'] = 13;
                                    }

                                    $history_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();
                                    $history_data['old_std'] = $flight_q->std;
                                }

                                if (!empty($flight_data) && !empty($flight_data['scheduled_in']) and ($flight_q->sta === "" || $flight_q->sta === null)) {
                                    $update_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                                    $history_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                                    $history_data['old_sta'] = $flight_q->sta;
                                }

                                //New
                                if (!empty($flight_data) && !empty($flight_data['estimated_out'])) {
                                    $etd = Carbon::parse($flight_data['estimated_out'])->toDateTimeString();
                                    $update_data['etd'] = $etd;

                                    $history_data['etd'] = $etd;
                                    $history_data['old_etd'] = $flight_q->etd;
                                }

                                if (!empty($flight_data) && !empty($flight_data['estimated_in'])) {
                                    $eta = Carbon::parse($flight_data['estimated_in'])->toDateTimeString();

                                    $update_data['eta'] = $eta;
                                    $history_data['eta'] = $eta;
                                    $history_data['old_eta'] = $flight_q->eta;
                                }

                                if (!empty($flight_data) && !empty($flight_data['route'])) {
                                    $update_data['route'] = $flight_data['route'];
                                }
                                //New

                                if (!empty($flight_data) && !empty($flight_data['actual_out']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                                    $atd = Carbon::parse($flight_data['actual_out'])->toDateTimeString();

                                    $atd_val = $atd;

                                    $update_data['atd'] = $atd;
                                    $update_data['update_atd'] = 1;
                                    $history_data['atd'] = $atd;
                                    $history_data['old_atd'] = $flight_q->atd;
                                }

                                if (!empty($flight_data) && !empty($flight_data['actual_in']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                                    $ata = Carbon::parse($flight_data['actual_in'])->toDateTimeString();
                                    $ata_val = $ata;

                                    $update_data['ata'] = $ata;
                                    $update_data['update_ata'] = 1;

                                    $history_data['ata'] = $ata;
                                    $history_data['old_ata'] = $flight_q->ata;
                                }

                                if (!empty($flight_data) && !empty($flight_data['actual_off']) && !empty($flight_data['actual_on'])) {
                                    $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                    $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                    if ($abn != $tdn) {
                                        if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                                            $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                            $update_data['abn'] = $abn;
                                            $update_data['scheduled_departure_time'] = $abn;

                                            $history_data['abn'] = $abn;
                                            $history_data['old_abn'] = $flight_q->abn;
                                            $history_data['scheduled_departure_time'] = $abn;
                                            $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                                        }

                                        if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                                            $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                            $update_data['tdn'] = $tdn;
                                            $update_data['scheduled_arrival_time'] = $tdn;

                                            $history_data['tdn'] = $tdn;
                                            $history_data['old_tdn'] = $flight_q->tdn;
                                            $history_data['scheduled_arrival_time'] = $tdn;
                                            $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                                        }
                                    }
                                } else {
                                    if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                                        $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                        $update_data['abn'] = $abn;
                                        $update_data['scheduled_departure_time'] = $abn;

                                        $history_data['abn'] = $abn;
                                        $history_data['old_abn'] = $flight_q->abn;
                                        $history_data['scheduled_departure_time'] = $abn;
                                        $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                                    }

                                    if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                                        $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                        $update_data['tdn'] = $tdn;
                                        $update_data['scheduled_arrival_time'] = $tdn;

                                        $history_data['tdn'] = $tdn;
                                        $history_data['old_tdn'] = $flight_q->tdn;
                                        $history_data['scheduled_arrival_time'] = $tdn;
                                        $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                                    }
                                }

                                if (empty($flight_q->aircraft_id) && !empty($flight_data['registration'])) {
                                    $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                                    if ($aircraft && !empty($aircraft->id)) {
                                        $update_data['aircraft_id'] = $aircraft->id;
                                        $history_data['aircraft_id'] = $aircraft->id;
                                    }
                                }

                                if (!empty($flight_data['aircraft_type'])) {
                                    $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                        ->where(function ($q) use ($flight_data) {
                                            $q->where('icao', $flight_data['aircraft_type'])
                                                ->orWhere('iata_name', $flight_data['aircraft_type']);
                                        })->first();
                                    if ($aircraft_type) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    } else {
                                        $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                                            $q->where('icao', $flight_data['aircraft_type'])
                                                ->orWhere('iata', $flight_data['aircraft_type']);
                                        })->first();
                                        if (!empty($mat)) {
                                            $aircraft_type = AircraftType::create([
                                                'airline_id' => $flight_q->airline_id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'name' => $mat->name,
                                                'icao' => $mat->icao,
                                                'iata_name' => $mat->iata,
                                                'creation_source' => 'updateFlightData12AM',
                                            ]);
                                            if (!empty($aircraft_type)) {
                                                $update_data['aircraft_type_id'] = $aircraft_type->id;

                                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                            }
                                        } else {
                                            $icao = null;
                                            $iata = null;
                                            if (strlen($flight_data['aircraft_type']) == 3) {
                                                $iata = $flight_data['aircraft_type'];
                                            } else {
                                                $icao = $flight_data['aircraft_type'];
                                            }
                                            $mat = \App\Models\Admin\MasterAircraftType::create([
                                                'icao' => $icao,
                                                'iata' => $iata,
                                            ]);
                                            if (!empty($mat)) {
                                                $aircraft_type = AircraftType::create([
                                                    'airline_id' => $flight_q->airline_id,
                                                    'aircraft_type_master_id' => $mat->id,
                                                    'icao' => $mat->icao,
                                                    'iata' => $mat->iata,
                                                    'creation_source' => 'updateFlightData12AM',
                                                ]);
                                                if (!empty($aircraft_type)) {
                                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                                }
                                            }
                                        }
                                    }
                                }

                                if (empty($flight_q->call_sign) && !empty($flight_data['atc_ident'])) {
                                    $update_data['call_sign'] = $flight_data['atc_ident'];

                                    $history_data['call_sign'] = $flight_data['atc_ident'];
                                    $history_data['old_call_sign'] = $flight_q->call_sign;
                                } elseif (empty($flight_q->call_sign) && !empty($flight_data['ident_icao'])) {
                                    $update_data['call_sign'] = $flight_data['ident_icao'];

                                    $history_data['call_sign'] = $flight_data['ident_icao'];
                                    $history_data['old_call_sign'] = $flight_q->call_sign;
                                }

                                /*if (empty($flight_q->gate) && !empty($flight_data['gate_destination'])) {
                                    $update_data['gate'] = $flight_data['gate_destination'];

                                    $history_data['gate'] = $flight_data['gate_destination'];
                                    $history_data['old_gate'] = $flight_q->gate;
                                }

                                if (empty($flight_q->gate_dep) && !empty($flight_data['gate_origin'])) {
                                    $update_data['gate_dep'] = $flight_data['gate_origin'];

                                    $history_data['gate_dep'] = $flight_data['gate_origin'];
                                    $history_data['old_gate_dep'] = $flight_q->gate_dep;
                                }*/

                                if (empty($flight_q->gate_dep) && !empty($flight_data['gate_destination'])) {
                                    $update_data['gate_dep'] = $flight_data['gate_destination'];

                                    $history_data['gate_dep'] = $flight_data['gate_destination'];
                                    $history_data['old_gate_dep'] = $flight_q->gate_dep;
                                }

                                if (empty($flight_q->gate) && !empty($flight_data['gate_origin'])) {
                                    $update_data['gate'] = $flight_data['gate_origin'];

                                    $history_data['gate'] = $flight_data['gate_origin'];
                                    $history_data['old_gate'] = $flight_q->gate;
                                }

                                // Log::info('Update 12 AM ' . $flight_q->flight_info . ' ' . $flight_q->id . ' ATD: ' . $atd_val . ' ATA: ' . $ata_val);
                                $update_data['is_processed'] = 2;
                                $flight_q->update($update_data);

                                // $flight_q->update(['is_processed' => 2]);
                                if ($history_data) {
                                    $history_data['flight_id'] = $flight_q->id;
                                    $history_data['created_at'] = now();
                                    $history_data['updated_at'] = now();
                                    $history_data['function_name'] = 'updateFlightData12AM';
                                    CrawlerHistory::create($history_data);
                                }
                            } else {
                                Log::error('Failed Update 12 AM ' . $flight_q->flight_info);
                                $flight_q->update(['is_processed' => 2]);
                            }
                        }
                    }
                } catch (Exception $e) {
                    $flight_q->update(['is_processed' => 2]);
                    Log::error('Error occurred in function 12AM: ' . $e->getMessage());
                }

                sleep(40);
            }
        }
    }
}

if (!function_exists('flightAware15Min')) {
    function flightAware15Min($flight_id, $flag, $fr_status)
    {
        if (checkFALimits()) {
            $flight_q = Flight::with('airline:id,name,iata,icao', 'departureAirport', 'arrivalAirport')->where('id', $flight_id)->first();
            $update_data = [];
            $history_data = [];

            try {
                $airline = $flight_q->airline;
                $flight_no = $flight_q->flight_info;
                $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                $flightaware = new FlightAware();
                $params = [
                    'ident_type' => 'registration',
                    'start' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T00:00:00Z',
                    'end' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T23:59:59Z',
                    'max_pages' => 1,
                ];
                $response = $flightaware->getFlightById($flight_icao, $params);
                if ($response['flights']) {

                    $flight_data = [];
                    if (count($response['flights']) > 0) {
                        $depAriportIata = ($flight_q->departureAirport) ? $flight_q->departureAirport->iata_code : "";
                        $arrAriportIata = ($flight_q->arrivalAirport) ? $flight_q->arrivalAirport->iata_code : "";
                        foreach ($response['flights'] as $key => $f) {
                            if ($f['origin']['code_iata'] == $depAriportIata && $f['destination']['code_iata'] == $arrAriportIata) {
                                $flight_data = $f;
                            }
                        }
                    } else {
                        $flight_data = $response['flights'][0];
                    }
                    if (count($flight_data) < 1) {
                        $flight_q->update([$flag => $fr_status]);
                        return true;
                    }

                    \App\Models\Admin\FlightDataApiResponse::create([
                        'flight_id' => $flight_q->id,
                        'flight_info' => $flight_q->flight_info,
                        'api_response' => json_encode($flight_data),
                        'call_function' => 'flightAware15Min',
                        'type' => 'AF',
                    ]);

                    $atd_val = $flight_q->atd;
                    $ata_val = $flight_q->ata;

                    if (!empty($flight_data) && $flight_data['cancelled'] === true) {
                        $update_data['status'] = 'Cancelled';
                        $update_data['cancellation_reason'] = 'By Crawler';

                        $history_data['status'] = 'Cancelled';
                        $history_data['cancellation_reason'] = 'By Crawler';
                        $history_data['old_status'] = $flight_q->status;
                        $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                    }

                    if (!empty($flight_data) && !empty($flight_data['scheduled_out']) and ($flight_q->std === "" || $flight_q->std === null)) {
                        $update_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();

                        if ($flight_q->created_by_email === 0) {
                            $update_data['created_by_email'] = 13;
                        } else if ($flight_q->created_by_email === 1) {
                            $update_data['created_by_email'] = 13;
                        }

                        $history_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();
                        $history_data['old_std'] = $flight_q->std;
                    }

                    if (!empty($flight_data) && !empty($flight_data['scheduled_in']) and ($flight_q->sta === "" || $flight_q->sta === null)) {
                        $update_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                        $history_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                        $history_data['old_sta'] = $flight_q->sta;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_out']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                        $atd = Carbon::parse($flight_data['actual_out'])->toDateTimeString();

                        $atd_val = $atd;

                        $update_data['atd'] = $atd;
                        $update_data['update_atd'] = 1;
                        $history_data['atd'] = $atd;
                        $history_data['old_atd'] = $flight_q->atd;
                    }

                    //New
                    if (!empty($flight_data) && !empty($flight_data['estimated_out'])) {
                        $etd = Carbon::parse($flight_data['estimated_out'])->toDateTimeString();
                        $update_data['etd'] = $etd;

                        $history_data['etd'] = $etd;
                        $history_data['old_etd'] = $flight_q->etd;

                        if (!empty($flight_data) && !empty($flight_data['scheduled_out'])) {
                            $std = Carbon::parse($flight_data['scheduled_out']);
                            $etd = Carbon::parse($flight_data['estimated_out']);
                            if ($etd->greaterThan($std->copy()->addMinutes(15))) {
                                $etd_plus_15 = $etd->addMinutes(15); // Adds 15 minutes to etd

                                // Add 15 minutes
                                // $etd_plus_15 = Carbon::parse($etd)->addMinutes(10);

                                // Get the difference in minutes from the current time
                                $etd_diff_in_minutes = Carbon::now()->diffInMinutes($etd_plus_15);

                                dispatch(new \App\Jobs\ProcessFlightAwareJob($flight_q->id))->delay(now()->addMinutes($etd_diff_in_minutes))->onQueue('call-flight-aware-api');
                            }
                        }
                    }

                    if (!empty($flight_data) && !empty($flight_data['estimated_in'])) {
                        $eta = Carbon::parse($flight_data['estimated_in'])->toDateTimeString();

                        $update_data['eta'] = $eta;
                        $history_data['eta'] = $eta;
                        $history_data['old_eta'] = $flight_q->eta;

                        if (!empty($flight_data) && !empty($flight_data['scheduled_out'])) {
                            $sta = Carbon::parse($flight_data['scheduled_in']);
                            $eta = Carbon::parse($flight_data['estimated_in']);
                            if ($eta->greaterThan($sta->copy()->addMinutes(15))) {
                                $eta_plus_15 = $eta->addMinutes(15); // Adds 15 minutes to etd

                                // Add 15 minutes
                                // $etd_plus_15 = Carbon::parse($etd)->addMinutes(10);

                                // Get the difference in minutes from the current time
                                $eta_diff_in_minutes = Carbon::now()->diffInMinutes($eta_plus_15);

                                dispatch(new \App\Jobs\ProcessFlightAwareJob($flight_q->id))->delay(now()->addMinutes($eta_diff_in_minutes))->onQueue('call-flight-aware-api');
                            }
                        }

                        // // Add 15 minutes
                        // $eta_plus_15 = Carbon::parse($eta)->addMinutes(10);

                        // // Get the difference in minutes from the current time
                        // $eta_diff_in_minutes = Carbon::now()->diffInMinutes($eta_plus_15);
                        // dispatch(new \App\Jobs\ProcessFlightAwareJob($flight_q->id))->delay(now()->addMinutes($eta_diff_in_minutes))->onQueue('call-flight-aware-api');
                    }

                    if (!empty($flight_data) && !empty($flight_data['route'])) {
                        $update_data['route'] = $flight_data['route'];
                    }
                    //New

                    if (!empty($flight_data) && !empty($flight_data['actual_in']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                        $ata = Carbon::parse($flight_data['actual_in'])->toDateTimeString();
                        $ata_val = $ata;

                        $update_data['ata'] = $ata;
                        $update_data['update_ata'] = 1;

                        $history_data['ata'] = $ata;
                        $history_data['old_ata'] = $flight_q->ata;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_off']) && !empty($flight_data['actual_on'])) {
                        $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                        $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                        if ($abn != $tdn) {
                            if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                                $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                $update_data['abn'] = $abn;
                                $update_data['scheduled_departure_time'] = $abn;

                                $history_data['abn'] = $abn;
                                $history_data['old_abn'] = $flight_q->abn;
                                $history_data['scheduled_departure_time'] = $abn;
                                $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                                $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                $update_data['tdn'] = $tdn;
                                $update_data['scheduled_arrival_time'] = $tdn;

                                $history_data['tdn'] = $tdn;
                                $history_data['old_tdn'] = $flight_q->tdn;
                                $history_data['scheduled_arrival_time'] = $tdn;
                                $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                            }
                        }
                    } else {
                        if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                            $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                            $update_data['abn'] = $abn;
                            $update_data['scheduled_departure_time'] = $abn;

                            $history_data['abn'] = $abn;
                            $history_data['old_abn'] = $flight_q->abn;
                            $history_data['scheduled_departure_time'] = $abn;
                            $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                        }

                        if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                            $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                            $update_data['tdn'] = $tdn;
                            $update_data['scheduled_arrival_time'] = $tdn;

                            $history_data['tdn'] = $tdn;
                            $history_data['old_tdn'] = $flight_q->tdn;
                            $history_data['scheduled_arrival_time'] = $tdn;
                            $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                        }
                    }
                    // if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                    //     $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                    //     $update_data['abn'] = $abn;
                    //     $update_data['scheduled_departure_time'] = $abn;

                    //     $history_data['abn'] = $abn;
                    //     $history_data['old_abn'] = $flight_q->abn;
                    //     $history_data['scheduled_departure_time'] = $abn;
                    //     $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                    // }

                    // if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                    //     $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                    //     $update_data['tdn'] = $tdn;
                    //     $update_data['scheduled_arrival_time'] = $tdn;

                    //     $history_data['tdn'] = $tdn;
                    //     $history_data['old_tdn'] = $flight_q->tdn;
                    //     $history_data['scheduled_arrival_time'] = $tdn;
                    //     $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                    // }

                    if ((config("app.CLIENT_ID") == 3) && !empty($flight_data['registration'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;
                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight_q->aircraft_id;
                        }
                    } elseif (empty($flight_q->aircraft_id) && !empty($flight_data['registration'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;
                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight_q->aircraft_id;
                        }
                    }

                    if (!empty($flight_data['aircraft_type'])) {
                        $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                            ->where(function ($q) use ($flight_data) {
                                $q->where('icao', $flight_data['aircraft_type'])
                                    ->orWhere('iata_name', $flight_data['aircraft_type']);
                            })->first();
                        if ($aircraft_type) {
                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                        } else {
                            $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                                $q->where('icao', $flight_data['aircraft_type'])
                                    ->orWhere('iata', $flight_data['aircraft_type']);
                            })->first();
                            if (!empty($mat)) {
                                $aircraft_type = AircraftType::create([
                                    'airline_id' => $flight_q->airline_id,
                                    'aircraft_type_master_id' => $mat->id,
                                    'name' => $mat->name,
                                    'icao' => $mat->icao,
                                    'iata_name' => $mat->iata,
                                    'creation_source' => 'flightAware15Min',
                                ]);
                                if (!empty($aircraft_type)) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                }
                            } else {
                                $icao = null;
                                $iata = null;
                                if (strlen($flight_data['aircraft_type']) == 3) {
                                    $iata = $flight_data['aircraft_type'];
                                } else {
                                    $icao = $flight_data['aircraft_type'];
                                }
                                $mat = \App\Models\Admin\MasterAircraftType::create([
                                    'icao' => $icao,
                                    'iata' => $iata,
                                ]);
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'icao' => $mat->icao,
                                        'iata' => $mat->iata,
                                        'creation_source' => 'flightAware15Min',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    }
                                }
                            }
                        }
                    }

                    //atc_ident par ident_icao daal de
                    if (empty($flight_q->call_sign) && !empty($flight_data['atc_ident'])) {
                        $update_data['call_sign'] = $flight_data['atc_ident'];

                        $history_data['call_sign'] = $flight_data['atc_ident'];
                        $history_data['old_call_sign'] = $flight_q->call_sign;
                    } elseif (empty($flight_q->call_sign) && !empty($flight_data['ident_icao'])) {
                        $update_data['call_sign'] = $flight_data['ident_icao'];

                        $history_data['call_sign'] = $flight_data['ident_icao'];
                        $history_data['old_call_sign'] = $flight_q->call_sign;
                    }

                    if (empty($flight_q->gate_dep) && !empty($flight_data['gate_destination'])) {
                        $update_data['gate_dep'] = $flight_data['gate_destination'];

                        $history_data['gate_dep'] = $flight_data['gate_destination'];
                        $history_data['old_gate_dep'] = $flight_q->gate_dep;
                        /*$update_data['gate'] = $flight_data['gate_destination'];

                        $history_data['gate'] = $flight_data['gate_destination'];
                        $history_data['old_gate'] = $flight_q->gate;*/
                    }

                    if (empty($flight_q->gate) && !empty($flight_data['gate_origin'])) {
                        $update_data['gate'] = $flight_data['gate_origin'];

                        $history_data['gate'] = $flight_data['gate_origin'];
                        $history_data['old_gate'] = $flight_q->gate;
                        /*$update_data['gate_dep'] = $flight_data['gate_origin'];

                        $history_data['gate_dep'] = $flight_data['gate_origin'];
                        $history_data['old_gate_dep'] = $flight_q->gate_dep;*/
                    }

                    // Log::info('Flight Update function flightAware15Min ' . $fr_status . ' ' . $flight_q->flight_info . ' ' . $flight_q->id . ' datetime ' . $flight_q->flight_datetime . ' record: ' . json_encode($flight_data));
                    $update_data[$flag] = $fr_status;
                    $flight_q->update($update_data);

                    if ($history_data) {
                        $history_data['flight_id'] = $flight_q->id;
                        $history_data['created_at'] = now();
                        $history_data['updated_at'] = now();
                        $history_data['function_name'] = 'flightAware15Min';
                        CrawlerHistory::create($history_data);
                    }
                } else {
                    Log::error('Failed Update function flightAware15Min: ' . $fr_status . ' ' . $flight_q->flight_info);
                    $flight_q->update([$flag => $fr_status]);
                }
            } catch (Exception $e) {
                Log::error('Error occurred in function flightAware15Min: ' . $fr_status . ' ' . $flight_q->flight_info . $e->getMessage());
                $flight_q->update([$flag => $fr_status]);
            }
        }
    }
}

if (!function_exists('getFlightAeroDataBox')) {
    function getFlightAeroDataBox($searchBy, $flightNumber)
    {
        $flightNumber = str_replace(' ', '', $flightNumber); // Result: "BA974"
        $url = "https://aerodatabox.p.rapidapi.com/flights/{$searchBy}/{$flightNumber}?withAircraftImage=false&withLocation=false";
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "x-rapidapi-host: aerodatabox.p.rapidapi.com",
                "x-rapidapi-key: d55f1e3125msh941df03a21296c3p155fd1jsn93fb7c1fdf12"
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            // Optionally log or handle error differently
            return ['error' => $err];
        }
        return json_decode($response, true); // Return decoded JSON as array
    }
}
if (!function_exists('processAeroDataBox')) {
    function processAeroDataBox($flight_no)
    {

        $fr_status = 1;
        $flag = 1;
        $flight_q = Flight::with('airline:id,name,iata,icao', 'departureAirport', 'arrivalAirport')->where('id', $flight_no)->first();
        $update_data = [];
        $history_data = [];

        // try {
        $airline = $flight_q->airline;
        $flight_no = $flight_q->flight_info;
        $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";

        // Get flight data from AeroDataBox
        $response = getFlightAeroDataBox('number', $flight_no);

        if (!empty($response) && is_array($response) && count($response) > 0) {
            $flight_data = $response[0]; // Get first flight data

            \App\Models\Admin\FlightDataApiResponse::create([
                'flight_id' => $flight_q->id,
                'flight_info' => $flight_q->flight_info,
                'api_response' => json_encode($flight_data),
                'call_function' => 'processAeroDataBox',
                'type' => 'ADB',
            ]);

            $atd_val = $flight_q->atd;
            $ata_val = $flight_q->ata;

            if (!empty($flight_data) && $flight_data['status'] === 'Cancelled') {
                $update_data['status'] = 'Cancelled';
                $update_data['cancellation_reason'] = 'By Crawler';

                $history_data['status'] = 'Cancelled';
                $history_data['cancellation_reason'] = 'By Crawler';
                $history_data['old_status'] = $flight_q->status;
                $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
            }

            // Handle scheduled departure time (STD)
            if (!empty($flight_data['departure']['scheduledTime']['utc']) && ($flight_q->std === "" || $flight_q->std === null)) {
                $update_data['std'] = Carbon::parse($flight_data['departure']['scheduledTime']['utc'])->toDateTimeString();

                if ($flight_q->created_by_email === 0 || $flight_q->created_by_email === 1) {
                    $update_data['created_by_email'] = 13;
                }

                $history_data['std'] = Carbon::parse($flight_data['departure']['scheduledTime']['utc'])->toDateTimeString();
                $history_data['old_std'] = $flight_q->std;
            }

            // Handle scheduled arrival time (STA)
            if (!empty($flight_data['arrival']['scheduledTime']['utc']) && ($flight_q->sta === "" || $flight_q->sta === null)) {
                $update_data['sta'] = Carbon::parse($flight_data['arrival']['scheduledTime']['utc'])->toDateTimeString();
                $history_data['sta'] = Carbon::parse($flight_data['arrival']['scheduledTime']['utc'])->toDateTimeString();
                $history_data['old_sta'] = $flight_q->sta;
            }

            // Handle estimated departure time (ETD)
            if (!empty($flight_data['departure']['revisedTime']['utc'])) {
                $etd = Carbon::parse($flight_data['departure']['revisedTime']['utc'])->toDateTimeString();
                $update_data['etd'] = $etd;
                $history_data['etd'] = $etd;
                $history_data['old_etd'] = $flight_q->etd;

                if (!empty($flight_data['departure']['scheduledTime']['utc'])) {
                    $std = Carbon::parse($flight_data['departure']['scheduledTime']['utc']);
                    $etd_time = Carbon::parse($flight_data['departure']['revisedTime']['utc']);
                    if ($etd_time->greaterThan($std->copy()->addMinutes(15))) {
                        $etd_plus_15 = $etd_time->addMinutes(15);
                        $etd_diff_in_minutes = Carbon::now()->diffInMinutes($etd_plus_15);
                        dispatch(new \App\Jobs\ProcessFlightAwareJob($flight_q->id))->delay(now()->addMinutes($etd_diff_in_minutes))->onQueue('call-flight-aware-api');
                    }
                }
            }

            // Handle estimated arrival time (ETA)
            if (!empty($flight_data['arrival']['revisedTime']['utc'])) {
                $eta = Carbon::parse($flight_data['arrival']['revisedTime']['utc'])->toDateTimeString();
                $update_data['eta'] = $eta;
                $history_data['eta'] = $eta;
                $history_data['old_eta'] = $flight_q->eta;

                if (!empty($flight_data['arrival']['scheduledTime']['utc'])) {
                    $sta = Carbon::parse($flight_data['arrival']['scheduledTime']['utc']);
                    $eta_time = Carbon::parse($flight_data['arrival']['revisedTime']['utc']);
                    if ($eta_time->greaterThan($sta->copy()->addMinutes(15))) {
                        $eta_plus_15 = $eta_time->addMinutes(15);
                        $eta_diff_in_minutes = Carbon::now()->diffInMinutes($eta_plus_15);
                        dispatch(new \App\Jobs\ProcessFlightAwareJob($flight_q->id))->delay(now()->addMinutes($eta_diff_in_minutes))->onQueue('call-aero-data-box-api');
                    }
                }
            }

            // Handle aircraft registration and type
            if (empty($flight_q->aircraft_id) && !empty($flight_data['aircraft']['reg'])) {
                $aircraft = registerAircraft(str_replace('-', '', $flight_data['aircraft']['reg']), $flight_q->airline_id);
                if ($aircraft && !empty($aircraft->id)) {
                    $update_data['aircraft_id'] = $aircraft->id;
                    $history_data['aircraft_id'] = $aircraft->id;
                }
            }

            if (!empty($flight_data['aircraft']['model'])) {
                $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                    ->where(function ($q) use ($flight_data) {
                        $q->where('name', $flight_data['aircraft']['model'])
                            ->orWhere('iata_name', $flight_data['aircraft']['model']);
                    })->first();

                if ($aircraft_type) {
                    $update_data['aircraft_type_id'] = $aircraft_type->id;
                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                } else {
                    /*$mat = \App\Models\Admin\MasterAircraftType::where('name', $flight_data['aircraft']['model'])->first();
                        if (!empty($mat)) {
                            $aircraft_type = AircraftType::create([
                                'airline_id' => $flight_q->airline_id,
                                'aircraft_type_master_id' => $mat->id,
                                'name' => $mat->name,
                                'icao' => $mat->icao,
                                'iata_name' => $mat->iata,
                            ]);
                            if (!empty($aircraft_type)) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                            }
                        }*/
                    $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                        $q->where('icao', $flight_data['aircraft']['model'])
                            ->orWhere('iata', $flight_data['aircraft']['model']);
                    })->first();
                    if (!empty($mat)) {
                        $aircraft_type = AircraftType::create([
                            'airline_id' => $flight_q->airline_id,
                            'aircraft_type_master_id' => $mat->id,
                            'name' => $mat->name,
                            'icao' => $mat->icao,
                            'iata_name' => $mat->iata,
                            'creation_source' => 'processAeroDataBox',
                        ]);
                        if (!empty($aircraft_type)) {
                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                        }
                    } else {
                        $icao = null;
                        $iata = null;
                        if (strlen($flight_data['aircraft']['model']) == 3) {
                            $iata = $flight_data['aircraft']['model'];
                        } else {
                            $icao = $flight_data['aircraft']['model'];
                        }
                        $mat = \App\Models\Admin\MasterAircraftType::create([
                            'icao' => $icao,
                            'iata' => $iata,
                        ]);

                        if (!empty($mat)) {
                            $aircraft_type = AircraftType::create([
                                'airline_id' => $flight_q->airline_id,
                                'aircraft_type_master_id' => $mat->id,
                                'icao' => $mat->icao,
                                'iata' => $mat->iata,
                                'creation_source' => 'processAeroDataBox',
                            ]);
                            if (!empty($aircraft_type)) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;

                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight->aircraft_type_id;
                            }
                        }
                    }
                }
            }

            // Handle call sign
            if (empty($flight_q->call_sign) && !empty($flight_data['callSign'])) {
                $update_data['call_sign'] = $flight_data['callSign'];
                $history_data['call_sign'] = $flight_data['callSign'];
                $history_data['old_call_sign'] = $flight_q->call_sign;
            }

            // Handle terminal information
            if (empty($flight_q->gate) && !empty($flight_data['arrival']['terminal'])) {
                $update_data['gate'] = $flight_data['arrival']['terminal'];
                $history_data['gate'] = $flight_data['arrival']['terminal'];
                $history_data['old_gate'] = $flight_q->gate;
            }

            if (empty($flight_q->gate_dep) && !empty($flight_data['departure']['terminal'])) {
                $update_data['gate_dep'] = $flight_data['departure']['terminal'];
                $history_data['gate_dep'] = $flight_data['departure']['terminal'];
                $history_data['old_gate_dep'] = $flight_q->gate_dep;
            }

            // \Log::info('Flight Update function processAeroDataBox ' . $fr_status . ' ' . $flight_q->flight_info . ' ' . $flight_q->id . ' datetime ' . $flight_q->flight_datetime . ' record: ' . json_encode($flight_data));
            $update_data[$flag] = $fr_status;
            $flight_q->update($update_data);

            if ($history_data) {
                $history_data['flight_id'] = $flight_q->id;
                $history_data['created_at'] = now();
                $history_data['updated_at'] = now();
                $history_data['function_name'] = 'processAeroDataBox';
                CrawlerHistory::create($history_data);
            }
        } else {
            \Log::error('Failed Update function processAeroDataBox: ' . $fr_status . ' ' . $flight_q->flight_info);
            $flight_q->update([$flag => $fr_status]);
        }
        // } catch (Exception $e) {
        //     \Log::error('Error occurred in function processAeroDataBox: ' . $fr_status . ' ' . $flight_q->flight_info . $e->getMessage());
        //     $flight_q->update([$flag => $fr_status]);
        // }
    }
}


if (!function_exists('updateFlightTimeup')) {
    function updateFlightTimeup($flight_id)
    {
        if (checkFALimits()) {
            $flight_q = Flight::with('airline:id,name,iata,icao')->where('id', $flight_id)->first();
            $update_data = [];
            $history_data = [];

            try {
                $airline = $flight_q->airline;
                $flight_no = $flight_q->flight_info;
                $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                $flightaware = new FlightAware();
                $params = [
                    'ident_type' => 'registration',
                    'start' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T00:00:00Z',
                    'end' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T23:59:59Z',
                    'max_pages' => 1,
                ];
                $response = $flightaware->getFlightById($flight_icao, $params);
                if ($response['flights']) {
                    $flight_data = $response['flights'][0];
                    // dd($flight_data);
                    $atd_val = $flight_q->atd;
                    $ata_val = $flight_q->ata;


                    if (!empty($flight_data) && !empty($flight_data['actual_out']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                        $atd = Carbon::parse($flight_data['actual_out'])->toDateTimeString();

                        $atd_val = $atd;

                        $update_data['atd'] = $atd;
                        $update_data['update_atd'] = 1;
                        $history_data['atd'] = $atd;
                        $history_data['old_atd'] = $flight_q->atd;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_in']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                        $ata = Carbon::parse($flight_data['actual_in'])->toDateTimeString();
                        $ata_val = $ata;

                        $update_data['ata'] = $ata;
                        $update_data['update_ata'] = 1;

                        $history_data['ata'] = $ata;
                        $history_data['old_ata'] = $flight_q->ata;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                        $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                        $update_data['abn'] = $abn;
                        $update_data['scheduled_departure_time'] = $abn;

                        $history_data['abn'] = $abn;
                        $history_data['old_abn'] = $flight_q->abn;
                        $history_data['scheduled_departure_time'] = $abn;
                        $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                        $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                        $update_data['tdn'] = $tdn;
                        $update_data['scheduled_arrival_time'] = $tdn;

                        $history_data['tdn'] = $tdn;
                        $history_data['old_tdn'] = $flight_q->tdn;
                        $history_data['scheduled_arrival_time'] = $tdn;
                        $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                    }

                    if (empty($flight_q->aircraft_id) && !empty($flight_data['registration'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;
                            $history_data['aircraft_id'] = $aircraft->id;
                        }
                    }

                    // Log::info('Flight Update function updateFlightTimeup ' . $flight_q->flight_info . ' ' . $flight_q->id . ' ATD: ' . $atd_val . ' ATA: ' . $ata_val . ' record: ' . json_encode($flight_data));
                    $update_data['is_processed'] = 5;
                    $flight_q->update($update_data);

                    // $flight_q->update(['is_processed' => 4]);
                    if ($history_data) {
                        $history_data['flight_id'] = $flight_q->id;
                        $history_data['created_at'] = now();
                        $history_data['updated_at'] = now();
                        $history_data['function_name'] = 'updateFlightTimeup';
                        CrawlerHistory::create($history_data);
                    }
                } else {
                    Log::error('Failed Update function updateFlightTimeup: ' . $flight_q->flight_info);
                    $flight_q->update(['is_processed' => 4]);
                }
            } catch (Exception $e) {
                Log::error('Error occurred in function updateFlightTimeup: ' . $flight_q->flight_info . $e->getMessage());
                $flight_q->update(['is_processed' => 4]);
            }
        }
    }
}

if (!function_exists("checkFALimits")) {
    function checkFALimits()
    {
        $result = false;
        $today = Carbon::now()->format("Y-m-d");
        $fa_daily_count = App\Models\Admin\FaDailyCount::whereDate('count_date', $today)->where('api_key', config('settings.fa_api_calls.FA_KEY'))->first();
        if (!empty($fa_daily_count)) {
            if ($fa_daily_count->total_count < config('settings.fa_api_calls.limits')) {
                $c = ($fa_daily_count->total_count + 1);
                $r = $fa_daily_count->update(['total_count' => $c]);
                if ($r) {
                    $result = true;
                }
            }
        } else {
            $r = App\Models\Admin\FaDailyCount::create([
                'api_key' => config('settings.fa_api_calls.FA_KEY'),
                'count_date' => $today,
                'total_count' => 1,
            ]);
            if ($r) {
                $result = true;
            }
        }
        return $result;
    }
}

if (!function_exists('updateFlightByFlightAwareJob')) {
    function updateFlightByFlightAwareJob($flight_id)
    {
        if (checkFALimits()) {
            $flight_q = Flight::with('airline:id,name,iata,icao')->where('id', $flight_id)->first();
            $update_data = [];
            $history_data = [];

            try {
                $airline = $flight_q->airline;
                $flight_no = $flight_q->flight_info;
                $flight_icao = $airline->icao . explode(' ', $flight_no)[1] ?? "";
                $flightaware = new FlightAware();
                $params = [
                    'ident_type' => 'registration',
                    'start' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T00:00:00Z',
                    'end' => Carbon::parse($flight_q->flight_datetime)->toDateString() . 'T23:59:59Z',
                    'max_pages' => 1,
                ];
                $response = $flightaware->getFlightById($flight_icao, $params);
                if ($response['flights']) {
                    $flight_data = [];
                    if (count($response['flights']) > 0) {
                        $depAriportIata = ($flight_q->departureAirport) ? $flight_q->departureAirport->iata_code : "";
                        $arrAriportIata = ($flight_q->arrivalAirport) ? $flight_q->arrivalAirport->iata_code : "";
                        foreach ($response['flights'] as $key => $f) {
                            if ($f['origin']['code_iata'] == $depAriportIata && $f['destination']['code_iata'] == $arrAriportIata) {
                                $flight_data = $f;
                            }
                        }
                    } else {
                        $flight_data = $response['flights'][0];
                    }
                    if (count($flight_data) < 1) {
                        $flight_q->update([$flag => $fr_status]);
                        return true;
                    }

                    \App\Models\Admin\FlightDataApiResponse::create([
                        'flight_id' => $flight_q->id,
                        'flight_info' => $flight_q->flight_info,
                        'api_response' => json_encode($flight_data),
                        'call_function' => 'updateFlightByFlightAwareJob',
                        'type' => 'AF',
                    ]);

                    $atd_val = $flight_q->atd;
                    $ata_val = $flight_q->ata;
                    if (!empty($flight_data) && $flight_data['cancelled'] === true) {
                        $update_data['status'] = 'Cancelled';
                        $update_data['cancellation_reason'] = 'By Crawler';

                        $history_data['status'] = 'Cancelled';
                        $history_data['cancellation_reason'] = 'By Crawler';
                        $history_data['old_status'] = $flight_q->status;
                        $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
                    }

                    if (!empty($flight_data) && !empty($flight_data['scheduled_out']) and ($flight_q->std === "" || $flight_q->std === null)) {
                        $update_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();

                        if ($flight_q->created_by_email === 0) {
                            $update_data['created_by_email'] = 13;
                        } else if ($flight_q->created_by_email === 1) {
                            $update_data['created_by_email'] = 13;
                        }

                        $history_data['std'] = Carbon::parse($flight_data['scheduled_out'])->toDateTimeString();
                        $history_data['old_std'] = $flight_q->std;
                    }

                    if (!empty($flight_data) && !empty($flight_data['scheduled_in']) and ($flight_q->sta === "" || $flight_q->sta === null)) {
                        $update_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                        $history_data['sta'] = Carbon::parse($flight_data['scheduled_in'])->toDateTimeString();
                        $history_data['old_sta'] = $flight_q->sta;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_out']) and ($flight_q->atd === "" || $flight_q->atd === null)) {
                        $atd = Carbon::parse($flight_data['actual_out'])->toDateTimeString();

                        $atd_val = $atd;

                        $update_data['atd'] = $atd;
                        $update_data['update_atd'] = 1;
                        $history_data['atd'] = $atd;
                        $history_data['old_atd'] = $flight_q->atd;
                    }

                    //New
                    if (!empty($flight_data) && !empty($flight_data['estimated_out'])) {
                        $etd = Carbon::parse($flight_data['estimated_out'])->toDateTimeString();
                        $update_data['etd'] = $etd;

                        $history_data['etd'] = $etd;
                        $history_data['old_etd'] = $flight_q->etd;
                        dispatch(new SendFlightUpdateNotification($flight_id, 'Flight etd recived'))
                            ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                    }

                    if (!empty($flight_data) && !empty($flight_data['estimated_in'])) {
                        $eta = Carbon::parse($flight_data['estimated_in'])->toDateTimeString();

                        $update_data['eta'] = $eta;
                        $history_data['eta'] = $eta;
                        $history_data['old_eta'] = $flight_q->eta;
                        dispatch(new SendFlightUpdateNotification($flight_id, 'Flight eta recived'))
                            ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                    }

                    if (!empty($flight_data) && !empty($flight_data['route'])) {
                        $update_data['route'] = $flight_data['route'];
                    }
                    //New

                    if (!empty($flight_data) && !empty($flight_data['actual_in']) and ($flight_q->ata === "" || $flight_q->ata === null)) {
                        $ata = Carbon::parse($flight_data['actual_in'])->toDateTimeString();
                        $ata_val = $ata;

                        $update_data['ata'] = $ata;
                        $update_data['update_ata'] = 1;

                        $history_data['ata'] = $ata;
                        $history_data['old_ata'] = $flight_q->ata;
                    }

                    if (!empty($flight_data) && !empty($flight_data['actual_off']) && !empty($flight_data['actual_on'])) {
                        $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                        $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                        if ($abn != $tdn) {
                            if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                                $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                                $update_data['abn'] = $abn;
                                $update_data['scheduled_departure_time'] = $abn;

                                $history_data['abn'] = $abn;
                                $history_data['old_abn'] = $flight_q->abn;
                                $history_data['scheduled_departure_time'] = $abn;
                                $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                                dispatch(new SendFlightUpdateNotification($flight_id, 'Flight abn recived'))
                                    ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                            }

                            if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                                $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                                $update_data['tdn'] = $tdn;
                                $update_data['scheduled_arrival_time'] = $tdn;

                                $history_data['tdn'] = $tdn;
                                $history_data['old_tdn'] = $flight_q->tdn;
                                $history_data['scheduled_arrival_time'] = $tdn;
                                $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                                dispatch(new SendFlightUpdateNotification($flight_id, 'Flight tdn recived'))
                                    ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                            }
                        }
                    } else {
                        if (!empty($flight_data) && !empty($flight_data['actual_off']) and ($flight_q->abn === "" || $flight_q->abn === null)) {
                            $abn = Carbon::parse($flight_data['actual_off'])->toDateTimeString();
                            $update_data['abn'] = $abn;
                            $update_data['scheduled_departure_time'] = $abn;

                            $history_data['abn'] = $abn;
                            $history_data['old_abn'] = $flight_q->abn;
                            $history_data['scheduled_departure_time'] = $abn;
                            $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
                            dispatch(new SendFlightUpdateNotification($flight_id, 'Flight abn recived'))
                                ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                        }

                        if (!empty($flight_data) && !empty($flight_data['actual_on']) and ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                            $tdn = Carbon::parse($flight_data['actual_on'])->toDateTimeString();
                            $update_data['tdn'] = $tdn;
                            $update_data['scheduled_arrival_time'] = $tdn;

                            $history_data['tdn'] = $tdn;
                            $history_data['old_tdn'] = $flight_q->tdn;
                            $history_data['scheduled_arrival_time'] = $tdn;
                            $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
                            dispatch(new SendFlightUpdateNotification($flight_id, 'Flight tdn recived'))
                                ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                        }
                    }


                    if ((config("app.CLIENT_ID") == 3) && !empty($flight_data['registration'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;
                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight_q->aircraft_id;
                        }
                    } elseif (empty($flight_q->aircraft_id) && !empty($flight_data['registration'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $flight_data['registration']), $flight_q->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;
                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight_q->aircraft_id;
                        }
                    }

                    if (empty($flight_q->aircraft_type_id) && !empty($flight_data['aircraft_type'])) {
                        $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                            ->where(function ($q) use ($flight_data) {
                                $q->where('icao', $flight_data['aircraft_type'])->orWhere('iata_name', $flight_data['aircraft_type']);
                            })->first();
                        if ($aircraft_type) {
                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                        } else {
                            $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($flight_data) {
                                $q->where('icao', $flight_data['aircraft_type'])
                                    ->orWhere('iata', $flight_data['aircraft_type']);
                            })->first();
                            if (!empty($mat)) {
                                $aircraft_type = AircraftType::create([
                                    'airline_id' => $flight_q->airline_id,
                                    'aircraft_type_master_id' => $mat->id,
                                    'name' => $mat->name,
                                    'icao' => $mat->icao,
                                    'iata_name' => $mat->iata,
                                    'creation_source' => 'updateFlightByFlightAwareJob',
                                ]);
                                if (!empty($aircraft_type)) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                    $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                }
                            } else {
                                $icao = null;
                                $iata = null;
                                if (strlen($flight_data['aircraft_type']) == 3) {
                                    $iata = $flight_data['aircraft_type'];
                                } else {
                                    $icao = $flight_data['aircraft_type'];
                                }
                                $mat = \App\Models\Admin\MasterAircraftType::create([
                                    'icao' => $icao,
                                    'iata' => $iata,
                                ]);
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'icao' => $mat->icao,
                                        'iata' => $mat->iata,
                                        'creation_source' => 'updateFlightByFlightAwareJob',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    }
                                }
                            }
                        }
                    }

                    if (empty($flight_q->call_sign) && !empty($flight_data['atc_ident'])) {
                        $update_data['call_sign'] = $flight_data['atc_ident'];

                        $history_data['call_sign'] = $flight_data['atc_ident'];
                        $history_data['old_call_sign'] = $flight_q->call_sign;
                    } elseif (empty($flight_q->call_sign) && !empty($flight_data['ident_icao'])) {
                        $update_data['call_sign'] = $flight_data['ident_icao'];

                        $history_data['call_sign'] = $flight_data['ident_icao'];
                        $history_data['old_call_sign'] = $flight_q->call_sign;
                    }

                    if (empty($flight_q->gate_dep) && !empty($flight_data['gate_destination'])) {
                        $update_data['gate_dep'] = $flight_data['gate_destination'];

                        $history_data['gate_dep'] = $flight_data['gate_destination'];
                        $history_data['old_gate_dep'] = $flight_q->gate;
                        /*$update_data['gate'] = $flight_data['gate_destination'];

                        $history_data['gate'] = $flight_data['gate_destination'];
                        $history_data['old_gate'] = $flight_q->gate;*/
                    }

                    if (empty($flight_q->gate) && !empty($flight_data['gate_origin'])) {
                        $update_data['gate'] = $flight_data['gate_origin'];

                        $history_data['gate'] = $flight_data['gate_origin'];
                        $history_data['old_gate'] = $flight_q->gate_dep;
                        /*$update_data['gate_dep'] = $flight_data['gate_origin'];

                        $history_data['gate_dep'] = $flight_data['gate_origin'];
                        $history_data['old_gate_dep'] = $flight_q->gate_dep;*/
                    }

                    // Log::info('Flight Update updateFlightByFlightAwareJob ID:' . $flight_q->id . ' FN:' . $flight_q->flight_info . ' record: ' . json_encode($update_data));
                    // $update_data['is_processed']    =   10;
                    $flight_q->update($update_data);
                    if ($history_data) {
                        $history_data['flight_id'] = $flight_q->id;
                        $history_data['created_at'] = now();
                        $history_data['updated_at'] = now();
                        $history_data['function_name'] = 'updateFlightByFlightAwareJob';
                        CrawlerHistory::create($history_data);
                    }
                } else {
                    Log::error('Failed Update updateFlightByFlightAwareJob: ' . $flight_q->flight_info);
                }
            } catch (Exception $e) {
                Log::error('Error occurred in updateFlightByFlightAwareJob: ' . $e->getMessage());
            }
        }
    }
}


//         // $senderName = optional(User::find($senderId))->name ?? 'Someone';

//         // Get all employees assigned to this flight directly from RosterServiceClient
//         $employeeIds = RosterServiceClient::where('flight_id', $flightId)
//             ->pluck('employee_id');

//         $users = Employee::whereIn('id', $employeeIds)
//             ->select('id', 'user_id')
//             ->with(['user:id,name,fcm_token'])
//             ->get();

//         $flight = Flight::select('id', 'flight_info')->find($flightId);
//         $firebaseService = app(FirebaseService::class);

//         foreach ($users as $employee) {
//             $user = $employee->user;
//                 // \Log::info($user);

//             if ($user && $user->id && $user->fcm_token) {
//                 $message = $flight
//                     ? "$updateMessage (Flight: {$flight->flight_info})"
//                     : "$updateMessage (Flight ID: $flightId)";
//                 $firebaseService->sendNotification('Flight Update', $message, $user->fcm_token);

//                 Notification::create([
//                     'user_id' => $user->id,
//                     'title' => 'Flight Update',
//                     'notification' => $message,
//                     'url' => url('/flights/timeline/' . $flightId),
//                     'document' => null,
//                 ]);
//             }
//         }
//     }
// }
if (!function_exists('notifyFlightUpdates')) {
    function notifyFlightUpdates($flightId, $updateMessage)
    {
        // $senderName = optional(User::find($senderId))->name ?? 'Someone';

        // Get all employees assigned to this flight directly from RosterServiceClient
        $employeeIds = RosterServiceClient::where('flight_id', $flightId)
            ->pluck('employee_id');
        $users = collect();
        if ($employeeIds->isNotEmpty()) {
            // Get users via employees from roster
            $users = Employee::whereIn('id', $employeeIds)
                ->with('user:id,name,fcm_token')
                ->get()
                ->pluck('user')
                ->filter();
        } else {
            // Get users via favorite flights
            $users = FavoriteFlight::where('flight_id', $flightId)
                ->with('user:id,name,fcm_token')
                ->get()
                ->pluck('user')
                ->filter();
        }
        $flight = Flight::select('id', 'flight_info')->find($flightId);
        $firebaseService = app(FirebaseService::class);

        foreach ($users as $user) {
            // $user = $employee->user;
            // \Log::info($user);

            if ($user && $user->id && $user->fcm_token) {
                $message = $flight
                    ? "$updateMessage (Flight: {$flight->flight_info})"
                    : "$updateMessage (Flight ID: $flightId)";
                $firebaseService->sendNotification('Flight Update', $message, $user->fcm_token);

                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Flight Update',
                    'notification' => $message,
                    'url' => url('/flights/timeline/' . $flightId),
                    'document' => null,
                ]);
            }
        }
    }
}

if (!function_exists('getTimezoneOffsetAt')) {
    function getTimezoneOffsetAt($timezone, $dateTime)
    {
        $date = new DateTime($dateTime, new DateTimeZone($timezone));
        $offset = $date->format('P');
        // if (!empty($offset)) {
        //     $offset = convertTimeZoneOffsetToFloat($offset);
        // }
        return $offset;
    }
}

if (!function_exists('updateFlight')) {
    function updateFlight($flight_id, $call_function)
    {
        $flight = Flight::with('departureAirport', 'arrivalAirport')->where('id', $flight_id)->first();
        $isValid = airlineHandlingAirport($flight->airline_id, $flight->departure_airport_id, $flight->arrival_airport_id);
        if (!$isValid && !empty($flight->departure_airport_id) && !empty($flight->arrival_airport_id)) {
            // \Log::info("updateFlight: Not handling flight: " . $flight->flight_info);
            if ($call_function == "UpdateMissingData") {
                $flight->update(['scrapper_failed' => 4]);
            } elseif ($call_function == "UpdateFlightSTD15MinData") {
                $flight->update(['sdt_15_min' => 4]);
            } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                $flight->update(['sdt_one_hour' => 4]);
            } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                $flight->update(['sdt_three_hours' => 4]);
            }

            FlightSequences::where('flight_id', $flight->id)->delete();
            $message = "CRF\n" . str_replace(' ', '', $flight->flight_info);
            $controller = new FlightWatchController();
            $request = new Request([
                'user_email' => "Auto Generated By System.",
                'message' => $message
            ]);
            $controller->manual_entry($request);
            return false;
        }

        $date = $flight->flight_datetime;
        $date = Carbon::parse($date)->format('Y-m-d');
        $fi = $flight->flight_info;
        if (str_starts_with($fi, 'EC ')) {
            $fi = 'U2' . substr($fi, 2); // Remove 'EC' and prepend 'U2'
        }
        $flight_info = strtolower(str_replace([' ', '-'], '', $fi));
        dispatch(new SendFlightUpdateNotification($flight_id, 'Flight std recived'))
            ->onQueue('flight-notificaton-updates');
        try {
            $client = new Client();
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];
            $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
            $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight_info, $headers);
            $htmlContent = $client_response->getBody()->getContents();
            $crawler = new Crawler($htmlContent);

            // $flight_id_hex = !empty($crawler->filter('[data-flight]')->attr('data-flight')) ? $crawler->filter('[data-flight]')->attr('data-flight') : "";
            $flight_id_hex = '';
            $dataFlightNode = $crawler->filter('[data-flight]');
            if ($dataFlightNode->count() > 0) {
                $flight_id_hex = $dataFlightNode->attr('data-flight');
            }

            $table = $crawler->filter('#tbl-datatable');
            $data = [];
            if ($table->count() > 0) {
                $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                    if ($tr->filter('td')->count() > 0) {
                        $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                            return trim($td->text());
                        });
                        if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                            $data[] = [
                                'date' => $rowData[2] ?? '-',
                                'from' => $rowData[3] ?? '-',
                                'to' => $rowData[4] ?? '-',
                                'aircraft' => $rowData[5] ?? '', //aircraft_type
                                'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                            ];
                        }
                    }
                });
            }
            $data = collect($data);
            if ($data->isNotEmpty()) {
                $pattern = '/\((.*?)\)/';
                $data = $data->map(function ($item) use ($pattern) {
                    $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];

                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                    if (is_numeric($item['aircraft_reg'])) {
                        $item['aircraft_reg'] = "";
                    }

                    $new_tdn = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Unknown') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Canceled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'cancelled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'Diverted to') !== false) {
                        $new_tdn = $item['tdn'];
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    return $item;
                });
                if (!empty($flight->departureAirport)) {
                    $data = $data->where("from", $flight->departureAirport->iata_code);
                }
                if (!empty($flight->arrivalAirport)) {
                    $data = $data->where("to", $flight->arrivalAirport->iata_code);
                }
                $result = $data->where('date', $date)->first();
                if (isset($result) && count($result) > 0) {
                    if (!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
                        $result['aircraft_reg'] = "";
                    }

                    if ($result['abn'] == "—") {
                        $result['abn'] = "";
                    }


                    $update_data = [];
                    $history_data = [];
                    $departure_airport_id = 0;
                    $arrival_airport_id = 0;
                    $da_timezone = "";
                    $aa_timezone = "";

                    $departure_airport = Airport::where('iata_code', $result['from'])
                        ->orWhere('icao_code', $result['from'])
                        ->first();
                    if (!empty($departure_airport)) {
                        $departure_airport_id = $departure_airport->id;
                        $da_timezone = $departure_airport->tz_database_time_zone;
                        
                        if (empty($flight->std_offset)) {
                            if (!empty($da_timezone)) {
                                $std_offset = getTimezoneOffsetAt($da_timezone, $flight->scheduled_departure_time);
                                
                                //Timezone update in airport
                                    $decimal_offset = str_replace(':', '.', $std_offset);
                                    $decimal_offset = str_replace('+', '', $decimal_offset);
                                    $departure_airport->timezone = $decimal_offset;
                                    $departure_airport->save();
                                //Timezone update in airport

                                $update_data['std_offset'] = $std_offset;
                            }
                        }
                    }

                    $arrival_airport = Airport::where('iata_code', $result['to'])
                        ->orWhere('icao_code', $result['to'])
                        ->first();
                    if (!empty($arrival_airport)) {
                        $arrival_airport_id = $arrival_airport->id;
                        $aa_timezone = $arrival_airport->tz_database_time_zone;

                        if (empty($flight->sta_offset)) {
                            if (!empty($aa_timezone)) {
                                $sta_offset = getTimezoneOffsetAt($aa_timezone, $flight->scheduled_arrival_time);
                                $update_data['sta_offset'] = $sta_offset;

                                //Timezone update in airport
                                    $decimal_sta_offset = str_replace(':', '.', $sta_offset);
                                    $decimal_sta_offset = str_replace('+', '', $decimal_sta_offset);
                                    $arrival_airport->timezone = $decimal_sta_offset;
                                    $arrival_airport->save();
                                //Timezone update in airport
                            }
                        }
                    }

                    if (!empty($flight->departure_airport_id) && $flight->departure_airport_id === $arrival_airport_id) {
                        if ($call_function == "UpdateMissingData") {
                            $flight->update(['scrapper_failed' => 3]);
                        } elseif ($call_function == "UpdateFlightSTD15MinData") {
                            $flight_q->update(['sdt_15_min' => 3]);
                        } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                            $flight_q->update(['sdt_one_hour' => 3]);
                        } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                            $flight_q->update(['sdt_three_hours' => 3]);
                        }
                        return;
                    }

                    if (!empty($flight->arrival_airport_id) && $flight->arrival_airport_id === $departure_airport_id) {
                        if ($call_function == "UpdateMissingData") {
                            $flight_q->update(['scrapper_failed' => 3]);
                        } elseif ($call_function == "UpdateFlightSTD15MinData") {
                            $flight_q->update(['sdt_15_min' => 3]);
                        } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                            $flight_q->update(['sdt_one_hour' => 3]);
                        } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                            $flight_q->update(['sdt_three_hours' => 3]);
                        }
                        return;
                    }

                    if (!empty($departure_airport_id) && empty($flight->departure_airport_id)) {
                        $update_data['departure_airport_id'] = $departure_airport_id;
                        $history_data['departure_airport_id'] = $departure_airport_id;
                        $history_data['old_departure_airport_id'] = $flight->departure_airport_id;
                    }

                    if (!empty($arrival_airport_id) && empty($flight->arrival_airport_id)) {
                        $update_data['arrival_airport_id'] = $arrival_airport_id;
                        $history_data['arrival_airport_id'] = $arrival_airport_id;
                        $history_data['old_arrival_airport_id'] = $flight->arrival_airport_id;
                    }

                    //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
                    __get_flight_number($flight);
                    //}

                    $std = $result['std'];
                    $abn = $result['abn'];
                    $sta = $result['sta'];
                    $tdn = $result['tdn'];
                    if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
                        $d_arrival_airport_code = str_replace("Diverted to", "", $tdn);
                        $d_arrival_airport_code = trim($d_arrival_airport_code);
                        if (!empty($d_arrival_airport_code)) {
                            $arrival_airport = Airport::where('iata_code', $d_arrival_airport_code)
                                ->orWhere('icao_code', $d_arrival_airport_code)
                                ->first();
                            if (!empty($arrival_airport)) {
                                $div_departure_airport_id = $flight->arrival_airport_id;
                                $div_arrival_airport_id = $arrival_airport->id;

                                $flight_identifier = preg_replace('/\s+/', '', $flight_info).'/'.intval($my_date);
                                $is_existDiv = Flight::where('flight_identifier',$flight->flight_identifier)
                                    ->whereDate('scheduled_departure_time', Carbon::parse($flight->scheduled_departure_time)->toDateString())
                                    ->where(function ($query) use ($div_departure_airport_id) {
                                        if ($div_departure_airport_id) {
                                            $query->where('departure_airport_id', $div_departure_airport_id)
                                                ->orWhere('departure_airport_id', 0)
                                                ->orWhereNull('departure_airport_id');
                                        }
                                    })
                                    ->where(function ($query) use ($div_arrival_airport_id) {
                                        if ($div_arrival_airport_id) {
                                            $query->where('arrival_airport_id', $div_arrival_airport_id)
                                                ->orWhere('arrival_airport_id', 0)
                                                ->orWhereNull('arrival_airport_id');
                                        }
                                    })
                                    ->first();
                                if (!$is_existDiv) {
                                    $duplicate = $flight->replicate();

                                    // Change fields as required
                                    $duplicate->created_at = Carbon::now();
                                    $duplicate->created_by_email = 26;
                                    $duplicate->departure_airport_id = $flight->arrival_airport_id;
                                    $duplicate->arrival_airport_id = $arrival_airport->id;
                                    $duplicate->original_arrival_id = null;
                                    $duplicate->creation_source = "DIV";

                                    // Save the duplicate record (this creates a new ID)
                                    $duplicate->save();
                                    $master_id = __get_flight_number($duplicate);
                                    $duplicate->master_id = $master_id;
                                    $duplicate->save();
                                    // dd($arrival_airport);
                                    // $update_data['arrival_airport_id'] = $arrival_airport->id;
                                    // $history_data['arrival_airport_id'] = $arrival_airport->id;
                                    // $history_data['old_arrival_airport_id'] = $flight->arrival_airport_id;


                                    // $update_data['status'] = 'Diverted';
                                    // $history_data['status'] = 'Diverted';
                                    // $history_data['old_status'] = $flight->status;

                                    // dispatch(new \App\Jobs\FlightDivertedJob($flight->id))->onQueue('flight-diverted-job');
                                }
                            }
                        }
                        $tdn = '';
                    }
                    
                    if (!empty($tdn) && $tdn === "cancelled") {
                        $tdn = "";
                        $update_data['status'] = 'Cancelled';
                        $update_data['cancellation_reason'] = 'By Crawler';

                        $history_data['status'] = 'Cancelled';
                        $history_data['cancellation_reason'] = 'By Crawler';
                        $history_data['old_status'] = $flight->status;
                        $history_data['old_cancellation_reason'] = $flight->cancellation_reason;
                    }


                    if (empty($flight->handling_flight_datetime)) {
                        $handling_flight_datetime = fetchHandlingFlightDateTime($flight);
                        if (!empty($handling_flight_datetime)) {
                            $update_data['handling_flight_datetime'] = $handling_flight_datetime;
                        }
                    }

                    if ($call_function == "UpdateMissingData") {

                        if (!empty($std) && $std != "—" && ($flight->std === "" || $flight->std === null)) {
                            $update_data['std'] = $result['date'] . " " . $std;
                            if ($flight->created_by_email === 0) {
                                $update_data['created_by_email'] = 13;
                            } else if ($flight->created_by_email === 1) {
                                $update_data['created_by_email'] = 13;
                            }

                            $history_data['std'] = $result['date'] . " " . $std;
                            $history_data['old_std'] = $flight->std;
                        }
                    } else {
                        if (!empty($std) && $flight->$std !== $std) {
                            $update_data['std'] = $result['date'] . " " . $std;

                            $history_data['std'] = $result['date'] . " " . $std;
                            $history_data['old_std'] = $flight->std;
                            dispatch(new SendFlightUpdateNotification($flight_id, 'Flight std recived'))
                                ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                        }
                    }


                    if (!empty($abn) && $abn != "—" && ($flight->abn === "" || $flight->abn === null)) {
                        $abn = $result['date'] . " " . $abn;
                        $update_data['abn'] = $abn;
                        $update_data['scheduled_departure_time'] = $abn;

                        $history_data['abn'] = $abn;
                        $history_data['old_abn'] = $flight->abn;
                        $history_data['scheduled_departure_time'] = $abn;
                        $history_data['old_scheduled_departure_time'] = $flight->scheduled_departure_time;
                        dispatch(new SendFlightUpdateNotification($flight_id, 'Flight abn recived'))
                            ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                    }

                    if ($call_function == "UpdateMissingData") {

                        if (!empty($sta) && $sta != "—" && ($flight->sta === "" || $flight->sta === null)) {
                            if (!empty($std) && $std != "—") {
                                $stdParse = Carbon::parse($result['date'] . " " . $std);
                                $staParse = Carbon::parse($result['date'] . " " . $sta);

                                if ($staParse->lt($stdParse)) {  // agar STA, STD se chhoti hai
                                    $staParse->addDay();    // STA me 1 din add kar do
                                }
                                $update_data['sta'] = $staParse->format('Y-m-d H:i:s');

                                $history_data['sta'] = $staParse->format('Y-m-d H:i:s');
                                $history_data['old_sta'] = $flight->sta;
                            } else {
                                $update_data['sta'] = $result['date'] . " " . $sta;

                                $history_data['sta'] = $result['date'] . " " . $sta;
                                $history_data['old_sta'] = $flight->sta;
                            }
                        }
                    } else {                        
                        if (!empty($sta) && $sta != "—") {
                            if (!empty($std) && $std != "—") {

                                $stdParse = Carbon::parse($result['date'] . " " . $std);
                                $staParse = Carbon::parse($result['date'] . " " . $sta);

                                if ($staParse->lt($stdParse)) {  // agar STA, STD se chhoti hai
                                    $staParse->addDay();    // STA me 1 din add kar do
                                }
                                $update_data['sta'] = $staParse->format('Y-m-d H:i:s');

                                $history_data['sta'] = $staParse->format('Y-m-d H:i:s');
                                $history_data['old_sta'] = $flight->sta;
                            } else {
                                $update_data['sta'] = $result['date'] . " " . $sta;

                                $history_data['sta'] = $result['date'] . " " . $sta;
                                $history_data['old_sta'] = $flight->sta;
                            }
                        }
                    }

                    if (!empty($tdn) && $tdn != "—" && ($flight->tdn === "" || $flight->tdn === null)) {
                        $tdn = $result['date'] . " " . $tdn;
                        $update_data['tdn'] = $tdn;
                        $update_data['scheduled_arrival_time'] = $tdn;

                        $history_data['tdn'] = $tdn;
                        $history_data['old_tdn'] = $flight->tdn;
                        $history_data['scheduled_arrival_time'] = $tdn;
                        $history_data['old_scheduled_arrival_time'] = $flight->scheduled_arrival_time;
                        dispatch(new SendFlightUpdateNotification($flight_id, 'Flight tdn recived'))
                            ->delay(now()->addMinutes(1))->onQueue('flight-notificaton-updates');
                    }

                    $aircraft = "";

                    if ((config("app.CLIENT_ID") == 3) && !empty($result['aircraft_reg'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;

                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight->aircraft_id;
                            $history_data['is_processed'] = 0;
                        }
                    } elseif (empty($flight->aircraft_id) && !empty($result['aircraft_reg'])) {
                        $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight->airline_id);
                        if ($aircraft && !empty($aircraft->id)) {
                            $update_data['aircraft_id'] = $aircraft->id;

                            $history_data['aircraft_id'] = $aircraft->id;
                            $history_data['old_aircraft_id'] = $flight->aircraft_id;
                            $history_data['is_processed'] = 0;
                        }
                    }

                    if (!empty($result['aircraft'])) {
                        $aircraft_type = AircraftType::where('airline_id', $flight->airline_id)
                            ->where(function ($q) use ($result) {
                                $q->where('icao', $result['aircraft'])
                                    ->orWhere('iata_name', $result['aircraft']);
                            })
                            ->first();
                        if ($aircraft_type) {
                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                            $history_data['old_aircraft_type_id'] = $flight->aircraft_type_id;
                        } else {
                            $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
                                $q->where('icao', $result['aircraft'])
                                    ->orWhere('iata', $result['aircraft']);
                            })->first();
                            if (!empty($mat)) {
                                $aircraft_type = AircraftType::create([
                                    'airline_id' => $flight->airline_id,
                                    'aircraft_type_master_id' => $mat->id,
                                    'name' => $mat->name,
                                    'icao' => $mat->icao,
                                    'iata_name' => $mat->iata,
                                    'creation_source' => 'updateFlight',
                                ]);
                                if (!empty($aircraft_type)) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;

                                    $history_data['aircraft_type_id'] = $aircraft_type->id;
                                    $history_data['old_aircraft_type_id'] = $flight->aircraft_type_id;
                                }
                            } else {
                                $icao = null;
                                $iata = null;
                                if (strlen($result['aircraft']) == 3) {
                                    $iata = $result['aircraft'];
                                } else {
                                    $icao = $result['aircraft'];
                                }
                                $mat = \App\Models\Admin\MasterAircraftType::create([
                                    'icao' => $icao,
                                    'iata' => $iata,
                                ]);

                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'icao' => $mat->icao,
                                        'iata' => $mat->iata,
                                        'creation_source' => 'updateFlight',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight->aircraft_type_id;
                                    }
                                }
                            }
                        }

                        if (!empty($aircraft_type) && !empty($aircraft) && (empty($aircraft->aircraft_type_id) || is_null($aircraft->aircraft_type_id))) {
                            $aircraft->update(['aircraft_type_id' => $aircraft_type->id]);
                        }
                    }

                    $flightNumberChange = false;
                    if (!empty($flight_id_hex)) {
                        $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
                        $response = Http::get($flightRadarUrl);
                        if ($response->successful()) {
                            $response_object = $response->object();
                            $new_callsign = $response_object->identification->callsign ?? "";
                            $new_gate1 = $response_object->airport->origin->info->gate ?? "";
                            $new_gate2 = $response_object->airport->destination->info->gate ?? "";
                            $new_hex = $response_object->aircraft->hex ?? "";

                            if ($new_callsign) {
                                if ($flight->airline_id == 98 || $flight->airline_id == 99) {
                                    $update_data['flight_info'] = $flight->flight_info;

                                    if (str_starts_with($new_callsign, 'EJU') && !str_starts_with($flight->flight_info, "EC")) {
                                        $update_data['flight_info'] = 'EC' . substr($flight->flight_info, 2);
                                        $flightNumberChange = true;
                                        $result['old_flight_info'] = $flight->flight_info;
                                        $result['flight_info'] = $update_data['flight_info'];
                                    } elseif (str_starts_with($new_callsign, 'EZY') && !str_starts_with($flight->flight_info, "U2")) {
                                        $update_data['flight_info'] = 'U2' . substr($flight->flight_info, 2);
                                        $flightNumberChange = true;
                                        $result['old_flight_info'] = $flight->flight_info;
                                        $result['flight_info'] = $update_data['flight_info'];
                                    }

                                    if (str_starts_with($update_data['flight_info'], "EC")) {
                                        $update_data['airline_id'] = 98;
                                        $result['airline_id'] = 98;
                                    } elseif (str_starts_with($update_data['flight_info'], "U2")) {
                                        $update_data['airline_id'] = 99;
                                        $result['airline_id'] = 99;
                                    }
                                }

                                $update_data['call_sign'] = $new_callsign;
                                $result['call_sign'] = $new_callsign;
                                $history_data['call_sign'] = $new_callsign;
                                $history_data['old_call_sign'] = $flight->call_sign;
                            }
                            if ($new_gate1) {
                                $update_data['gate'] = $new_gate1;
                                $result['origin_gate'] = $new_gate1;

                                $history_data['gate'] = $new_gate1;
                                $history_data['old_gate'] = $flight->gate;
                            }
                            if ($new_gate2) {
                                $update_data['gate_dep'] = $new_gate2;
                                $result['destination_gate'] = $new_gate2;

                                $history_data['gate_dep'] = $new_gate2;
                                $history_data['old_gate_dep'] = $flight->gate_dep;
                            }
                            if ($new_hex) {
                                $update_data['hex'] = $new_hex;
                                $result['hex'] = $new_hex;

                                $history_data['hex'] = $new_hex;
                                $history_data['old_hex'] = $flight->hex;
                                if (!empty($aircraft)) {
                                    // $aircraft->update(['hex_code' => $new_hex]);
                                }
                            }
                        }
                    }

                    if ($call_function == "UpdateMissingData") {
                        $update_data['scrapper_failed'] = 1;
                    } elseif ($call_function == "UpdateFlightSTD15MinData") {
                        $update_data['sdt_15_min'] = 1;
                    } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                        $update_data['sdt_one_hour'] = 1;
                    } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                        $update_data['sdt_three_hours'] = 1;
                    }
                    $r = $flight->update($update_data);
                    if ($r && $flightNumberChange) {
                        $flight_new = Flight::where('id', $flight->id)->first();
                        $master_id = __get_flight_number($flight_new);
                        $flight_new->master_id = $master_id;
                        $flight_new->save();
                    }
                    \App\Models\Admin\FlightDataApiResponse::create([
                        'flight_id' => $flight->id,
                        'flight_info' => $flight->flight_info,
                        'api_response' => json_encode($result),
                        'call_function' => 'updateFlight',
                        'type' => 'RF',
                    ]);

                    if ($history_data) {
                        $history_data['flight_id'] = $flight->id;
                        $history_data['created_at'] = now();
                        $history_data['updated_at'] = now();
                        $history_data['function_name'] = $call_function;
                        CrawlerHistory::create($history_data);
                    }

                    // \Log::info($call_function . " Update Missing Data Flight#" . $flight->id . " " . $flight->flight_info);
                } else {
                    if (!empty($flight->rtr) || !empty($flight->fr) || !empty($flight->frb)) {
                        $flight->update(['scrapper_failed' => 1]);
                    } else {
                        if ($call_function == "UpdateMissingData") {
                            $flight->update(['scrapper_failed' => 2, 'removal_reason' => 'Auto removed by scrapper.', 'status' => 'Removed']);
                        } elseif ($call_function == "UpdateFlightSTD15MinData") {
                            $flight->update(['sdt_15_min' => 2, 'removal_reason' => 'Auto removed by scrapper.', 'status' => 'Removed']);
                        } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                            $flight->update(['sdt_one_hour' => 2, 'removal_reason' => 'Auto removed by scrapper.', 'status' => 'Removed']);
                        } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                            $flight->update(['sdt_three_hours' => 2, 'removal_reason' => 'Auto removed by scrapper.', 'status' => 'Removed']);
                        }
                        FlightSequences::where('flight_id', $flight->id)->delete();
                    }

                    $message = "CRF\n" . str_replace(' ', '', $flight->flight_info);
                    $controller = new FlightWatchController();

                    $request = new Request([
                        'user_email' => "Auto Generated By System.",
                        'message' => $message
                    ]);

                    $controller->manual_entry($request);

                    // \Log::info($call_function . " Empty 2 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
                }
            } else {
                if ($call_function == "UpdateMissingData") {
                    $flight->update(['scrapper_failed' => 2]);
                } elseif ($call_function == "UpdateFlightSTD15MinData") {
                    $flight->update(['sdt_15_min' => 2]);
                } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                    $flight->update(['sdt_one_hour' => 2]);
                } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                    $flight->update(['sdt_three_hours' => 2]);
                }
                // \Log::info($call_function . " Empty 1 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
            }
        } catch (Exception $e) {
            if ($call_function == "UpdateMissingData") {
                $flight->update(['scrapper_failed' => 3]);
            } elseif ($call_function == "UpdateFlightSTD15MinData") {
                $flight->update(['sdt_15_min' => 3]);
            } elseif ($call_function == "UpdateFlightSDTOneHourData") {
                $flight->update(['sdt_one_hour' => 3]);
            } elseif ($call_function == "UpdateFlightSDTThreeHoursData") {
                $flight->update(['sdt_three_hours' => 3]);
            }
            // \Log::info($call_function . ' Error 1 occurred Flight No# : ' . $flight->flight_info . ' ID# ' . $flight->id . ' ' . $e->getMessage());
        }
    }
}

if (!function_exists("createFlightByFlightRadar")) {
    function createFlightByFlightRadar($flight, $fr_result)
    {
        return "Stop";
        // $departure_airport_id = 0;
        // $arrival_airport_id = 0;
        // $my_date = Carbon::parse($fr_result['date'])->format('d');

        // $departure_airport = Airport::where('iata_code', $fr_result['from'])
        //     ->orWhere('icao_code', $fr_result['from'])
        //     ->first();
        // if (!empty($departure_airport)) {
        //     $departure_airport_id = $departure_airport->id;
        // }
        // $arrival_airport = Airport::where('iata_code', $fr_result['to'])
        //     ->orWhere('icao_code', $fr_result['to'])
        //     ->first();
        // if (!empty($arrival_airport)) {
        //     $arrival_airport_id = $arrival_airport->id;
        // }

        // $flight_date = Carbon::parse($fr_result['date'])->format('Y-m-d');
        // $std = $flight_date . ' ' . $fr_result['std'];
        // $sta = $flight_date . ' ' . $fr_result['sta'];
        // $flight_datetime = $flight_date;
        // $flight_info = $flight->flight_info;
        // $flight_identifier = preg_replace('/\s+/', '', $flight_info).'/'.intval($my_date);
        

        // $is_exist = Flight::where("flight_info", $flight_info)
        //     ->where('flight_identifier', $flight_identifier)
        //     ->where(['departure_airport_id' => $departure_airport_id, 'arrival_airport_id' => $arrival_airport_id])
        //     // ->whereDate('flight_datetime', $flight_date)
        //     ->count();
        // $airline_id = $flight->airline_id ?? 0;
        // if (empty($is_exist)) {
        //     $update_data = [
        //         'std' => $std ?? null,
        //         'sta' => $sta ?? null,
        //         'flight_datetime' => $flight_datetime,
        //         'flight_info' => $flight_info,
        //         'airline_id' => $airline_id,
        //         'flight_day' => intval($my_date),
        //         'departure_airport_id' => $departure_airport_id ?? 0,
        //         'arrival_airport_id' => $arrival_airport_id ?? 0,
        //         "creation_source" => "createFlightByFlightRadar",
        //         "flight_identifier" => $flight_identifier,
        //     ];

        //     if (!empty($fr_result['aircraft_reg'])) {
        //         $aircraft = registerAircraft(str_replace('-', '', $fr_result['aircraft_reg']), $airline_id);
        //         if ($aircraft && !empty($aircraft->id)) {
        //             $update_data['aircraft_id'] = $aircraft->id;
        //         }
        //     }

        //     if (!empty($fr_result['aircraft'])) {
        //         $aircraft_type = AircraftType::where('airline_id', $airline_id)
        //             ->where(function ($q) use ($fr_result) {
        //                 $q->where('icao', $fr_result['aircraft'])
        //                     ->orWhere('iata_name', $fr_result['aircraft']);
        //             })
        //             ->first();
        //         if ($aircraft_type) {
        //             $update_data['aircraft_type_id'] = $aircraft_type->id;
        //         } else {
        //             /*$aircraft_type = AircraftType::create([
        //                 'airline_id' => $airline_id,
        //                 'icao' => $fr_result['aircraft'],
        //             ]);
        //             $update_data['aircraft_type_id'] = $aircraft_type->id;*/
        //             $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($fr_result) {
        //                 $q->where('icao', $fr_result['aircraft'])
        //                     ->orWhere('iata', $fr_result['aircraft']);
        //             })->first();
        //             if (!empty($mat)) {
        //                 $aircraft_type = AircraftType::create([
        //                     'airline_id' => $airline_id,
        //                     'aircraft_type_master_id' => $mat->id,
        //                     'name' => $mat->name,
        //                     'icao' => $mat->icao,
        //                     'iata_name' => $mat->iata,
        //                     'creation_source' => 'createFlightByFlightRadar',
        //                 ]);
        //                 if (!empty($aircraft_type)) {
        //                     $update_data['aircraft_type_id'] = $aircraft_type->id;
        //                 }
        //             } else {
        //                 $icao = null;
        //                 $iata = null;
        //                 if (strlen($fr_result['aircraft']) == 3) {
        //                     $iata = $fr_result['aircraft'];
        //                 } else {
        //                     $icao = $fr_result['aircraft'];
        //                 }
        //                 $mat = \App\Models\Admin\MasterAircraftType::create([
        //                     'icao' => $icao,
        //                     'iata' => $iata,
        //                 ]);

        //                 if (!empty($mat)) {
        //                     $aircraft_type = AircraftType::create([
        //                         'airline_id' => $airline_id,
        //                         'aircraft_type_master_id' => $mat->id,
        //                         'icao' => $mat->icao,
        //                         'iata' => $mat->iata,
        //                         'creation_source' => 'createFlightByFlightRadar',
        //                     ]);
        //                     if (!empty($aircraft_type)) {
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;
        //                     }
        //                 }
        //             }
        //         }
        //     }

        //     $flight_new = Flight::create($update_data);
        //     $master_id = __get_flight_number($flight_new);
        //     $flight_new->master_id = $master_id;
        //     $flight_new->save();

        //     \App\Models\Admin\FlightDataApiResponse::create([
        //         'flight_id' => $flight_new->id,
        //         'flight_info' => $flight_new->flight_info,
        //         'api_response' => json_encode($update_data),
        //         'call_function' => 'createFlightByFlightRadar',
        //         'type' => 'RF',
        //     ]);
        //     return $flight_new;
        // } else {
        //     return $is_exist;
        // }
    }
}

if (!function_exists("flightDiverted")) {
    function flightDiverted($flight_id)
    {
        $flight = Flight::with('departureAirport', 'arrivalAirport')->where('id', $flight_id)->first();
        $date = $flight->flight_datetime;
        $date = Carbon::parse($date)->format('Y-m-d');
        $flight_info = strtolower(str_replace([' ', '-'], '', $flight->flight_info));
        try {
            $client = new Client();
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];
            $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
            $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight_info, $headers);
            $htmlContent = $client_response->getBody()->getContents();
            $crawler = new Crawler($htmlContent);

            // $flight_id_hex = !empty($crawler->filter('[data-flight]')->attr('data-flight')) ? $crawler->filter('[data-flight]')->attr('data-flight') : "";
            $flight_id_hex = '';
            $dataFlightNode = $crawler->filter('[data-flight]');
            if ($dataFlightNode->count() > 0) {
                $flight_id_hex = $dataFlightNode->attr('data-flight');
            }

            $table = $crawler->filter('#tbl-datatable');
            $data = [];
            if ($table->count() > 0) {
                $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                    if ($tr->filter('td')->count() > 0) {
                        $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                            return trim($td->text());
                        });
                        if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                            $data[] = [
                                'date' => $rowData[2] ?? '-',
                                'from' => $rowData[3] ?? '-',
                                'to' => $rowData[4] ?? '-',
                                'aircraft' => $rowData[5] ?? '', //aircraft_type
                                'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                            ];
                        }
                    }
                });
            }
            $data = collect($data);
            if ($data->isNotEmpty()) {
                $pattern = '/\((.*?)\)/';
                $data = $data->map(function ($item) use ($pattern) {
                    $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];

                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                    if (is_numeric($item['aircraft_reg'])) {
                        $item['aircraft_reg'] = "";
                    }

                    $new_tdn = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Unknown') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Canceled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'cancelled') !== false) {
                        $new_tdn = 'cancelled';
                    } else if (stripos($item['tdn'], 'Diverted to') !== false) {
                        $new_tdn = $item['tdn'];
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    return $item;
                });
                if (!empty($flight->departureAirport)) {
                    $data = $data->where("from", $flight->arrivalAirport->iata_code);
                }

                $datum = $data->where('date', $date)->first();
                if (isset($datum) && count($datum) > 0) {

                    $departure_airport_id = 0;
                    $arrival_airport_id = 0;
                    $my_date = Carbon::parse($datum['date'])->format('d');

                    $departure_airport = Airport::where('iata_code', $datum['from'])
                        ->orWhere('icao_code', $datum['from'])
                        ->first();
                    if (!empty($departure_airport)) {
                        $departure_airport_id = $departure_airport->id;
                    }
                    $arrival_airport = Airport::where('iata_code', $datum['to'])
                        ->orWhere('icao_code', $datum['to'])
                        ->first();
                    if (!empty($arrival_airport)) {
                        $arrival_airport_id = $arrival_airport->id;
                    }

                    $flight_date = Carbon::parse($datum['date'])->format('Y-m-d');
                    // $std = $flight_date . ' ' . $datum['std'];
                    // $sta = $flight_date . ' ' . $datum['sta'];
                   
                    $stdParse = Carbon::parse($flight_date . ' ' . $datum['std']);
                    $staParse = Carbon::parse($flight_date . ' ' . $datum['sta']);

                    // Agar STA < STD hai to ek din add karo
                    if ($staParse->lessThan($stdParse)) {
                        $staParse->addDay();
                    }

                    $std = $stdParse->format('Y-m-d H:i:s');
                    $sta = $staParse->format('Y-m-d H:i:s');


                    $flight_datetime = $flight_date;
                    $flight_info = $flight->flight_info;

                    $flight_identifier = preg_replace('/\s+/', '', $flight_info).'/'.intval($my_date);

                    $is_exist = Flight::where('flight_identifier',$flight_identifier)
                        ->whereDate('scheduled_departure_time', Carbon::parse($flight_date)->toDateString())
                        // ->where(['departure_airport_id' => $departure_airport_id, 'arrival_airport_id' => $arrival_airport_id])

                        ->where(function ($query) use ($departure_airport_id) {
                            if ($departure_airport_id) {
                                $query->where('departure_airport_id', $departure_airport_id)
                                    ->orWhere('departure_airport_id', 0)
                                    ->orWhereNull('departure_airport_id');
                            }
                        })
                        ->where(function ($query) use ($arrival_airport_id) {
                            if ($arrival_airport_id) {
                                $query->where('arrival_airport_id', $arrival_airport_id)
                                    ->orWhere('arrival_airport_id', 0)
                                    ->orWhereNull('arrival_airport_id');
                            }
                        })
                        ->count();

                    $airline_id = $flight->airline_id ?? 0;
                    if (empty($is_exist)) {
                        $update_data = [
                            'std' => $std ?? null,
                            'sta' => $sta ?? null,
                            'flight_datetime' => $flight_datetime,
                            'flight_info' => $flight_info,
                            'airline_id' => $airline_id,
                            'flight_day' => intval($my_date),
                            'departure_airport_id' => $departure_airport_id ?? 0,
                            'arrival_airport_id' => $arrival_airport_id ?? 0,
                            "creation_source" => "flightDiverted",
                            "flight_identifier" => $flight_identifier,
                        ];

                        if (!empty($datum['aircraft_reg'])) {
                            $aircraft = registerAircraft(str_replace('-', '', $datum['aircraft_reg']), $airline_id);
                            if ($aircraft && !empty($aircraft->id)) {
                                $update_data['aircraft_id'] = $aircraft->id;
                            }
                        }

                        if (!empty($datum['aircraft'])) {
                            $aircraft_type = AircraftType::where('airline_id', $airline_id)
                                ->where(function ($q) use ($datum) {
                                    $q->where('icao', $datum['aircraft'])
                                        ->orWhere('iata_name', $datum['aircraft']);
                                })
                                ->first();
                            if ($aircraft_type) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                            } else {
                                /*$aircraft_type = AircraftType::create([
                                    'airline_id' => $airline_id,
                                    'icao' => $datum['aircraft'],
                                ]);
                                $update_data['aircraft_type_id'] = $aircraft_type->id;*/
                                $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($datum) {
                                    $q->where('icao', $datum['aircraft'])
                                        ->orWhere('iata', $datum['aircraft']);
                                })->first();
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'name' => $mat->name,
                                        'icao' => $mat->icao,
                                        'iata_name' => $mat->iata,
                                        'creation_source' => 'flightDiverted',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;
                                    }
                                } else {
                                    $icao = null;
                                    $iata = null;
                                    if (strlen($datum['aircraft']) == 3) {
                                        $iata = $datum['aircraft'];
                                    } else {
                                        $icao = $datum['aircraft'];
                                    }
                                    $mat = \App\Models\Admin\MasterAircraftType::create([
                                        'icao' => $icao,
                                        'iata' => $iata,
                                    ]);

                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'icao' => $mat->icao,
                                            'iata' => $mat->iata,
                                            'creation_source' => 'flightDiverted',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;
                                        }
                                    }
                                }
                            }
                        }

                        $flight_new = Flight::create($update_data);
                        $master_id = __get_flight_number($flight_new);
                        $flight_new->master_id = $master_id;
                        $flight_new->save();

                        \App\Models\Admin\FlightDataApiResponse::create([
                            'flight_id' => $flight_new->id,
                            'flight_info' => $flight_new->flight_info,
                            'api_response' => json_encode($update_data),
                            'call_function' => 'flightDiverted',
                            'type' => 'RF',
                        ]);
                        $callFrom = 'UpdateMissingData';
                        updateFlight($flight_new->id, $callFrom);
                        // flightSequenceByFlightNumber($flight_new->flight_datetime);

                        // $attribute_message = [
                        //     'flight_id' => $flight_new->id,
                        //     'message_type' => $message->message_type ?? '',
                        //     'message_id' => $message->id,
                        //     'message' => $raw_msg,
                        //     'is_arrival' => 0,
                        //     'subject' => $message->subject ?? '',
                        //     'source' => $message->source ?? '',
                        //     'received_datetime' => $message->received_datetime,
                        //     'created_at' => Carbon::now()->toDateTimeString(),
                        //     'updated_at' => Carbon::now()->toDateTimeString()
                        // ];

                        // Messages::updateOrCreate(
                        //     ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                        //     $attribute_message
                        // );
                    }

                    // \Log::info("flightDiverted Update Missing Data Flight#" . $flight->id . " " . $flight->flight_info);
                } else {
                    \Log::info("flightDiverted Empty 2 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
                }
            } else {
                \Log::info("flightDiverted Empty 1 Flight No# : " . $flight->flight_info . " ID# " . $flight->id);
            }
        } catch (Exception $e) {
            \Log::info('flightDiverted Error 1 occurred Flight No# : ' . $flight->flight_info . ' ID# ' . $flight->id . ' ' . $e->getMessage());
        }
    }
}

if (!function_exists('getFlightScheduleData')) {
    function getFlightScheduleData($flight_id)
    {
        return "Done";
        // $flight_q = Flight::where('id', $flight_id)->first();
        // $update_data = [];
        // $history_data = [];

        // if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
        //     $date = $flight_q->flight_datetime;
        //     $date = Carbon::parse($date)->format('Y-m-d');
        //     $flight = strtolower(str_replace([' ', '-'], '', $flight_q->flight_info));
        //     try {
        //         $client = new Client();
        //         $userAgents = [
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
        //             'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
        //         ];
        //         $randomUserAgent = $userAgents[array_rand($userAgents)];
        //         $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
        //         $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
        //         $htmlContent = $client_response->getBody()->getContents();
        //         $crawler = new Crawler($htmlContent);

        //         // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
        //         $flight_id_hex = '';
        //         $dataFlightNode = $crawler->filter('[data-flight]');
        //         if ($dataFlightNode->count() > 0) {
        //             $flight_id_hex = $dataFlightNode->attr('data-flight');
        //         }

        //         $table = $crawler->filter('#tbl-datatable');
        //         $data = [];
        //         if ($table->count() > 0) {
        //             $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
        //                 if ($tr->filter('td')->count() > 0) {
        //                     $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
        //                         return trim($td->text());
        //                     });
        //                     if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
        //                         $data[] = [
        //                             'date' => $rowData[2] ?? '-',
        //                             'from' => $rowData[3] ?? '-',
        //                             'to' => $rowData[4] ?? '-',
        //                             'aircraft' => $rowData[5] ?? '', //aircraft_type
        //                             'aircraft_reg' => $rowData[5] ?? '', //aircraft
        //                             'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
        //                             'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
        //                             'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
        //                             'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
        //                         ];
        //                     }
        //                 }
        //             });
        //         }
        //         $data = collect($data);
        //         if ($data->isNotEmpty()) {
        //             $pattern = '/\((.*?)\)/';
        //             $data = $data->map(function ($item) use ($pattern) {
        //                 $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
        //                 preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
        //                 preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
        //                 $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
        //                 preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

        //                 if (is_numeric($item['aircraft_reg'])) {
        //                     $item['aircraft_reg'] = "";
        //                 }
        //                 $new_etd = "";
        //                 $new_tdn = "";
        //                 $new_eta = "";
        //                 if (stripos($item['tdn'], 'Estimated departure') !== false) {
        //                     $new_etd = preg_replace('/\s*(Estimated departure)\s*/i', '', $item['tdn']);
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Estimated') !== false) {
        //                     $new_tdn = '';
        //                     $new_eta = preg_replace('/\s*(Estimated)\s*/i', '', $item['tdn']);
        //                 } else if (stripos($item['tdn'], 'Scheduled') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Unknown') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Canceled') !== false) {
        //                     $new_tdn = 'cancelled';
        //                 } else {
        //                     $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
        //                 }
        //                 $item['tdn'] = $new_tdn;
        //                 $item['etd'] = $new_etd;
        //                 $item['eta'] = $new_eta;
        //                 return $item;
        //             });
        //             $result = $data->where('date', $date)->first();

        //             if (isset($result) && count($result) > 0) {
        //                 $departure_airport_id = 0;
        //                 $arrival_airport_id = 0;
        //                 $da_timezone = "";
        //                 $aa_timezone = "";

        //                 $departure_airport = Airport::where('iata_code', $result['from'])
        //                     ->orWhere('icao_code', $result['from'])
        //                     ->first();
        //                 if (!empty($departure_airport)) {
        //                     $departure_airport_id = $departure_airport->id;
        //                     $da_timezone = $departure_airport->timezone;
        //                 }
        //                 $arrival_airport = Airport::where('iata_code', $result['to'])
        //                     ->orWhere('icao_code', $result['to'])
        //                     ->first();
        //                 if (!empty($arrival_airport)) {
        //                     $arrival_airport_id = $arrival_airport->id;
        //                     $aa_timezone = $arrival_airport->timezone;
        //                 }

        //                 if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
        //                     $flight_q->update(['scrapper_failed' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
        //                     $flight_q->update(['scrapper_failed' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
        //                     $result['aircraft_reg'] = "";
        //                 }

        //                 if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
        //                     $update_data['departure_airport_id'] = $departure_airport_id;
        //                     $history_data['departure_airport_id'] = $departure_airport_id;
        //                     $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
        //                 }
        //                 if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
        //                     $update_data['arrival_airport_id'] = $arrival_airport_id;
        //                     $history_data['arrival_airport_id'] = $departure_airport_id;
        //                     $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
        //                 }

        //                 //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
        //                 __get_flight_number($flight_q);
        //                 //}

        //                 $std = $result['std'];
        //                 $abn = $result['abn'];
        //                 $sta = $result['sta'];
        //                 $tdn = $result['tdn'];
        //                 //$etd    =   $result['etd'];
        //                 //$eta    =   $result['eta'];

        //                 if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
        //                     $tdn = '';
        //                 }

        //                 /*if (!empty($etd) && ($flight_q->etd === "" || $flight_q->etd === null)) {
        //                     $etd = $result['date']." ".$etd;
        //                     $update_data['etd'] = $etd;
        //                 }

        //                 if (!empty($eta) && ($flight_q->eta === "" || $flight_q->eta === null)) {
        //                     $eta = $result['date']." ".$eta;
        //                     $update_data['eta'] = $eta;
        //                 }*/

        //                 if (!empty($tdn) && $tdn === "cancelled") {
        //                     $tdn = "";
        //                     $update_data['status'] = 'Cancelled';
        //                     $update_data['cancellation_reason'] = 'By Crawler';

        //                     $history_data['status'] = 'Cancelled';
        //                     $history_data['cancellation_reason'] = 'By Crawler';
        //                     $history_data['old_status'] = $flight_q->status;
        //                     $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
        //                 }

        //                 if (!empty($std)) {
        //                     $update_data['std'] = $result['date'] . " " . $std;

        //                     $history_data['std'] = $result['date'] . " " . $std;
        //                     $history_data['old_std'] = $flight_q->std;
        //                 }

        //                 if (!empty($abn) && ($flight_q->abn === "" || $flight_q->abn === null)) {
        //                     $abn = $result['date'] . " " . $abn;
        //                     $update_data['abn'] = $abn;
        //                     $update_data['scheduled_departure_time'] = $abn;

        //                     $history_data['abn'] = $abn;
        //                     $history_data['old_abn'] = $flight_q->abn;
        //                     $history_data['scheduled_departure_time'] = $abn;
        //                     $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
        //                 }

        //                 if (!empty($sta)) {
        //                     $update_data['sta'] = $result['date'] . " " . $sta;

        //                     $history_data['sta'] = $result['date'] . " " . $sta;
        //                     $history_data['old_sta'] = $flight_q->sta;
        //                 }

        //                 if (!empty($tdn) && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
        //                     $tdn = $result['date'] . " " . $tdn;
        //                     $update_data['tdn'] = $tdn;
        //                     $update_data['scheduled_arrival_time'] = $tdn;

        //                     $history_data['tdn'] = $tdn;
        //                     $history_data['old_tdn'] = $flight_q->tdn;
        //                     $history_data['scheduled_arrival_time'] = $tdn;
        //                     $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
        //                 }

        //                 if (!empty($result['aircraft_reg'])) {
        //                     $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
        //                     if ($aircraft && !empty($aircraft->id)) {
        //                         $update_data['aircraft_id'] = $aircraft->id;

        //                         $history_data['aircraft_id'] = $aircraft->id;
        //                         $history_data['old_aircraft_id'] = $flight_q->airline_id;
        //                     }
        //                 }

        //                 if (!empty($result['aircraft'])) {
        //                     $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
        //                         ->where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata_name', $result['aircraft']);
        //                         })
        //                         ->first();
        //                     if ($aircraft_type) {
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                         $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                         $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                     } else {
        //                         /*$aircraft_type = AircraftType::create([
        //                             'airline_id' => $flight_q->airline_id,
        //                             'icao' => $result['aircraft'],
        //                         ]);
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                         $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                         $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;*/
        //                         $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata', $result['aircraft']);
        //                         })->first();
        //                         if (!empty($mat)) {
        //                             $aircraft_type = AircraftType::create([
        //                                 'airline_id' => $flight_q->airline_id,
        //                                 'aircraft_type_master_id' => $mat->id,
        //                                 'name' => $mat->name,
        //                                 'icao' => $mat->icao,
        //                                 'iata_name' => $mat->iata,
        //                                 'creation_source' => 'getFlightScheduleData',
        //                             ]);
        //                             if (!empty($aircraft_type)) {
        //                                 $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                 $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                 $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                             }
        //                         } else {
        //                             $icao = null;
        //                             $iata = null;
        //                             if (strlen($result['aircraft']) == 3) {
        //                                 $iata = $result['aircraft'];
        //                             } else {
        //                                 $icao = $result['aircraft'];
        //                             }
        //                             $mat = \App\Models\Admin\MasterAircraftType::create([
        //                                 'icao' => $icao,
        //                                 'iata' => $iata,
        //                             ]);

        //                             if (!empty($mat)) {
        //                                 $aircraft_type = AircraftType::create([
        //                                     'airline_id' => $flight_q->airline_id,
        //                                     'aircraft_type_master_id' => $mat->id,
        //                                     'icao' => $mat->icao,
        //                                     'iata' => $mat->iata,
        //                                     'creation_source' => 'getFlightScheduleData',
        //                                 ]);
        //                                 if (!empty($aircraft_type)) {
        //                                     $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                     $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                     $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                                 }
        //                             }
        //                         }
        //                     }
        //                 }

        //                 $flight_q->update($update_data);
        //                 // Log::info('getFlightScheduleData called #' . $flight_q->id);
        //                 $flight_q->update(['scrapper_failed' => 2]);

        //                 if ($flight_id_hex) {
        //                     $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
        //                     $response = Http::get($flightRadarUrl);
        //                     if ($response->successful()) {
        //                         $response_object = $response->object();
        //                         $new_callsign = $response_object->identification->callsign ?? "";
        //                         $new_gate1 = $response_object->airport->origin->info->gate ?? "";
        //                         $new_gate2 = $response_object->airport->destination->info->gate ?? "";
        //                         $new_hex = $response_object->aircraft->hex ?? "";

        //                         if ($new_callsign) {
        //                             $update_data['call_sign'] = $new_callsign;

        //                             $history_data['call_sign'] = $new_callsign;
        //                             $history_data['old_call_sign'] = $flight_q->call_sign;

        //                             $flight_q->update(['call_sign' => $new_callsign]);
        //                         }
        //                         if ($new_gate1) {
        //                             $update_data['gate'] = $new_gate1;

        //                             $history_data['gate'] = $new_gate1;
        //                             $history_data['old_gate'] = $flight_q->gate;

        //                             $flight_q->update(['gate' => $new_gate1]);
        //                         }
        //                         if ($new_gate2) {
        //                             $update_data['gate_dep'] = $new_gate2;

        //                             $history_data['gate_dep'] = $new_gate2;
        //                             $history_data['old_gate_dep'] = $flight_q->gate_dep;

        //                             $flight_q->update(['gate_dep' => $new_gate2]);
        //                         }
        //                         if ($new_hex) {
        //                             $update_data['hex'] = $new_hex;

        //                             $history_data['hex'] = $new_hex;
        //                             $history_data['old_hex'] = $flight_q->hex;

        //                             $flight_q->update(['hex' => $new_hex]);
        //                         }
        //                     }
        //                 }

        //                 if ($history_data) {
        //                     $history_data['flight_id'] = $flight_id;
        //                     $history_data['created_at'] = now();
        //                     $history_data['updated_at'] = now();
        //                     $history_data['function_name'] = 'getFlightScheduleData';
        //                     CrawlerHistory::create($history_data);
        //                 }
        //             } else {
        //                 $flight_q->update(['scrapper_failed' => 1]);
        //             }
        //         } else {
        //             $flight_q->update(['scrapper_failed' => 1]);
        //         }
        //     } catch (\Exception $e) {
        //         $flight_q->update(['scrapper_failed' => 1]);
        //         Log::error('Error occurred in getFlightScheduleData function : ' . $e->getMessage());
        //     }
        // }
    }
}

if (!function_exists('getFlightSDTThreeHoursData')) {
    function getFlightSDTThreeHoursData($flight_id)
    {
        return "Done";
        // $flight_q = Flight::where('id', $flight_id)->first();
        // $update_data = [];
        // $history_data = [];

        // if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
        //     $date = $flight_q->flight_datetime;
        //     $date = Carbon::parse($date)->format('Y-m-d');
        //     $flight = strtolower(str_replace([' ', '-'], '', $flight_q->flight_info));
        //     try {
        //         $client = new Client();
        //         $userAgents = [
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
        //             'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
        //         ];
        //         $randomUserAgent = $userAgents[array_rand($userAgents)];
        //         $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
        //         $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
        //         $htmlContent = $client_response->getBody()->getContents();
        //         $crawler = new Crawler($htmlContent);
        //         // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
        //         $flight_id_hex = '';
        //         $dataFlightNode = $crawler->filter('[data-flight]');
        //         if ($dataFlightNode->count() > 0) {
        //             $flight_id_hex = $dataFlightNode->attr('data-flight');
        //         }

        //         $table = $crawler->filter('#tbl-datatable');
        //         $data = [];
        //         if ($table->count() > 0) {
        //             $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
        //                 if ($tr->filter('td')->count() > 0) {
        //                     $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
        //                         return trim($td->text());
        //                     });
        //                     if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
        //                         $data[] = [
        //                             'date' => $rowData[2] ?? '-',
        //                             'from' => $rowData[3] ?? '-',
        //                             'to' => $rowData[4] ?? '-',
        //                             'aircraft' => $rowData[5] ?? '', //aircraft_type
        //                             'aircraft_reg' => $rowData[5] ?? '', //aircraft
        //                             'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
        //                             'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
        //                             'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
        //                             'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
        //                         ];
        //                     }
        //                 }
        //             });
        //         }
        //         $data = collect($data);
        //         if ($data->isNotEmpty()) {
        //             $pattern = '/\((.*?)\)/';
        //             $data = $data->map(function ($item) use ($pattern) {
        //                 $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
        //                 preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
        //                 preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
        //                 $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
        //                 preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

        //                 if (is_numeric($item['aircraft_reg'])) {
        //                     $item['aircraft_reg'] = "";
        //                 }
        //                 $new_etd = "";
        //                 $new_tdn = "";
        //                 $new_eta = "";
        //                 if (stripos($item['tdn'], 'Estimated departure') !== false) {
        //                     $new_etd = preg_replace('/\s*(Estimated departure)\s*/i', '', $item['tdn']);
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Estimated') !== false) {
        //                     $new_tdn = '';
        //                     $new_eta = preg_replace('/\s*(Estimated)\s*/i', '', $item['tdn']);
        //                 } else if (stripos($item['tdn'], 'Scheduled') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Unknown') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Canceled') !== false) {
        //                     $new_tdn = 'cancelled';
        //                 } else {
        //                     $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
        //                 }
        //                 $item['tdn'] = $new_tdn;
        //                 $item['etd'] = $new_etd;
        //                 $item['eta'] = $new_eta;
        //                 return $item;
        //             });
        //             $result = $data->where('date', $date)->first();
        //             if (isset($result) && count($result) > 0) {
        //                 $departure_airport_id = 0;
        //                 $arrival_airport_id = 0;
        //                 $da_timezone = "";
        //                 $aa_timezone = "";

        //                 $departure_airport = Airport::where('iata_code', $result['from'])
        //                     ->orWhere('icao_code', $result['from'])
        //                     ->first();
        //                 if (!empty($departure_airport)) {
        //                     $departure_airport_id = $departure_airport->id;
        //                     $da_timezone = $departure_airport->timezone;
        //                 }
        //                 $arrival_airport = Airport::where('iata_code', $result['to'])
        //                     ->orWhere('icao_code', $result['to'])
        //                     ->first();
        //                 if (!empty($arrival_airport)) {
        //                     $arrival_airport_id = $arrival_airport->id;
        //                     $aa_timezone = $arrival_airport->timezone;
        //                 }

        //                 if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
        //                     $flight_q->update(['sdt_three_hours' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
        //                     $flight_q->update(['sdt_three_hours' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
        //                     $result['aircraft_reg'] = "";
        //                 }

        //                 if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
        //                     $update_data['departure_airport_id'] = $departure_airport_id;

        //                     $history_data['departure_airport_id'] = $departure_airport_id;
        //                     $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
        //                 }
        //                 if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
        //                     $update_data['arrival_airport_id'] = $arrival_airport_id;
        //                     $history_data['arrival_airport_id'] = $departure_airport_id;
        //                     $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
        //                 }

        //                 //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
        //                 __get_flight_number($flight_q);
        //                 //}

        //                 $std = $result['std'];
        //                 $abn = $result['abn'];
        //                 $sta = $result['sta'];
        //                 $tdn = $result['tdn'];
        //                 // $etd    =   $result['etd'];
        //                 // $eta    =   $result['eta'];

        //                 if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
        //                     $tdn = '';
        //                 }

        //                 // if (!empty($etd) && ($flight_q->etd === "" || $flight_q->etd === null)) {
        //                 //     $etd = $result['date']." ".$etd;
        //                 //     $update_data['etd'] = $etd;
        //                 // }

        //                 // if (!empty($eta) && ($flight_q->eta === "" || $flight_q->eta === null)) {
        //                 //     $eta = $result['date']." ".$eta;
        //                 //     $update_data['eta'] = $eta;
        //                 // }

        //                 if (!empty($tdn) && $tdn === "cancelled") {
        //                     $tdn = "";
        //                     $update_data['status'] = 'Cancelled';
        //                     $update_data['cancellation_reason'] = 'By Crawler';

        //                     $history_data['status'] = 'Cancelled';
        //                     $history_data['cancellation_reason'] = 'By Crawler';
        //                     $history_data['old_status'] = $flight_q->status;
        //                     $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
        //                 }

        //                 if (!empty($std)) {
        //                     $update_data['std'] = $result['date'] . " " . $std;

        //                     $history_data['std'] = $result['date'] . " " . $std;
        //                     $history_data['old_std'] = $flight_q->std;
        //                 }

        //                 if (!empty($abn) && $abn != "—" && ($flight_q->abn === "" || $flight_q->abn === null)) {
        //                     $abn = $result['date'] . " " . $abn;
        //                     $update_data['abn'] = $abn;
        //                     $update_data['scheduled_departure_time'] = $abn;

        //                     $history_data['abn'] = $abn;
        //                     $history_data['old_abn'] = $flight_q->abn;
        //                     $history_data['scheduled_departure_time'] = $abn;
        //                     $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
        //                 }

        //                 if (!empty($sta) && $sta != "—") {
        //                     $update_data['sta'] = $result['date'] . " " . $sta;

        //                     $history_data['sta'] = $result['date'] . " " . $sta;
        //                     $history_data['old_sta'] = $flight_q->sta;
        //                 }

        //                 if (!empty($tdn) && $tdn != "—" && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
        //                     $tdn = $result['date'] . " " . $tdn;
        //                     $update_data['tdn'] = $tdn;
        //                     $update_data['scheduled_arrival_time'] = $tdn;

        //                     $history_data['tdn'] = $tdn;
        //                     $history_data['old_tdn'] = $flight_q->tdn;
        //                     $history_data['scheduled_arrival_time'] = $tdn;
        //                     $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
        //                 }

        //                 if (!empty($result['aircraft_reg'])) {
        //                     $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
        //                     if ($aircraft && !empty($aircraft->id)) {
        //                         $update_data['aircraft_id'] = $aircraft->id;

        //                         $history_data['aircraft_id'] = $aircraft->id;
        //                         $history_data['old_aircraft_id'] = $flight_q->airline_id;
        //                     }
        //                 }

        //                 if (!empty($result['aircraft'])) {
        //                     $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
        //                         ->where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata_name', $result['aircraft']);
        //                         })
        //                         ->first();
        //                     if ($aircraft_type) {
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                         $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                         $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                     } else {
        //                         /*$aircraft_type = AircraftType::create([
        //                         'airline_id' => $flight_q->airline_id,
        //                         'icao' => $result['aircraft'],
        //                     ]);
        //                     $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                     $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                     $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id*/
        //                         ;
        //                         $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata', $result['aircraft']);
        //                         })->first();
        //                         if (!empty($mat)) {
        //                             $aircraft_type = AircraftType::create([
        //                                 'airline_id' => $flight_q->airline_id,
        //                                 'aircraft_type_master_id' => $mat->id,
        //                                 'name' => $mat->name,
        //                                 'icao' => $mat->icao,
        //                                 'iata_name' => $mat->iata,
        //                                 'creation_source' => 'getFlightSDTThreeHoursData',
        //                             ]);
        //                             if (!empty($aircraft_type)) {
        //                                 $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                 $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                 $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                             }
        //                         } else {
        //                             $icao = null;
        //                             $iata = null;
        //                             if (strlen($result['aircraft']) == 3) {
        //                                 $iata = $result['aircraft'];
        //                             } else {
        //                                 $icao = $result['aircraft'];
        //                             }
        //                             $mat = \App\Models\Admin\MasterAircraftType::create([
        //                                 'icao' => $icao,
        //                                 'iata' => $iata,
        //                             ]);

        //                             if (!empty($mat)) {
        //                                 $aircraft_type = AircraftType::create([
        //                                     'airline_id' => $flight_q->airline_id,
        //                                     'aircraft_type_master_id' => $mat->id,
        //                                     'icao' => $mat->icao,
        //                                     'iata' => $mat->iata,
        //                                     'creation_source' => 'getFlightSDTThreeHoursData',
        //                                 ]);
        //                                 if (!empty($aircraft_type)) {
        //                                     $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                     $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                     $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                                 }
        //                             }
        //                         }
        //                     }
        //                 }

        //                 $flight_q->update($update_data);
        //                 // Log::info('getFlightSDTThreeHoursData called #' . $flight_q->id);
        //                 $flight_q->update(['sdt_three_hours' => 1]);

        //                 if ($flight_id_hex) {
        //                     $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
        //                     $response = Http::get($flightRadarUrl);
        //                     if ($response->successful()) {
        //                         $response_object = $response->object();
        //                         $new_callsign = $response_object->identification->callsign ?? "";
        //                         $new_gate1 = $response_object->airport->origin->info->gate ?? "";
        //                         $new_gate2 = $response_object->airport->destination->info->gate ?? "";
        //                         $new_hex = $response_object->aircraft->hex ?? "";

        //                         if ($new_callsign) {
        //                             $update_data['call_sign'] = $new_callsign;

        //                             $history_data['call_sign'] = $new_callsign;
        //                             $history_data['old_call_sign'] = $flight_q->call_sign;

        //                             $flight_q->update(['call_sign' => $new_callsign]);
        //                         }
        //                         if ($new_gate1) {
        //                             $update_data['gate'] = $new_gate1;

        //                             $history_data['gate'] = $new_gate1;
        //                             $history_data['old_gate'] = $flight_q->gate;
        //                             $flight_q->update(['gate' => $new_gate1]);
        //                         }
        //                         if ($new_gate2) {
        //                             $update_data['gate_dep'] = $new_gate2;

        //                             $history_data['gate_dep'] = $new_gate2;
        //                             $history_data['old_gate_dep'] = $flight_q->gate_dep;

        //                             $flight_q->update(['gate_dep' => $new_gate2]);
        //                         }
        //                         if ($new_hex) {
        //                             $update_data['hex'] = $new_hex;

        //                             $history_data['hex'] = $new_hex;
        //                             $history_data['old_hex'] = $flight_q->hex;

        //                             $flight_q->update(['hex' => $new_hex]);
        //                         }
        //                     }
        //                 }

        //                 if ($history_data) {
        //                     $history_data['flight_id'] = $flight_id;
        //                     $history_data['created_at'] = now();
        //                     $history_data['updated_at'] = now();
        //                     $history_data['function_name'] = 'getFlightSDTThreeHoursData';
        //                     CrawlerHistory::create($history_data);
        //                 }
        //             } else {
        //                 $flight_q->update(['sdt_three_hours' => 2]);
        //             }
        //         } else {
        //             $flight_q->update(['sdt_three_hours' => 2]);
        //         }
        //     } catch (Exception $e) {
        //         $flight_q->update(['sdt_three_hours' => 2]);
        //         Log::error('Error occurred in getFlightData function : ' . $e->getMessage());
        //     }
        // }
    }
}

if (!function_exists('getFlightSDTOneHourData')) {
    function getFlightSDTOneHourData($flight_id)
    {
        return "Done";
        // $flight_q = Flight::where('id', $flight_id)->first();
        // $update_data = [];
        // $history_data = [];

        // if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
        //     $date = $flight_q->flight_datetime;
        //     $date = Carbon::parse($date)->format('Y-m-d');
        //     $flight = strtolower(str_replace([' ', '-'], '', $flight_q->flight_info));
        //     try {
        //         $client = new Client();
        //         $userAgents = [
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        //             'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
        //             'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
        //         ];
        //         $randomUserAgent = $userAgents[array_rand($userAgents)];
        //         $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
        //         $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
        //         $htmlContent = $client_response->getBody()->getContents();
        //         $crawler = new Crawler($htmlContent);

        //         // $flight_id_hex = $crawler->filter('[data-flight]')->attr('data-flight');
        //         $flight_id_hex = '';
        //         $dataFlightNode = $crawler->filter('[data-flight]');
        //         if ($dataFlightNode->count() > 0) {
        //             $flight_id_hex = $dataFlightNode->attr('data-flight');
        //         }

        //         $table = $crawler->filter('#tbl-datatable');
        //         $data = [];
        //         if ($table->count() > 0) {
        //             $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
        //                 if ($tr->filter('td')->count() > 0) {
        //                     $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
        //                         return trim($td->text());
        //                     });
        //                     if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
        //                         $data[] = [
        //                             'date' => $rowData[2] ?? '-',
        //                             'from' => $rowData[3] ?? '-',
        //                             'to' => $rowData[4] ?? '-',
        //                             'aircraft' => $rowData[5] ?? '', //aircraft_type
        //                             'aircraft_reg' => $rowData[5] ?? '', //aircraft
        //                             'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
        //                             'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
        //                             'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
        //                             'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
        //                         ];
        //                     }
        //                 }
        //             });
        //         }
        //         $data = collect($data);
        //         if ($data->isNotEmpty()) {
        //             $pattern = '/\((.*?)\)/';
        //             $data = $data->map(function ($item) use ($pattern) {
        //                 $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
        //                 preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
        //                 preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
        //                 $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
        //                 preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

        //                 if (is_numeric($item['aircraft_reg'])) {
        //                     $item['aircraft_reg'] = "";
        //                 }
        //                 $new_etd = "";
        //                 $new_tdn = "";
        //                 $new_eta = "";
        //                 if (stripos($item['tdn'], 'Estimated departure') !== false) {
        //                     $new_etd = preg_replace('/\s*(Estimated departure)\s*/i', '', $item['tdn']);
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Estimated') !== false) {
        //                     $new_tdn = '';
        //                     $new_eta = preg_replace('/\s*(Estimated)\s*/i', '', $item['tdn']);
        //                 } else if (stripos($item['tdn'], 'Scheduled') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Unknown') !== false) {
        //                     $new_tdn = '';
        //                 } else if (stripos($item['tdn'], 'Canceled') !== false) {
        //                     $new_tdn = 'cancelled';
        //                 } else {
        //                     $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
        //                 }
        //                 $item['tdn'] = $new_tdn;
        //                 $item['etd'] = $new_etd;
        //                 $item['eta'] = $new_eta;
        //                 return $item;
        //             });
        //             $result = $data->where('date', $date)->first();
        //             if (isset($result) && count($result) > 0) {
        //                 // Log::info('30 minute called #' . json_encode($result));
        //                 $departure_airport_id = 0;
        //                 $arrival_airport_id = 0;
        //                 $da_timezone = "";
        //                 $aa_timezone = "";

        //                 $departure_airport = Airport::where('iata_code', $result['from'])
        //                     ->orWhere('icao_code', $result['from'])
        //                     ->first();
        //                 if (!empty($departure_airport)) {
        //                     $departure_airport_id = $departure_airport->id;
        //                     $da_timezone = $departure_airport->timezone;
        //                 }
        //                 $arrival_airport = Airport::where('iata_code', $result['to'])
        //                     ->orWhere('icao_code', $result['to'])
        //                     ->first();
        //                 if (!empty($arrival_airport)) {
        //                     $arrival_airport_id = $arrival_airport->id;
        //                     $aa_timezone = $arrival_airport->timezone;
        //                 }

        //                 if (!empty($flight_q->departure_airport_id) && $flight_q->departure_airport_id === $arrival_airport_id) {
        //                     $flight_q->update(['sdt_one_hour' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($flight_q->arrival_airport_id) && $flight_q->arrival_airport_id === $departure_airport_id) {
        //                     $flight_q->update(['sdt_one_hour' => 3]);
        //                     return;
        //                 }

        //                 if (!empty($result['aircraft_reg']) and $result['aircraft_reg'] == $result['aircraft']) {
        //                     $result['aircraft_reg'] = "";
        //                 }

        //                 if (!empty($departure_airport_id) && empty($flight_q->departure_airport_id)) {
        //                     $update_data['departure_airport_id'] = $departure_airport_id;

        //                     $history_data['departure_airport_id'] = $departure_airport_id;
        //                     $history_data['old_departure_airport_id'] = $flight_q->departure_airport_id;
        //                 }
        //                 if (!empty($arrival_airport_id) && empty($flight_q->arrival_airport_id)) {
        //                     $update_data['arrival_airport_id'] = $arrival_airport_id;
        //                     $history_data['arrival_airport_id'] = $departure_airport_id;
        //                     $history_data['old_arrival_airport_id'] = $flight_q->arrival_airport_id;
        //                 }

        //                 //if (!empty($departure_airport_id) || !empty($arrival_airport_id)) {
        //                 __get_flight_number($flight_q);
        //                 //}

        //                 $std = $result['std'];
        //                 $abn = $result['abn'];
        //                 $sta = $result['sta'];
        //                 $tdn = $result['tdn'];
        //                 // $etd    =   $result['etd'];
        //                 // $eta    =   $result['eta'];

        //                 if (!empty($tdn) && Str::contains($tdn, ['Diverted to'])) {
        //                     $tdn = '';
        //                 }

        //                 // if (!empty($etd) && ($flight_q->etd === "" || $flight_q->etd === null)) {
        //                 //     $etd = $result['date']." ".$etd;
        //                 //     $update_data['etd'] = $etd;
        //                 // }

        //                 // if (!empty($eta) && ($flight_q->eta === "" || $flight_q->eta === null)) {
        //                 //     $eta = $result['date']." ".$eta;
        //                 //     $update_data['eta'] = $eta;
        //                 // }

        //                 if (!empty($tdn) && $tdn === "cancelled") {
        //                     $tdn = "";
        //                     $update_data['status'] = 'Cancelled';
        //                     $update_data['cancellation_reason'] = 'By Crawler';

        //                     $history_data['status'] = 'Cancelled';
        //                     $history_data['cancellation_reason'] = 'By Crawler';
        //                     $history_data['old_status'] = $flight_q->status;
        //                     $history_data['old_cancellation_reason'] = $flight_q->cancellation_reason;
        //                 }

        //                 if (!empty($std) && $std != "—") {
        //                     $update_data['std'] = $result['date'] . " " . $std;

        //                     $history_data['std'] = $result['date'] . " " . $std;
        //                     $history_data['old_std'] = $flight_q->std;
        //                 }

        //                 if (!empty($abn) && $abn != "—" && ($flight_q->abn === "" || $flight_q->abn === null)) {
        //                     $abn = $result['date'] . " " . $abn;
        //                     $update_data['abn'] = $abn;
        //                     $update_data['scheduled_departure_time'] = $abn;

        //                     $history_data['abn'] = $abn;
        //                     $history_data['old_abn'] = $flight_q->abn;
        //                     $history_data['scheduled_departure_time'] = $abn;
        //                     $history_data['old_scheduled_departure_time'] = $flight_q->scheduled_departure_time;
        //                 }

        //                 if (!empty($sta) && $sta != "—") {
        //                     $update_data['sta'] = $result['date'] . " " . $sta;

        //                     $history_data['sta'] = $result['date'] . " " . $sta;
        //                     $history_data['old_sta'] = $flight_q->sta;
        //                 }

        //                 if (!empty($tdn) && $tdn != "—" && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
        //                     $tdn = $result['date'] . " " . $tdn;
        //                     $update_data['tdn'] = $tdn;
        //                     $update_data['scheduled_arrival_time'] = $tdn;

        //                     $history_data['tdn'] = $tdn;
        //                     $history_data['old_tdn'] = $flight_q->tdn;
        //                     $history_data['scheduled_arrival_time'] = $tdn;
        //                     $history_data['old_scheduled_arrival_time'] = $flight_q->scheduled_arrival_time;
        //                 }

        //                 if (!empty($result['aircraft_reg'])) {
        //                     $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
        //                     if ($aircraft && !empty($aircraft->id)) {
        //                         $update_data['aircraft_id'] = $aircraft->id;

        //                         $history_data['aircraft_id'] = $aircraft->id;
        //                         $history_data['old_aircraft_id'] = $flight_q->airline_id;
        //                     }
        //                 }

        //                 if (!empty($result['aircraft'])) {
        //                     $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
        //                         ->where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata_name', $result['aircraft']);
        //                         })
        //                         ->first();
        //                     if ($aircraft_type) {
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                         $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                         $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                     } else {
        //                         /*$aircraft_type = AircraftType::create([
        //                             'airline_id' => $flight_q->airline_id,
        //                             'icao' => $result['aircraft'],
        //                         ]);
        //                         $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                         $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                         $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;*/
        //                         $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
        //                             $q->where('icao', $result['aircraft'])
        //                                 ->orWhere('iata', $result['aircraft']);
        //                         })->first();
        //                         if (!empty($mat)) {
        //                             $aircraft_type = AircraftType::create([
        //                                 'airline_id' => $flight_q->airline_id,
        //                                 'aircraft_type_master_id' => $mat->id,
        //                                 'name' => $mat->name,
        //                                 'icao' => $mat->icao,
        //                                 'iata_name' => $mat->iata,
        //                                 'creation_source' => 'getFlightSDTOneHourData',
        //                             ]);
        //                             if (!empty($aircraft_type)) {
        //                                 $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                 $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                 $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                             }
        //                         } else {
        //                             $icao = null;
        //                             $iata = null;
        //                             if (strlen($result['aircraft']) == 3) {
        //                                 $iata = $result['aircraft'];
        //                             } else {
        //                                 $icao = $result['aircraft'];
        //                             }
        //                             $mat = \App\Models\Admin\MasterAircraftType::create([
        //                                 'icao' => $icao,
        //                                 'iata' => $iata,
        //                             ]);

        //                             if (!empty($mat)) {
        //                                 $aircraft_type = AircraftType::create([
        //                                     'airline_id' => $flight_q->airline_id,
        //                                     'aircraft_type_master_id' => $mat->id,
        //                                     'icao' => $mat->icao,
        //                                     'iata' => $mat->iata,
        //                                     'creation_source' => 'getFlightSDTOneHourData',
        //                                 ]);
        //                                 if (!empty($aircraft_type)) {
        //                                     $update_data['aircraft_type_id'] = $aircraft_type->id;

        //                                     $history_data['aircraft_type_id'] = $aircraft_type->id;
        //                                     $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
        //                                 }
        //                             }
        //                         }
        //                     }
        //                 }

        //                 $flight_q->update($update_data);
        //                 // Log::info('getFlightSDTOneHourData called #' . $flight_q->id);
        //                 $flight_q->update(['sdt_one_hour' => 1]);

        //                 if ($flight_id_hex) {
        //                     $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
        //                     $response = Http::get($flightRadarUrl);
        //                     if ($response->successful()) {
        //                         $response_object = $response->object();
        //                         $new_callsign = $response_object->identification->callsign ?? "";
        //                         $new_gate1 = $response_object->airport->origin->info->gate ?? "";
        //                         $new_gate2 = $response_object->airport->destination->info->gate ?? "";
        //                         $new_hex = $response_object->aircraft->hex ?? "";

        //                         if ($new_callsign) {
        //                             $update_data['call_sign'] = $new_callsign;

        //                             $history_data['call_sign'] = $new_callsign;
        //                             $history_data['old_call_sign'] = $flight_q->call_sign;

        //                             $flight_q->update(['call_sign' => $new_callsign]);
        //                         }
        //                         if ($new_gate1) {
        //                             $update_data['gate'] = $new_gate1;

        //                             $history_data['gate'] = $new_gate1;
        //                             $history_data['old_gate'] = $flight_q->gate;
        //                             $flight_q->update(['gate' => $new_gate1]);
        //                         }
        //                         if ($new_gate2) {
        //                             $update_data['gate_dep'] = $new_gate2;

        //                             $history_data['gate_dep'] = $new_gate2;
        //                             $history_data['old_gate_dep'] = $flight_q->gate_dep;

        //                             $flight_q->update(['gate_dep' => $new_gate2]);
        //                         }
        //                         if ($new_hex) {
        //                             $update_data['hex'] = $new_hex;

        //                             $history_data['hex'] = $new_hex;
        //                             $history_data['old_hex'] = $flight_q->hex;

        //                             $flight_q->update(['hex' => $new_hex]);
        //                         }
        //                     }
        //                 }

        //                 if ($history_data) {
        //                     $history_data['flight_id'] = $flight_id;
        //                     $history_data['created_at'] = now();
        //                     $history_data['updated_at'] = now();
        //                     $history_data['function_name'] = 'getFlightSDTOneHourData';
        //                     CrawlerHistory::create($history_data);
        //                 }
        //             } else {
        //                 $flight_q->update(['sdt_one_hour' => 2]);
        //             }
        //         } else {
        //             $flight_q->update(['sdt_one_hour' => 2]);
        //         }
        //     } catch (Exception $e) {
        //         $flight_q->update(['sdt_one_hour' => 2]);
        //         Log::error('Error occurred in getFlightSDTOneHourData function : ' . $e->getMessage());
        //     }
        // }
    }
}

if (!function_exists('getFlighteraNet')) {
    function getFlighteraNet($flight_id)
    {
        $flight_q = Flight::where('id', $flight_id)->first();

        if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
            $date = $flight_q->flight_datetime;
            $date = Carbon::parse($date)->format('Y-m-d');
            $icao = $flight_q->airline?->icao ?? null;
            $iata = $flight_q->airline?->iata ?? null;
            $flight = strtolower(str_replace([' ', '-', $iata], ['', '', $icao], $flight_q->flight_info));

            try {
                $client = new Client();
                $userAgents = [
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
                ];
                $randomUserAgent = $userAgents[array_rand($userAgents)];
                $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                $client_response = $client->get("https://www.flightera.net/en/flight/$flight", $headers);
                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);
                $table = $crawler->filter('table');
                $data = [];
                if ($table->count() > 0) {
                    $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                        if ($tr->filter('td')->count() > 0) {
                            $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                return trim($td->text());
                            });
                            $data[] = [
                                'date' => $rowData[0] ?? '',
                                'from' => $rowData[1] ?? '',
                                'to' => $rowData[1] ?? '',
                                'aircraft' => '',
                                'aircraft_reg' => '',
                                'std' => $rowData[2] ?? '',
                                'atd' => $rowData[4] ?? '',
                                'sta' => $rowData[3] ?? '',
                                'ata' => $rowData[5] ?? '',
                            ];
                        }
                    });
                }
                $data = collect($data);
                if ($data->isNotEmpty()) {
                    $data = $data->map(function ($item) {
                        $pattern = '/\((.*?)\)/';

                        $dateString = $item['date'];
                        $pattern = '/(\d+)\. (\w+)/';
                        // Match day and month using the pattern
                        preg_match($pattern, $dateString, $matches);

                        // Extract day and month from the matched groups
                        $day = $matches[1] ?? "";
                        $month = $matches[2] ?? "";
                        // Construct the desired format "22 Mar"
                        $formattedDate = $day . " " . $month;
                        $timestamp = strtotime($formattedDate . '2024');
                        $formattedDate = date('d M Y', $timestamp);
                        $item['date'] = Carbon::parse($formattedDate)->format('Y-m-d');
                        $fromToParts = explode(' -> ', $item['from']);
                        $fromParts = explode(' ', $fromToParts[0]);
                        $from = explode(' ', $fromToParts[0])[1] ?? $item['to'] = $from = isset($fromParts[1]) ? $fromParts[1] : (isset($fromParts[2]) ? $fromParts[2] : $fromParts[0]);
                        $item['from'] = $from ?? "";
                        $item['to'] = $fromToParts[1] ?? "";

                        // Extracting times
                        preg_match('/(\d{2}:\d{2})/', $item['std'], $matches);
                        $item['std'] = $matches[1] ?? '';
                        preg_match('/(\d{2}:\d{2})/', $item['atd'], $matches);
                        $item['atd'] = $matches[1] ?? '';
                        preg_match('/(\d{2}:\d{2})/', $item['sta'], $matches);
                        $item['sta'] = $matches[1] ?? '';
                        preg_match('/(\d{2}:\d{2})/', $item['ata'], $matches);
                        $item['ata'] = $matches[1] ?? '';
                        $item['aircraft'] = preg_replace('/\s*\([^)]*\)/', '', $item['aircraft']);
                        $item['aircraft_reg'] = preg_replace('/\s*\([^)]*\)/', '', $item['aircraft_reg']);

                        return $item;
                    });
                    $result = $data->where('date', $date)->first();
                    if (isset($result) && count($result) > 0) {
                        $update_data = [];
                        $departure_airport_id = 0;
                        $arrival_airport_id = 0;
                        $departure_airport = Airport::where('iata_code', $result['from'])
                            ->orWhere('icao_code', $result['from'])
                            ->first();
                        if (!empty($departure_airport)) {
                            $departure_airport_id = $departure_airport->id;
                            $update_data['departure_airport_id'] = $departure_airport_id;
                        }

                        $arrival_airport = Airport::where('iata_code', $result['to'])
                            ->orWhere('icao_code', $result['to'])
                            ->first();
                        if (!empty($arrival_airport)) {
                            $arrival_airport_id = $arrival_airport->id;
                            $update_data['arrival_airport_id'] = $arrival_airport_id;
                        }

                        $std = $result['std'];
                        $abn = $result['atd']; //atd to abn
                        $sta = $result['sta'];
                        $tdn = $result['ata']; //ata to tdn

                        if (!empty($std) && ($flight_q->std === "" || $flight_q->std === null)) {
                            $update_data['std'] = __changeToUTCTimezone('Europe/Paris', ($result['date'] . " " . $std));
                        }

                        if (!empty($abn) && ($flight_q->abn === "" || $flight_q->abn === null)) {
                            $abn = $result['date'] . " " . $abn;
                            $update_data['abn'] = __changeToUTCTimezone('Europe/Paris', $abn);
                            $update_data['scheduled_departure_time'] = __changeToUTCTimezone('Europe/Paris', $abn);
                        }

                        if (!empty($sta) && ($flight_q->sta === "" || $flight_q->sta === null)) {
                            $update_data['sta'] = __changeToUTCTimezone('Europe/Paris', ($result['date'] . " " . $sta));
                        }

                        if (!empty($tdn) && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                            $tdn = $result['date'] . " " . $tdn;
                            $update_data['tdn'] = __changeToUTCTimezone('Europe/Paris', $tdn);
                            $update_data['scheduled_arrival_time'] = __changeToUTCTimezone('Europe/Paris', $tdn);
                        }

                        if (empty($flight_q->aircraft_id) && !empty($result['aircraft_reg'])) {
                            $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
                            if ($aircraft && !empty($aircraft->id)) {
                                $update_data['aircraft_id'] = $aircraft->id;
                            }
                        }

                        if (empty($flight_q->aircraft_type_id) && !empty($result['aircraft'])) {
                            /*$aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                ->where('icao', $result['aircraft'])
                                ->first();
                            if ($aircraft_type) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                            } else {
                                $aircraft_type = AircraftType::create([
                                    'airline_id' => $flight_q->airline_id,
                                    'icao' => $result['aircraft'],
                                ]);
                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                            }*/
                            $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                                ->where(function ($q) use ($result) {
                                    $q->where('icao', $result['aircraft'])
                                        ->orWhere('iata_name', $result['aircraft']);
                                })
                                ->first();
                            if ($aircraft_type) {
                                $update_data['aircraft_type_id'] = $aircraft_type->id;

                                $history_data['aircraft_type_id'] = $aircraft_type->id;
                                $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                            } else {
                                $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($result) {
                                    $q->where('icao', $result['aircraft'])
                                        ->orWhere('iata', $result['aircraft']);
                                })->first();
                                if (!empty($mat)) {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $flight_q->airline_id,
                                        'aircraft_type_master_id' => $mat->id,
                                        'name' => $mat->name,
                                        'icao' => $mat->icao,
                                        'iata_name' => $mat->iata,
                                        'creation_source' => 'getFlighteraNet',
                                    ]);
                                    if (!empty($aircraft_type)) {
                                        $update_data['aircraft_type_id'] = $aircraft_type->id;

                                        $history_data['aircraft_type_id'] = $aircraft_type->id;
                                        $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                    }
                                } else {
                                    $icao = null;
                                    $iata = null;
                                    if (strlen($result['aircraft']) == 3) {
                                        $iata = $result['aircraft'];
                                    } else {
                                        $icao = $result['aircraft'];
                                    }
                                    $mat = \App\Models\Admin\MasterAircraftType::create([
                                        'icao' => $icao,
                                        'iata' => $iata,
                                    ]);

                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $flight_q->airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'icao' => $mat->icao,
                                            'iata' => $mat->iata,
                                            'creation_source' => 'getFlighteraNet',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;

                                            $history_data['aircraft_type_id'] = $aircraft_type->id;
                                            $history_data['old_aircraft_type_id'] = $flight_q->aircraft_type_id;
                                        }
                                    }
                                }
                            }
                        }

                        if (isset($update_data) && count($update_data) > 0) {
                            $update_data['scrapper_failed'] = 2;
                            $flight_q->update($update_data);
                        }
                    }
                }
            } catch (Exception $e) {
                $flight_q->update(['scrapper_failed' => 3]);
                Log::error('Error occurred in getFlighteraNet function : ' . $e->getMessage());
            }
        }
    }
}

if (!function_exists('getFlightPlaneFinder')) {
    function getFlightPlaneFinder($flight_id)
    {
        $flight_q = Flight::where('id', $flight_id)->first();

        if (!empty($flight_q) && empty($flight_q?->sector_ldm?->toArray())) {
            $date = $flight_q->flight_datetime;
            $date = Carbon::parse($date)->format('Y-m-d');

            $flight_info_arr = explode(" ", $flight_q->flight_info);
            $airline_code = $flight_info_arr[0];
            $flight_no = $flight_info_arr[1];

            try {
                $client = new Client();
                $userAgents = [
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15',
                    'Your Custom User-Agent 1',
                    'Your Custom User-Agent 2',
                    'Your Custom User-Agent 3',
                    'Your Custom User-Agent 4',
                    'Your Custom User-Agent 5',
                    'Your Custom User-Agent 6',
                    'Your Custom User-Agent 7',
                ];
                $randomUserAgent = $userAgents[array_rand($userAgents)];
                $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
                $url = "https://www.flightstats.com/v2/flight-tracker/$airline_code/$flight_no?year=" . date('Y', strtotime($date)) . "&month=" . date('m', strtotime($date)) . "&date=" . date('d', strtotime($date)) . "&flightId=1242420243/";

                $client_response = $client->get($url, $headers);
                $htmlContent = $client_response->getBody()->getContents();
                $crawler = new Crawler($htmlContent);

                $fromAirport = $crawler->filter('.ticket__RouteWithPlaneVisibilityWrapper-sc-1rrbl5o-18 .route-with-plane__AirportCodeLabel-sc-154xj1h-2 a')->eq(0)->text();
                $toAirport = $crawler->filter('.ticket__RouteWithPlaneVisibilityWrapper-sc-1rrbl5o-18 .route-with-plane__AirportCodeLabel-sc-154xj1h-2 a')->eq(1)->text();
                $status = $crawler->filter('.ticket__StatusContainer-sc-1rrbl5o-17 .text-helper__TextHelper-sc-8bko4a-0')->text();
                $departureScheduled = $crawler->filter('.ticket__TimeGroupContainer-sc-1rrbl5o-11 .text-helper__TextHelper-sc-8bko4a-0')->eq(1)->text();
                $departureActual = $crawler->filter('.ticket__TimeGroupContainer-sc-1rrbl5o-11 .text-helper__TextHelper-sc-8bko4a-0')->eq(3)->text();
                $arrivalScheduled = $crawler->filter('.ticket__TimeGroupContainer-sc-1rrbl5o-11 .text-helper__TextHelper-sc-8bko4a-0')->eq(5)->text();
                $arrivalActual = $crawler->filter('.ticket__TimeGroupContainer-sc-1rrbl5o-11 .text-helper__TextHelper-sc-8bko4a-0')->eq(7)->text();

                // Remove "CET" from time values
                $std = "";
                $departureScheduledArray = explode(" ", $departureScheduled);

                if (isset($departureScheduledArray) && count($departureScheduledArray) == 2) {
                    $std = trim($departureScheduledArray[0]);
                }

                $abn = "";
                $departureActualArray = explode(" ", $departureActual);
                if (isset($departureActualArray) && count($departureActualArray) == 2) {
                    $abn = trim($departureActualArray[0]);
                }

                $sta = "";
                $arrivalScheduledArray = explode(" ", $arrivalScheduled);
                if (isset($arrivalScheduledArray) && count($arrivalScheduledArray) == 2) {
                    $sta = trim($arrivalScheduledArray[0]);
                }

                $tdn = "";
                $arrivalActualArray = explode(" ", $arrivalActual);
                if (isset($arrivalActualArray) && count($arrivalActualArray) == 2) {
                    $tdn = trim($arrivalActualArray[0]);
                }

                // Format the data into the desired structure
                $result = [
                    "date" => $date,
                    "from" => $fromAirport,
                    "to" => $toAirport,
                    "aircraft" => " ",
                    "aircraft_reg" => " ",
                    "std" => $std,
                    "abn" => $abn,
                    "sta" => $sta,
                    "tdn" => $tdn
                ];
                $update_data = [];
                $departure_airport_id = 0;
                $arrival_airport_id = 0;
                $departure_airport = Airport::where('iata_code', $result['from'])
                    ->orWhere('icao_code', $result['from'])
                    ->first();
                if (!empty($departure_airport)) {
                    $departure_airport_id = $departure_airport->id;
                    $update_data['departure_airport_id'] = $departure_airport_id;
                }

                $arrival_airport = Airport::where('iata_code', $result['to'])
                    ->orWhere('icao_code', $result['to'])
                    ->first();
                if (!empty($arrival_airport)) {
                    $arrival_airport_id = $arrival_airport->id;
                    $update_data['arrival_airport_id'] = $arrival_airport_id;
                }

                $std = $result['std'];
                $abn = $result['abn'];
                $sta = $result['sta'];
                $tdn = $result['tdn'];

                if (!empty($std) && ($flight_q->std === "" || $flight_q->std === null)) {
                    $update_data['std'] = $result['date'] . " " . $std;
                }

                if (!empty($abn) && ($flight_q->abn === "" || $flight_q->abn === null)) {
                    $abn = $result['date'] . " " . $abn;
                    $update_data['abn'] = $abn;
                    $update_data['scheduled_departure_time'] = $abn;
                }

                if (!empty($sta) && ($flight_q->sta === "" || $flight_q->sta === null)) {
                    $update_data['sta'] = $result['date'] . " " . $sta;
                }

                if (!empty($tdn) && ($flight_q->tdn === "" || $flight_q->tdn === null)) {
                    $tdn = $result['date'] . " " . $tdn;
                    $update_data['tdn'] = $tdn;
                    $update_data['scheduled_arrival_time'] = $tdn;
                }

                if (empty($flight_q->aircraft_id) && !empty($result['aircraft_reg'])) {
                    $aircraft = registerAircraft(str_replace('-', '', $result['aircraft_reg']), $flight_q->airline_id);
                    if ($aircraft && !empty($aircraft->id)) {
                        $update_data['aircraft_id'] = $aircraft->id;
                    }
                }

                if (empty($flight_q->aircraft_type_id) && !empty($result['aircraft'])) {
                    $aircraft_type = AircraftType::where('airline_id', $flight_q->airline_id)
                        ->where('icao', $result['aircraft'])
                        ->first();
                    if ($aircraft_type) {
                        $update_data['aircraft_type_id'] = $aircraft_type->id;
                    } else {
                        $aircraft_type = AircraftType::create([
                            'airline_id' => $flight_q->airline_id,
                            'icao' => $result['aircraft'],
                        ]);
                        $update_data['aircraft_type_id'] = $aircraft_type->id;
                    }
                }

                if (isset($update_data) && count($update_data) > 0) {
                    $update_data['scrapper_failed'] = 2;
                    $flight_q->update($update_data);
                }
            } catch (Exception $e) {
                $flight_q->update(['scrapper_failed' => 3]);
                Log::error('Error occurred in getFlightPlaneFinder function : ' . $e->getMessage());
            }
        }
    }
}

if (!function_exists('flightSequenceStore')) {
    function flightSequenceStore($date)
    {
        $date = Carbon::parse($date)->format('Y-m-d');
        $duplicates = FlightSequences::select('flight_id', DB::raw('COUNT(*) as count'))
            ->whereDate('flight_date', $date)
            ->groupBy('flight_id')
            ->having('count', '>', 1)
            ->get();
        foreach ($duplicates as $duplicate) {
            $recordsToDelete = FlightSequences::where('flight_id', $duplicate->flight_id)
                ->skip(1)
                ->take(10)
                ->get();
            foreach ($recordsToDelete as $record) {
                $record->delete();
            }
        }

        $parseDate = Carbon::parse($date);
        $startDate = $parseDate->startOfDay();
        $endDate = $parseDate->copy()->endOfDay();

        // dd($startDate,$endDate);

        $airlines = Flight::select('airline_id')
            // ->where('airline_id',68)
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->get();
        $h_airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        if (isset($airlines) && count($airlines) > 0) {
            $row = 0;
            $col = 1;
            foreach ($airlines as $key => $airline) {

                $flights = Flight::select(
                    'id',
                    'airline_id',
                    'flight_day',
                    'flight_datetime',
                    'flight_info',
                    'scheduled_departure_time',
                    'scheduled_arrival_time',
                    'departure_airport_id',
                    'arrival_airport_id',
                    'aircraft_id',
                    'aircraft_type_id',
                    'created_at'
                )
                    ->where('airline_id', $airline->airline_id)
                    ->where('status', 'Active')
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('flight_datetime', [$startDate, $endDate])
                            ->orWhereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                    })
                    ->where(function ($query) use ($h_airports) {
                        $query->whereIn('departure_airport_id', $h_airports)
                            ->orWhereIn('arrival_airport_id', $h_airports);
                    })
                    ->orderBy('scheduled_departure_time', 'ASC')
                    ->orderBy('flight_info', 'ASC')
                    ->orderByRaw('FIELD(departure_airport_id, ' . implode(',', $h_airports) . ')')
                    ->orderByRaw('FIELD(arrival_airport_id, ' . implode(',', $h_airports) . ')')
                    ->get();

                $n = count($flights);
                $p = [];
                $records = [];
                $row = 0;
                foreach ($flights as $i => $iValue) {
                    if (empty($iValue->arrival_airport_id) || empty($iValue->departure_airport_id)) {
                        $createdAt = Carbon::parse($iValue->created_at);
                        $now = Carbon::now();
                        $timeDifference = $now->diffInMinutes($createdAt);
                        if ($timeDifference <= 10) {
                            continue;
                        }
                    }

                    if (array_key_exists($iValue->id, $records)) {
                        continue;
                    }


                    ++$row;
                    $col = 1;
                    $iValue->row = $row;
                    $iValue->col = $col;
                    $p = $iValue;
                    $records[$iValue->id] = $iValue;

                    for ($j = $i + 1; $j < $n; $j++) {

                        // $sat = Carbon::parse($p->scheduled_arrival_time);
                        // $sdt = Carbon::parse($flights[$j]->scheduled_departure_time);
                        // $timeDifference = $sdt->diffInMinutes($sat);
                        // if ($timeDifference < 1) {
                        //     $sdt->addMinutes(1);
                        //     // $flights[$j]->scheduled_departure_time.'==='.$flights[$j]->flight_info;
                        //     $flights[$j]->scheduled_departure_time = $sdt;
                        //     // dd($p);
                        // }


                        if (
                            $p->arrival_airport_id === $flights[$j]->departure_airport_id
                            && $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time
                            && $p->departure_airport_id === $flights[$j]->arrival_airport_id
                            && $p->airline_id === $flights[$j]->airline_id
                            && !array_key_exists($flights[$j]->id, $records)
                        ) {
                            // echo $p->flight_info."===".$flights[$j]->flight_info."===".$p->arrival_airport_id."===".$flights[$j]->departure_airport_id."===".$flights[$j]->scheduled_departure_time.'==='.$p->scheduled_arrival_time."===".$p->airline_id."===".$flights[$j]->airline_id;
                            // echo "<br>";

                            $records[$flights[$j]->id] = $flights[$j];
                            if ($p['col'] % 2 !== 0) {
                                $records[$flights[$j]->id]->paired_id = $p->id; // Set paired_id for the other flight
                            }

                            $flights[$j]->row = $row;
                            ++$col;
                            $flights[$j]->col = $col;
                            $p = $flights[$j];
                        }
                    }
                }
                foreach ($records as $flight) {
                    $existFs = FlightSequences::where('flight_id', $flight['id'])->first();

                    if (!empty($existFs)) {
                        $existFs->update([
                            'paired_id' => $flight['paired_id'] ?? null,
                            'airline_id' => $flight['airline_id'],
                            'flight_date' => $date,
                            'flight_day' => $flight['flight_day'],
                            'flight_info' => $flight['flight_info'],
                            'scheduled_departure_time' => $flight['scheduled_departure_time'],
                            'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                            'arrival_airport_id' => $flight['arrival_airport_id'],
                            'departure_airport_id' => $flight['departure_airport_id'],
                            'aircraft_type_id' => $flight['aircraft_type_id'],
                            'aircraft_id' => $flight['aircraft_id'],
                            'row' => $flight['row'],
                            'column' => $flight['col'],
                        ]);
                    } else {

                        FlightSequences::create([
                            'flight_id' => $flight['id'],
                            'paired_id' => $flight['paired_id'] ?? null,
                            'airline_id' => $flight['airline_id'],
                            'flight_date' => $date,
                            'flight_day' => $flight['flight_day'],
                            'flight_info' => $flight['flight_info'],
                            'scheduled_departure_time' => $flight['scheduled_departure_time'],
                            'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                            'arrival_airport_id' => $flight['arrival_airport_id'],
                            'departure_airport_id' => $flight['departure_airport_id'],
                            'aircraft_type_id' => $flight['aircraft_type_id'],
                            'aircraft_id' => $flight['aircraft_id'],
                            'row' => $flight['row'],
                            'column' => $flight['col'],
                        ]);
                    }
                }
            }

            flightSuquenceByAircraft($date);
        }
    }
}

if (!function_exists('flightSuquenceByAircraft')) {
    function flightSuquenceByAircraft($date)
    {
        $airlines = FlightSequences::select('airline_id')
            ->whereDate('flight_date', '=', $date)
            ->distinct()
            ->get();
        if (isset($airlines) && count($airlines) > 0) {
            $row = 0;
            $col = 1;
            foreach ($airlines as $key => $airline) {
                $flights = FlightSequences::where('airline_id', $airline->airline_id)
                    ->whereDate('flight_date', '=', $date)
                    ->orderBy('scheduled_departure_time', 'ASC')
                    ->orderBy('flight_info', 'ASC')
                    ->get();
                $n = count($flights);
                $p = [];
                $records = [];

                $row = 0;
                for ($i = 0; $i < $n; $i++) {
                    if (array_key_exists($flights[$i]->id, $records)) {
                        continue;
                    }

                    ++$row;
                    $col = 1;
                    $flights[$i]->row = $row;
                    $flights[$i]->col = $col;
                    $p = $flights[$i];
                    $records[$flights[$i]->id] = $flights[$i];
                    for ($j = $i + 1; $j < $n; $j++) {
                        if (
                            !empty($p->aircraft_id) && $p->aircraft_id === $flights[$j]->aircraft_id
                            && $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time
                            && !array_key_exists($flights[$j]->id, $records)
                        ) {
                            $records[$flights[$j]->id] = $flights[$j];

                            $flights[$j]->row = $row;
                            ++$col;
                            $flights[$j]->col = $col;
                            $records[$flights[$i]->id]->paired_id = null;
                            $flights[$j]->paired_id = $p->flight_id;

                            $p = $flights[$j];
                        }
                        // elseif(
                        //     !empty($p->aircraft_type_id)
                        //     && !is_null($p->aircraft_type_id)
                        //     && !is_null($flights[$j]->aircraft_type_id)
                        //     && $p->aircraft_type_id === $flights[$j]->aircraft_type_id
                        //     && $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time
                        //     && !array_key_exists($flights[$j]->id,$records)
                        // ) {
                        //     $records[$flights[$j]->id]  =   $flights[$j];

                        //     $flights[$j]->row   =   $row;
                        //     ++$col;
                        //     $flights[$j]->col   =   $col;
                        //     $records[$flights[$i]->id]->paired_id = null;
                        //     $flights[$j]->paired_id   =   $p->flight_id;

                        //     $p = $flights[$j];
                        // }
                    }
                }
                foreach ($records as $flight) {

                    $existFs = FlightSequences::where('id', $flight['id'])->first();
                    if (!empty($existFs)) {
                        $existFs->update([
                            'scheduled_departure_time' => $flight['scheduled_departure_time'],
                            'row' => $flight['row'],
                            'column' => $flight['col'],
                            'paired_id' => $flight['paired_id'] ? $flight['paired_id'] : null,
                        ]);
                    }
                }
            }

            //spaces($date);
        }
    }
}

if (!function_exists('flightSequenceStoreNew')) {
    function flightSequenceStoreNew($date)
    {
        $parseDate = Carbon::parse($date);
        $startDate = $parseDate->startOfDay();
        $endDate = $parseDate->copy()->endOfDay()->addDays(1);
        // dd($startDate,$endDate);
        $airlines = Flight::select('airline_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        if ($airlines->isNotEmpty()) {
            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;
                foreach ($h_airports as $key => $h_airport) {
                    $flights = Flight::select(
                        'id',
                        'airline_id',
                        'flight_day',
                        'flight_datetime',
                        'flight_info',
                        'scheduled_departure_time',
                        'scheduled_arrival_time',
                        'departure_airport_id',
                        'arrival_airport_id',
                        'aircraft_id',
                        'aircraft_type_id',
                        'created_at'
                    )
                        ->where('airline_id', $airlineId)
                        ->where('status', 'Active')
                        ->where(function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('flight_datetime', [$startDate, $endDate])
                                ->orWhereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                        })
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderBy('flight_info', 'ASC')
                        ->get();

                    $n = count($flights);
                    $p = [];
                    if (isset($flights) && count($flights) > 0) {
                        foreach ($flights as $i => $flight) {
                            if (array_key_exists($flight->id, $records)) {
                                continue;
                            }
                            ++$row;
                            $col = 1;
                            $flight->row = $row;
                            $flight->col = $col;
                            $p = $flight;
                            $records[$flight->id] = $flight;
                            for ($j = $i + 1; $j < $n; $j++) {

                                if (
                                    $p->arrival_airport_id === $flights[$j]->departure_airport_id
                                    && $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time
                                    && $p->departure_airport_id === $flights[$j]->arrival_airport_id
                                    && $p->airline_id === $flights[$j]->airline_id
                                    && !array_key_exists($flights[$j]->id, $records)
                                ) {
                                    $records[$flights[$j]->id] = $flights[$j];
                                    if (
                                            // ($p['col'] % 2 != 0)
                                            // &&
                                        ($p->arrival_airport_id === $flights[$j]->departure_airport_id)
                                        && (in_array($flights[$j]->departure_airport_id, $h_airports))
                                    ) {
                                        $records[$flights[$j]->id]->paired_id = $p->id; // Set paired_id for the other flight
                                    }

                                    $flights[$j]->row = $row;
                                    ++$col;
                                    $flights[$j]->col = $col;
                                    $p = $flights[$j];
                                }
                            }
                        }
                    }
                }
            }

            foreach ($records as $key => $flight) {

                $existFs = FlightSequences::where('flight_id', $flight['id'])->first();
                $flight_date = Carbon::parse($flight['scheduled_departure_time'])->format('Y-m-d');
                if (!empty($existFs)) {
                    $existFs->update([
                        'paired_id' => $flight['paired_id'] ?? null,
                        'airline_id' => $flight['airline_id'],
                        'flight_date' => $flight_date,
                        'flight_day' => $flight['flight_day'],
                        'flight_info' => $flight['flight_info'],
                        'scheduled_departure_time' => $flight['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                        'arrival_airport_id' => $flight['arrival_airport_id'],
                        'departure_airport_id' => $flight['departure_airport_id'],
                        'aircraft_type_id' => $flight['aircraft_type_id'],
                        'aircraft_id' => $flight['aircraft_id'],
                        'row' => $flight['row'],
                        'column' => $flight['col'],
                    ]);
                } else {

                    FlightSequences::create([
                        'flight_id' => $flight['id'],
                        'paired_id' => $flight['paired_id'] ?? null,
                        'airline_id' => $flight['airline_id'],
                        'flight_date' => $flight_date,
                        'flight_day' => $flight['flight_day'],
                        'flight_info' => $flight['flight_info'],
                        'scheduled_departure_time' => $flight['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                        'arrival_airport_id' => $flight['arrival_airport_id'],
                        'departure_airport_id' => $flight['departure_airport_id'],
                        'aircraft_type_id' => $flight['aircraft_type_id'],
                        'aircraft_id' => $flight['aircraft_id'],
                        'row' => $flight['row'],
                        'column' => $flight['col'],
                    ]);
                }
            }
            // flightSuquenceByAircraftNew($startDate,$endDate);
        }
    }
}

if (!function_exists('flightSuquenceByAircraftNew')) {
    function flightSuquenceByAircraftNew($startDate, $endDate)
    {

        $airlines = FlightSequences::select('airline_id')
            // ->whereDate('flight_date', '=', $date)
            ->whereBetween('flight_date', [$startDate, $endDate])
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        if (isset($airlines) && count($airlines) > 0) {
            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;
                foreach ($h_airports as $key => $h_airport) {
                    $flights = FlightSequences::where('airline_id', $airlineId)
                        // ->whereDate('flight_date', '=', $date)
                        ->whereBetween('flight_date', [$startDate, $endDate])
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderBy('flight_info', 'ASC')
                        ->orderBy('row', 'ASC')
                        ->orderBy('column', 'ASC')
                        ->get();
                    $n = count($flights);
                    if (isset($flights) && $n > 0) {
                        $p = [];
                        foreach ($flights as $i => $flight) {
                            if (array_key_exists($flight->id, $records)) {
                                continue;
                            }

                            ++$row;
                            $col = 1;

                            $flight->row = $row;
                            $flight->col = $col;
                            $p = $flight;
                            $records[$flight->id] = $flight;

                            for ($j = $i + 1; $j < $n; $j++) {
                                $p_aircraft_id = $p->aircraft_id ?? '';
                                $n_aircraft_id = $flights[$j]->aircraft_id ?? '';

                                $p_aircraft_type_id = $p->aircraft_type_id ?? '';
                                $n_aircraft_type_id = $flights[$j]->aircraft_type_id ?? '';
                                if (
                                    !empty($p_aircraft_type_id) &&
                                    !empty($n_aircraft_type_id) &&
                                    $p_aircraft_type_id === $n_aircraft_type_id &&
                                    $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $p->arrival_airport_id === $flights[$j]->departure_airport_id &&
                                    $p->departure_airport_id === $flights[$j]->arrival_airport_id &&
                                    !array_key_exists($flights[$j]->id, $records)
                                ) { //For Aircraft Type
                                    $records[$flights[$j]->id] = $flights[$j];

                                    $flights[$j]->row = $row;
                                    ++$col;
                                    $flights[$j]->col = $col;

                                    if (
                                        ($p->arrival_airport_id === $flights[$j]->departure_airport_id)
                                        && (in_array($flights[$j]->departure_airport_id, $h_airports))
                                    ) {
                                        $records[$flights[$i]->id]->paired_id = null;
                                        $flights[$j]->paired_id = $p->flight_id;
                                    }


                                    // echo "Pairing By Aircraft Type : ".$p->flight_info.'=='.$flights[$j]->flight_info;

                                    $p = $flights[$j];
                                } elseif (
                                    !empty($p_aircraft_id) &&
                                    !empty($n_aircraft_id) &&
                                    $p_aircraft_id === $n_aircraft_id &&
                                    $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $p->arrival_airport_id === $flights[$j]->departure_airport_id &&
                                    $p->departure_airport_id === $flights[$j]->arrival_airport_id &&
                                    !array_key_exists($flights[$j]->id, $records)
                                ) { //For Aircraft Registration
                                    $records[$flights[$j]->id] = $flights[$j];

                                    $flights[$j]->row = $row;
                                    ++$col;
                                    $flights[$j]->col = $col;

                                    if (
                                        ($p->arrival_airport_id === $flights[$j]->departure_airport_id)
                                        && (in_array($flights[$j]->departure_airport_id, $h_airports))
                                    ) {
                                        $records[$flights[$i]->id]->paired_id = null;
                                        $flights[$j]->paired_id = $p->flight_id;
                                    }


                                    // echo "Pairing By Aircraft Reg : ".$p->flight_info.'=='.$flights[$j]->flight_info;

                                    $p = $flights[$j];
                                }
                            }
                        }
                    }
                }
            }
            if (count($records) > 0) {
                foreach ($records as $flight) {
                    $existFs = FlightSequences::where('id', $flight['id'])->first();
                    if (!empty($existFs)) {
                        // echo $flight->airline_id.'==='.$flight->flight_info."===".$flight->row."===".$flight->col;
                        //         echo "<br>";

                        $existFs->update([
                            // 'scheduled_departure_time'      =>  $flight['scheduled_departure_time'],
                            'row' => $flight['row'],
                            'column' => $flight['col'],
                            'paired_id' => $flight['paired_id'] ? $flight['paired_id'] : null,
                        ]);
                    }
                }
            }
            spaces($startDate, $endDate);
        }
    }
}

if (!function_exists('spaces')) {
    function spaces($startDate, $endDate)
    {
        // Fetch all flights for the given date and group them by airline_id and row
        $flightsByAirlineAndRow = FlightSequences::whereBetween('flight_date', [$startDate, $endDate])
            ->orderBy('airline_id')
            ->orderBy('row')
            ->orderBy('column', 'desc')
            ->get()
            ->groupBy(['airline_id', 'row']);

        // Iterate over each airline
        foreach ($flightsByAirlineAndRow as $airlineId => $rows) {
            // Process each row for the airline
            foreach ($rows as $i => $flights) {
                $row1 = $flights->first();

                if ($row1) {
                    $col = $row1->column;
                    $row = $row1->row;

                    // Loop through the subsequent rows
                    for ($j = $i + 1; $j <= $rows->count(); $j++) {
                        if (isset($rows[$j])) {
                            $row2 = $rows[$j]->sortBy('column')->first();

                            if (
                                !empty($row2)
                                && $row2->scheduled_departure_time > $row1->scheduled_arrival_time
                                // && $row2->departure_airport_id === $row1->arrival_airport_id
                                // && $row2->arrival_airport_id === $row1->departure_airport_id
                            ) {

                                $col++;
                                $row2->update([
                                    'row' => $row,
                                    'column' => $col,
                                ]);

                                $row1 = $row2;

                                // Check for a paired flight
                                $paired_flight = FlightSequences::where('airline_id', $airlineId)
                                    // ->whereDate('flight_date', '=', $date)
                                    ->whereBetween('flight_date', [$startDate, $endDate])
                                    ->where('paired_id', $row2->flight_id)
                                    ->first();

                                if ($paired_flight) {
                                    $col++;
                                    $paired_flight->update([
                                        'row' => $row,
                                        'column' => $col,
                                    ]);

                                    $row1 = $paired_flight;
                                }
                            }
                            // elseif (
                            //     !empty($row2)
                            //     && $row2->scheduled_departure_time > $row1->scheduled_arrival_time
                            //     && empty($row2->paired_id)
                            // ) {
                            //     $col++;
                            //     $row2->update([
                            //         'row'    => $row,
                            //         'column' => $col,
                            //     ]);



                            //     $row1 = $row2;
                            // }
                        }
                    }
                }
            }
        }
    }
}

if (!function_exists('flightNumberVerify')) {
    function flightNumberVerify()
    {
        set_time_limit(600);
        /*$flights = FlightNumber::withoutGlobalScopes()
            ->select([
                'f1.id',
                'f1.flight_info',
                'f1.airline_id',
                'f1.departure_airport_id',
                'f1.arrival_airport_id',
                'f1.paired_id',
                'f1.deleted_at',
                'f2.id as paired_flight_id',
                'f2.flight_info as paired_flight_info',
                'f2.departure_airport_id as paired_departure',
                'f2.arrival_airport_id as paired_arrival',
                'f2.deleted_at as paired_deleted_at',
            ])
            ->from('flight_numbers as f1')
            ->leftJoin('flight_numbers as f2', 'f1.paired_id', '=', 'f2.id')
            ->orderBy('f1.flight_info','Asc')
            ->get();

        foreach ($flights as $key => $flight) {
            echo $flight->id.'=='.$flight->flight_info."==".$flight->paired_flight_info.'<br>';
        }
        die();*/

        $easyjetFlights = FlightNumber::where('flight_info', 'like', 'EC%')
            ->where('airline_id', 99)
            ->get();
        if (isset($easyjetFlights) && count($easyjetFlights) > 0) {
            foreach ($easyjetFlights as $key => $easyjetFlight) {
                $flights = Flight::where("master_id", $easyjetFlight->id)->get();
                foreach ($flights as $key => $flight) {
                    $update_data = [];
                    if (!empty($flight->call_sign)) {

                        if (str_starts_with($flight->call_sign, 'EJU')) {
                            $flight->flight_info = 'EC' . substr($flight->flight_info, 2);
                            $flight->airline_id = 98;
                            $update_data['flight_info'] = $flight->flight_info;
                            $update_data['airline_id'] = 98;
                        } elseif (str_starts_with($flight->call_sign, 'EZY')) {
                            $flight->flight_info = 'U2' . substr($flight->flight_info, 2);
                            $flight->airline_id = 99;
                            $update_data['flight_info'] = $flight->flight_info;
                            $update_data['airline_id'] = 99;
                        }
                    }
                    $master_id = __get_flight_number($flight);
                    if ($master_id) {
                        $update_data['master_id'] = $master_id;
                    }
                    $update = Flight::where('id', $flight->id)->update($update_data);
                    FlightSequences::where('flight_id', $flight->id)->delete();
                }
                $easyjetFlight->delete();
            }
        }

        $easyjetFlights = FlightNumber::where('flight_info', 'like', 'U2%')
            ->where('airline_id', 98)
            ->get();
        if (isset($easyjetFlights) && count($easyjetFlights) > 0) {
            foreach ($easyjetFlights as $key => $easyjetFlight) {
                $flights = Flight::where("master_id", $easyjetFlight->id)->get();
                foreach ($flights as $key => $flight) {
                    $update_data = [];
                    if (!empty($flight->call_sign)) {

                        if (str_starts_with($flight->call_sign, 'EJU')) {
                            $flight->flight_info = 'EC' . substr($flight->flight_info, 2);
                            $flight->airline_id = 98;
                            $update_data['flight_info'] = $flight->flight_info;
                            $update_data['airline_id'] = 98;
                        } elseif (str_starts_with($flight->call_sign, 'EZY')) {
                            $flight->flight_info = 'U2' . substr($flight->flight_info, 2);
                            $flight->airline_id = 99;
                            $update_data['flight_info'] = $flight->flight_info;
                            $update_data['airline_id'] = 99;
                        }
                    }
                    $master_id = __get_flight_number($flight);
                    if ($master_id) {
                        $update_data['master_id'] = $master_id;
                    }
                    $update = Flight::where('id', $flight->id)->update($update_data);
                    if ($update) {
                        FlightSequences::where('flight_id', $flight->id)->delete();
                    }
                }
                $easyjetFlight->delete();
            }
        }
        die();
        // FlightNumber::doesntHave('flights')->delete();

        /*$h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();*/
        /*$notHflightNumbers = FlightNumber::whereNotIn('departure_airport_id', $h_airports)
            ->whereNotIn('arrival_airport_id', $h_airports)
            ->get();*/
        /*$notHflightNumbers = FlightNumber::whereNotIn('departure_airport_id', $h_airports)
            ->whereNotNull('departure_airport_id')
            ->where('departure_airport_id', '<>', 0)
            ->whereNotIn('arrival_airport_id', $h_airports)
            ->whereNotNull('arrival_airport_id')
            ->where('arrival_airport_id', '<>', 0)
            ->get();
        if (isset($notHflightNumbers) && count($notHflightNumbers) > 0) {
            foreach ($notHflightNumbers as $key => $notHflightNumber) {
                Flight::where('master_id', $notHflightNumber->id)->delete();
                $notHflightNumber->delete();
            }
        }*/


        //
        // $threeDaysAgo = Carbon::now()->subDays(30);

        // $singleFlightNumbers = FlightNumber::where('created_at', '<=', $threeDaysAgo)
        //     ->whereHas('flights', function ($query) {
        //         $query->havingRaw('COUNT(*) = 1'); // Ensuring only one flight exists
        //     }, '=', 1)
        //     ->get();
        // if (isset($singleFlightNumbers) && count($singleFlightNumbers) > 0) {
        //     foreach ($singleFlightNumbers as $key => $singleFlightNumber) {
        //         Flight::where('master_id', $singleFlightNumber->id)->delete();
        //         $singleFlightNumber->delete();
        //     }
        // }
        //


        $all_flight_numbers = FlightNumber::select('*')
            // ->skip(0)
            // ->take(100)
            ->where('is_valid', 0)
            // ->limit(100)
            ->get();
        foreach ($all_flight_numbers as $key => $flight_number) {
            $flight_info = $flight_number->flight_info;
            $flight_info = preg_replace('/\s+/', '', $flight_info);

            $client = new Client(['verify' => false]);
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];

            $params = [
                'query' => $flight_info,
                'limit' => 1,
                'type' => 'schedule',
            ];

            $headers = [
                'headers' => [
                    'User-Agent' => $randomUserAgent,
                ],
                'query' => $params,
            ];

            try {
                $response = $client->get("https://www.flightradar24.com/v1/search/web/find", $headers);

                if ($response->getStatusCode() === 200) {
                    $data = json_decode($response->getBody(), true); // Decode JSON response
                    if (isset($data['stats']) && $data['stats']['count'] > 0) {
                        $flight_number->update(['is_valid' => 1]);
                        echo $flight_number->flight_info . " IF";
                    } else {
                        echo $flight_number->flight_info . " Else";
                        // Flight::where('master_id', $flight_number->id)->delete();
                        // $flight_number->delete();
                    }
                } else {
                    echo $flight_number->flight_info . " FlightNumber API call failed with status: " . $response->getStatusCode();
                    // Log::error("FlightNumber API call failed with status: " . $response->getStatusCode());
                }
            } catch (\Exception $e) {
                echo $flight_number->flight_info . " FlightNumber API call exception: " . $e->getMessage();
                // Log::error("FlightNumber API call exception: " . $e->getMessage());
            }
        }
    }
}

if (!function_exists('pairingFlightNumbers')) {
    function pairingFlightNumbers()
    {
        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $airlines = FlightNumber::select('airline_id')
            ->whereNotNull('airline_id')
            // ->where('airline_id',99)
            ->distinct()
            ->pluck('airline_id');

        if ($airlines->isNotEmpty()) {
            $records = [];
            $mapped_ids = [];

            foreach ($airlines as $airlineId) {
                foreach ($h_airports as $h_airport) {
                    $flight_numbers = FlightNumber::where('airline_id', $airlineId)
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('flight_info', 'ASC')
                        ->get();

                    if ($flight_numbers->isNotEmpty()) {
                        foreach ($flight_numbers as $flight_number) {

                            // Skip if already processed
                            if (in_array($flight_number->id, $mapped_ids)) {
                                continue;
                            }

                            // Initialize with no pair
                            $flight_number->paired_id = null;

                            // Method 1: Try to find pair based on aircraft match
                            $aircraft_paired = findAircraftBasedPair($flight_number, $mapped_ids);

                            if ($aircraft_paired) {
                                // Check if aircraft paired flight is consecutive
                                if (isConsecutiveFlightNumber($flight_number, $aircraft_paired)) {
                                    // Set both-way pairing
                                    $flight_number->paired_id = $aircraft_paired->id;
                                    $aircraft_paired->paired_id = $flight_number->id;

                                    // Add both to records
                                    $records[$flight_number->id] = $flight_number;
                                    $records[$aircraft_paired->id] = $aircraft_paired;

                                    // Mark both as processed
                                    $mapped_ids[] = $flight_number->id;
                                    $mapped_ids[] = $aircraft_paired->id;
                                    continue;
                                }
                            }

                            // Method 2: Find consecutive flight number pair
                            $consecutive_paired = findConsecutiveFlightPair($flight_number, $mapped_ids);
                            if ($consecutive_paired) {
                                // Set both-way pairing
                                $flight_number->paired_id = $consecutive_paired->id;
                                $consecutive_paired->paired_id = $flight_number->id;

                                // Add both to records
                                $records[$flight_number->id] = $flight_number;
                                $records[$consecutive_paired->id] = $consecutive_paired;

                                // Mark both as processed
                                $mapped_ids[] = $flight_number->id;
                                $mapped_ids[] = $consecutive_paired->id;
                            } else {
                                // No pair found, add as single
                                $records[$flight_number->id] = $flight_number;
                                $mapped_ids[] = $flight_number->id;
                            }
                        }
                    }
                }
            }

            //Update
            // foreach ($records as $record) {
            //     FlightNumber::where('id', $record->id)->update([
            //         'paired_id' => $record->paired_id,
            //     ]);
            // }
            $ids = [];
            $cases = [];

            foreach ($records as $record) {
                $id = (int) $record->id;
                $ids[] = $id;
                $cases[] = "WHEN {$id} THEN " . (int) $record->paired_id;
            }

            $caseSql = implode(' ', $cases);
            $idList = implode(',', $ids);

            $query = "
                    UPDATE flight_numbers
                    SET paired_id = CASE id
                        {$caseSql}
                    END
                    WHERE id IN ({$idList})
                ";

            DB::statement($query);
            //Update

            // Display results
            // foreach ($records as $record) {
            //     echo $record->id.' ==  '.$record->flight_info.' == '.$record->airline_id.' == '.$record->departure_airport_id.' == '.$record->arrival_airport_id.' == '.$record->paired_id."<br>";
            // }

            /*$displayed_pairs = [];
                foreach ($records as $record) {
                    // Skip if this pair is already displayed
                    if (in_array($record->id, $displayed_pairs)) {
                        continue;
                    }

                    // Display current record
                    echo $record->id.' == '.$record->flight_info.' == '.$record->airline_id.' == '.$record->departure_airport_id.' == '.$record->arrival_airport_id.' == '.$record->paired_id."<br>";

                    if ($record->paired_id != null) {
                        // Display paired record
                        $paired_record = $records[$record->paired_id];
                        echo $paired_record->id.' == '.$paired_record->flight_info.' == '.$paired_record->airline_id.' == '.$paired_record->departure_airport_id.' == '.$paired_record->arrival_airport_id.' == '.$paired_record->paired_id."<br>";

                        // Mark both as displayed
                        $displayed_pairs[] = $record->id;
                        $displayed_pairs[] = $record->paired_id;

                        // Add line break after pair
                        echo "<br>";
                    } else {
                        // Single flight - mark as displayed and add line break
                        $displayed_pairs[] = $record->id;
                        echo "<br>";
                    }
                }*/
            // Display results

        }
    }
}

// Helper function to check if two flights are consecutive
if (!function_exists('isConsecutiveFlightNumber')) {
    function isConsecutiveFlightNumber($flight1, $flight2)
    {
        // Extract numeric part from flight info
        $num1 = (int) preg_replace('/[^0-9]/', '', $flight1->flight_info);
        $num2 = (int) preg_replace('/[^0-9]/', '', $flight2->flight_info);

        return abs($num1 - $num2) == 1;
    }
}

// Helper function to find consecutive flight number pair
if (!function_exists('findConsecutiveFlightPair')) {
    function findConsecutiveFlightPair($flight_number, $mapped_ids = [])
    {
        // Split flight_info by space
        $flight_parts = explode(' ', trim($flight_number->flight_info));

        if (count($flight_parts) < 2) {
            return null;
        }

        $airline_code = $flight_parts[0]; // PC
        $current_number = (int) $flight_parts[1]; // 1041

        // Create consecutive numbers
        $next_flight_info = $airline_code . ' ' . ($current_number + 1); // PC 1042
        $prev_flight_info = $airline_code . ' ' . ($current_number - 1); // PC 1040

        $possible_flights = [$next_flight_info, $prev_flight_info];

        // First try to find consecutive with opposite route
        foreach ($possible_flights as $possible_flight_info) {
            $consecutive_flight = FlightNumber::where('airline_id', $flight_number->airline_id)
                ->where('flight_info', $possible_flight_info)
                ->where('departure_airport_id', $flight_number->arrival_airport_id)
                ->where('arrival_airport_id', $flight_number->departure_airport_id)
                // ->where('is_valid', 0)
                ->whereNotIn('id', $mapped_ids)
                ->first();

            if ($consecutive_flight) {
                return $consecutive_flight;
            }
        }

        // If no opposite route found, try same route consecutive
        foreach ($possible_flights as $possible_flight_info) {
            $consecutive_flight = FlightNumber::where('airline_id', $flight_number->airline_id)
                ->where('flight_info', $possible_flight_info)
                // ->where('is_valid', 0)
                ->whereNotIn('id', $mapped_ids)
                ->first();

            if ($consecutive_flight) {
                return $consecutive_flight;
            }
        }

        return null;
    }
}

// Helper function to find aircraft-based pairing
if (!function_exists('findAircraftBasedPair')) {
    function findAircraftBasedPair($flight_number, $mapped_ids = [])
    {
        // Get recent flight with same flight number that has aircraft assigned
        $recent_flight = Flight::select('aircraft_id', 'departure_airport_id', 'arrival_airport_id')
            ->where('flight_datetime', '<', Carbon::now()->subDays(1))
            ->where('master_id', $flight_number->id)
            ->whereNotNull('aircraft_id')
            ->where('aircraft_id', '<>', 0)
            ->first();

        if (!$recent_flight) {
            return null;
        }

        // Find return flight with same aircraft
        $return_flight = Flight::with('flightNumber')
            ->where('flight_datetime', '<', Carbon::now()->subDays(1))
            ->where('master_id', '<>', $flight_number->id)
            ->where('aircraft_id', $recent_flight->aircraft_id)
            ->where('departure_airport_id', $recent_flight->arrival_airport_id)
            ->where('arrival_airport_id', $recent_flight->departure_airport_id)
            ->first();

        if (
            $return_flight && $return_flight->flightNumber &&
            !in_array($return_flight->flightNumber->id, $mapped_ids)
        ) {
            return $return_flight->flightNumber;
        }

        return null;
    }
}

if (!function_exists('flightSequenceByFlightNumber')) {
    function flightSequenceByFlightNumber($date)
    {
        $parseDate = Carbon::parse($date);
        $startDate = $parseDate->copy()->startOfDay()->subDay(1);
        $endDate = $parseDate->copy()->endOfDay()->addDays(1);

        //Wrong flight_datetime update
        DB::statement("
            UPDATE flights
            SET 
                flight_datetime = CONCAT(DATE(scheduled_departure_time), ' ', TIME(flight_datetime)),
                flight_day = DAY(scheduled_departure_time)
            WHERE DATE(scheduled_departure_time) != DATE(flight_datetime)
        ");

        DB::statement("
            DELETE fs
            FROM flight_sequences fs
            JOIN (
                SELECT flight_id, MAX(id) AS keep_id
                FROM flight_sequences
                GROUP BY flight_id
            ) t ON fs.flight_id = t.flight_id
            WHERE fs.id != t.keep_id
        ");
        //Wrong flight_datetime update

        /**********************************
            Delete Duplicate Flights Begin
         ***********************************/
        /*$duplicateFlights = DB::table('flights')
            ->select(
                'flight_info',
                'flight_datetime',
                'departure_airport_id',
                'arrival_airport_id',
                'airline_id',
                DB::raw('GROUP_CONCAT(id) as duplicate_ids'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(
                'flight_info',
                'flight_datetime',
                'departure_airport_id',
                'arrival_airport_id',
                'airline_id'
            )
            ->having('total', '>', 1)
            ->get();
        if (count($duplicateFlights) > 0) {
            foreach ($duplicateFlights as $key => $duplicateFlight) {
                // dd($duplicateFlight);
                $ids = explode(",", $duplicateFlight->duplicate_ids);
                array_shift($ids);
                if (count($ids)) {
                    foreach ($ids as $key => $id) {
                        \App\Models\Admin\CrawlerHistory::where('flight_id', $id)->delete();
                        \App\Models\Admin\FlightDataApiResponse::where('flight_id', $id)->delete();
                        \App\Models\Admin\FlightSequences::where('flight_id', $id)->delete();
                        $messages = \App\Models\Admin\Messages::where('flight_id', $id)->get();
                        if (isset($messages) && count($messages) > 0) {
                            foreach ($messages as $key => $message) {
                                \App\Models\Admin\IMAPMsgs::where('id', $message->message_id)->delete();
                                $message->delete();
                            }
                        }
                        Flight::where('id', $id)->forceDelete();
                    }
                }
            }
        }*/
        /*******************************
            Delete Duplicate Flights End
         *******************************/

        $airlines = Flight::select('airline_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            // ->where('airline_id',99)
            ->distinct()
            ->pluck('airline_id');

        /*$h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();*/
        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();
        });

        /*******************************
            Delete non handling flights
         *******************************/
        /*$flights = Flight::whereNotNull('departure_airport_id')
            ->where('departure_airport_id', '!=', '')
            ->where('departure_airport_id', '!=', 0)
            ->whereNotIn('departure_airport_id', $h_airports)
            ->whereNotNull('arrival_airport_id')
            ->where('arrival_airport_id', '!=', '')
            ->where('arrival_airport_id', '!=', 0)
            ->whereNotIn('arrival_airport_id', $h_airports)
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->get();

        if ($flights->isNotEmpty()) {
            $flightIds = $flights->pluck('id')->toArray();

            \App\Models\Admin\CrawlerHistory::whereIn('flight_id', $flightIds)->delete();
            \App\Models\Admin\FlightDataApiResponse::whereIn('flight_id', $flightIds)->delete();
            \App\Models\Admin\FlightSequences::whereIn('flight_id', $flightIds)->delete();

            $messages = \App\Models\Admin\Messages::whereIn('flight_id', $flightIds)->get();

            if ($messages->isNotEmpty()) {
                $imapMsgIds = $messages->pluck('message_id')->unique()->toArray();
                \App\Models\Admin\IMAPMsgs::whereIn('id', $imapMsgIds)->delete();
                \App\Models\Admin\Messages::whereIn('id', $messages->pluck('id'))->delete();
            }

            Flight::whereIn('id', $flightIds)->forceDelete();
        }*/
        /*******************************
            Delete non handling flights
         *******************************/


        if ($airlines->isEmpty()) {
            return; // Early return if no airlines
        }

        $records = [];
        foreach ($airlines as $airlineId) {
            $row = 0;

            // Get all flights for this airline once
            $flights = Flight::select(
                'id',
                'airline_id',
                'master_id',
                'flight_day',
                'flight_datetime',
                'flight_info',
                'scheduled_departure_time',
                'scheduled_arrival_time',
                'departure_airport_id',
                'arrival_airport_id',
                'aircraft_id',
                'aircraft_type_id',
                'created_at'
            )
                ->with('flightNumber')
                ->where('airline_id', $airlineId)
                ->where('status', '<>', 'Removed')
                ->whereBetween('flight_datetime', [$startDate, $endDate])
                ->where(function ($query) use ($h_airports) {
                    $query->whereIn('departure_airport_id', $h_airports)
                        ->orWhereIn('arrival_airport_id', $h_airports)
                        ->orWhere("status", "Diverted");
                })
                ->orderBy('scheduled_departure_time', 'ASC')
                ->orderBy('flight_info', 'ASC')
                ->get();

            if ($flights->isEmpty()) {
                continue; // Skip if no flights for this airline
            }

            foreach ($flights as $i => $flight) {
                if (array_key_exists($flight->id, $records)) {
                    continue;
                }

                ++$row;
                $col = 1;
                $flight->row = $row;
                $flight->col = $col;
                $flight->paired_id = null;
                $p = $flight;
                $records[$flight->id] = $flight;

                for ($j = $i + 1; $j < count($flights); $j++) {
                    $nextFlight = $flights[$j];

                    if (array_key_exists($nextFlight->id, $records)) {
                        continue;
                    }


                    // CASE 1: Day pairing lock (Highest Priority)
                    $pairing_date = Carbon::parse($p->scheduled_departure_time)->format('Y-m-d');
                    $fdp = \App\Models\Admin\FlightDayPairing::where('flight_id', $p->id)
                        ->whereDate('pairing_date', $pairing_date)
                        ->orderBy('id', 'DESC')
                        ->first();

                    if (!empty($fdp)) {
                        $pairing_flight = Flight::select(
                            'id',
                            'airline_id',
                            'master_id',
                            'flight_day',
                            'flight_datetime',
                            'flight_info',
                            'scheduled_departure_time',
                            'scheduled_arrival_time',
                            'departure_airport_id',
                            'arrival_airport_id',
                            'aircraft_id',
                            'aircraft_type_id',
                            'created_at'
                        )->find($fdp->pairing_flight_id);

                        if ($pairing_flight) {
                            $pairing_flight->row = $row;
                            ++$col;
                            $pairing_flight->col = $col;
                            $pairing_flight->paired_id = ($fdp->type == "Pair") ? $p->id : null;
                            $records[$pairing_flight->id] = $pairing_flight;
                            $p = $pairing_flight;
                            continue; // Move to next iteration after day pairing
                        }
                    }


                    // Time validation for all other cases
                    if ($nextFlight->scheduled_departure_time <= $p->scheduled_arrival_time) {
                        // CASE 2 REVISE: Aircraft registration lock (Priority when both have aircraft)
                        if (
                            ($nextFlight->aircraft_id > 0)
                            && ($p->aircraft_id > 0)
                            && ($nextFlight->aircraft_id == $p->aircraft_id)
                        ) {

                            // echo 'CAST2-2 '.'ID: '.$p->id.' = '.$p->flight_info.'==='.$p->flight_datetime.'== ID'.$nextFlight->id.'='.$p->flight_datetime.'=='.$nextFlight->flight_info.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                            // $pairCount++; // Increment pair counter
                        }
                        continue;
                    }

                    $paired = false; // Track if pairing happened

                    // CASE 2: Aircraft registration lock (Priority when both have aircraft)
                    if (
                        ($nextFlight->aircraft_id > 0)
                        && ($p->aircraft_id > 0)
                        && ($nextFlight->aircraft_id == $p->aircraft_id)
                    ) {

                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST2 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // CASE 3: Flight Number pairing (Fallback for aircraft flights OR primary for non-aircraft)
                    if (
                        !$paired
                        && !empty($p->flightNumber)
                        && !empty($nextFlight->flightNumber)
                        && ($p->flightNumber->id == $nextFlight->flightNumber->paired_id
                            || $p->flightNumber->paired_id == $nextFlight->flightNumber->id)
                    ) {

                        // Check minimum turnaround time
                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST3 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // CASE 4: Sequential airport connection (Final fallback)
                    if (
                        !$paired
                        && ($nextFlight->departure_airport_id == $p->arrival_airport_id)
                        && ($nextFlight->arrival_airport_id == $p->departure_airport_id)
                        && in_array($p->arrival_airport_id, $h_airports)
                        && in_array($nextFlight->departure_airport_id, $h_airports)
                    ) {

                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST4 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // Continue to next flight if pairing happened
                    if ($paired) {
                        continue;
                    }
                }
            }
        }

        // Database operations with better error handling
        if (empty($records)) {
            return; // No records to process
        }

        DB::beginTransaction();
        try {
            // Get existing flights in one query
            $flightIds = array_keys($records);
            $existingFlights = FlightSequences::whereIn('flight_id', $flightIds)
                ->pluck('flight_id')
                ->toArray();

            $updateData = [];
            $insertData = [];

            foreach ($records as $flight) {
                $flight_date = Carbon::parse($flight->scheduled_departure_time)->format('Y-m-d');

                $flightData = [
                    'flight_id' => $flight->id,
                    'paired_id' => $flight->paired_id ?? null,
                    'airline_id' => $flight->airline_id,
                    'flight_date' => $flight_date,
                    'flight_day' => $flight->flight_day,
                    'flight_info' => $flight->flight_info,
                    'scheduled_departure_time' => $flight->scheduled_departure_time,
                    'scheduled_arrival_time' => $flight->scheduled_arrival_time,
                    'arrival_airport_id' => $flight->arrival_airport_id,
                    'departure_airport_id' => $flight->departure_airport_id,
                    'aircraft_type_id' => $flight->aircraft_type_id,
                    'aircraft_id' => $flight->aircraft_id,
                    'row' => $flight->row,
                    'column' => $flight->col,
                    'updated_at' => now(),
                ];

                if (in_array($flight->id, $existingFlights)) {
                    $updateData[] = $flightData;
                } else {
                    $flightData['created_at'] = now();
                    $insertData[] = $flightData;
                }
            }

            // Bulk operations
            if (!empty($insertData)) {
                FlightSequences::insert($insertData);
            }

            if (!empty($updateData)) {
                foreach ($updateData as $item) {
                    FlightSequences::where('flight_id', $item['flight_id'])->update(
                        collect($item)->except('flight_id')->toArray()
                    );
                }
            }
            spacesNew($startDate, $endDate);

            /*DB::statement("
                DELETE FROM flight_sequences
                WHERE id NOT IN (
                    SELECT MAX(id)
                    FROM (
                        SELECT id
                        FROM flight_sequences
                        WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                    ) AS fs
                    GROUP BY flight_id
                )
                AND flight_id IN (
                    SELECT flight_id
                    FROM (
                        SELECT flight_id
                        FROM flight_sequences
                        WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                        GROUP BY flight_id
                        HAVING COUNT(*) > 1
                    ) AS duplicates
                )
                AND flight_date BETWEEN '$startDate' AND '$endDate'
            ");*/

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Flight Sequence Error: ' . $e->getMessage());
            throw $e;
        }
    }
}

if (!function_exists('spacesNew')) {
    function spacesNew($startDate, $endDate)
    {
        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $airlines = FlightSequences::whereBetween('flight_date', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        if ($airlines->isNotEmpty()) {
            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;
                foreach ($h_airports as $h_airport) {
                    $flights = FlightSequences::where('airline_id', $airlineId)
                        ->whereBetween('flight_date', [$startDate, $endDate])
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderByRaw('CAST(SUBSTRING(flight_info, 3) AS UNSIGNED)')
                        ->get();

                    if (count($flights) > 0) {

                        foreach ($flights as $i => $flight) {
                            if (array_key_exists($flight->id, $records)) {
                                continue;
                            }

                            ++$row;
                            $col = 1;
                            $flight->row = $row;
                            $flight->column = $col;
                            $p = $flight;
                            $records[$flight->id] = $flight;
                            for ($j = $i + 1; $j < count($flights); $j++) {
                                $nextFlight = $flights[$j];
                                if (array_key_exists($nextFlight->id, $records)) {
                                    continue;
                                }

                                if (
                                    $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time
                                    && $nextFlight->departure_airport_id == $p->arrival_airport_id
                                ) {
                                    $filteredRecord = $flights->firstWhere('paired_id', $p->flight_id);
                                    if (!empty($filteredRecord)) {
                                        ++$col;
                                        $filteredRecord->row = $row;
                                        $filteredRecord->column = $col;
                                        $records[$filteredRecord->id] = $filteredRecord;
                                        $p = $filteredRecord;
                                    } else {

                                        ++$col;
                                        $records[$nextFlight->id] = $nextFlight;
                                        $records[$nextFlight->id]->row = $row;
                                        $records[$nextFlight->id]->column = $col;
                                        $p = $nextFlight;

                                        $filteredRecord = $flights->firstWhere('paired_id', $p->flight_id);
                                        if (!empty($filteredRecord)) {
                                            ++$col;
                                            $filteredRecord->row = $row;
                                            $filteredRecord->column = $col;
                                            $records[$filteredRecord->id] = $filteredRecord;
                                            $p = $filteredRecord;
                                        }
                                    }
                                } else if (
                                    $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time
                                    && !in_array($p->arrival_airport_id, $h_airports)
                                    && !in_array($nextFlight->departure_airport_id, $h_airports)
                                ) {
                                    $filteredRecord = $flights->firstWhere('paired_id', $p->flight_id);
                                    if (!empty($filteredRecord)) {
                                        ++$col;
                                        $filteredRecord->row = $row;
                                        $filteredRecord->column = $col;
                                        $records[$filteredRecord->id] = $filteredRecord;
                                        $p = $filteredRecord;
                                    }
                                    // else {
                                    //     ++$col;
                                    //     $records[$nextFlight->id] = $nextFlight;
                                    //     $records[$nextFlight->id]->row = $row;
                                    //     $records[$nextFlight->id]->column = $col;
                                    //     $p = $nextFlight;

                                    //     $filteredRecord = $flights->firstWhere('paired_id', $p->flight_id);
                                    //     if (!empty($filteredRecord)) {
                                    //         ++$col;
                                    //         $filteredRecord->row = $row;
                                    //         $filteredRecord->column = $col;
                                    //         $records[$filteredRecord->id] = $filteredRecord;
                                    //         $p = $filteredRecord;
                                    //     }
                                    // }
                                }
                            }
                        }
                    }
                }
            }

            if (!empty($records)) {
                $bulkUpdateData = [];
                foreach ($records as $flight) {
                    $bulkUpdateData[] = [
                        'id' => $flight->id,
                        'row' => $flight->row,
                        'column' => $flight->column,
                    ];
                }
                FlightSequences::upsert($bulkUpdateData, ['id'], ['row', 'column']);
            }
        }
    }
}

if (!function_exists('futureFlightSequenceByFlightNumber')) {
    function futureFlightSequenceByFlightNumber($startDate, $endDate)
    {
        set_time_limit(500);
        // $last_date_flight = Flight::select("flight_datetime")->orderBy('flight_datetime', 'DESC')->first();
        // $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
        // $endDate = Carbon::parse($last_date_flight->flight_datetime)->format('Y-m-d');

        //Wrong flight_datetime update
        /*DB::statement("
            UPDATE flights
            SET 
                flight_datetime = CONCAT(DATE(scheduled_departure_time), ' ', TIME(flight_datetime)),
                flight_day = DAY(scheduled_departure_time)
            WHERE DATE(scheduled_departure_time) != DATE(flight_datetime)
        ");*/
        //Wrong flight_datetime update

        /**********************************
            Delete Duplicate Flights Begin
         ***********************************/
        /*$duplicateFlights = DB::table('flights')
            ->select(
                'flight_info',
                'flight_datetime',
                'departure_airport_id',
                'arrival_airport_id',
                'airline_id',
                DB::raw('GROUP_CONCAT(id) as duplicate_ids'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(
                'flight_info',
                'flight_datetime',
                'departure_airport_id',
                'arrival_airport_id',
                'airline_id'
            )
            ->having('total', '>', 1)
            ->get();
        if (count($duplicateFlights) > 0) {
            foreach ($duplicateFlights as $key => $duplicateFlight) {
                // dd($duplicateFlight);
                $ids = explode(",", $duplicateFlight->duplicate_ids);
                array_shift($ids);
                if (count($ids)) {
                    foreach ($ids as $key => $id) {
                        \App\Models\Admin\CrawlerHistory::where('flight_id', $id)->delete();
                        \App\Models\Admin\FlightDataApiResponse::where('flight_id', $id)->delete();
                        \App\Models\Admin\FlightSequences::where('flight_id', $id)->delete();
                        $messages = \App\Models\Admin\Messages::where('flight_id', $id)->get();
                        if (isset($messages) && count($messages) > 0) {
                            foreach ($messages as $key => $message) {
                                \App\Models\Admin\IMAPMsgs::where('id', $message->message_id)->delete();
                                $message->delete();
                            }
                        }
                        Flight::where('id', $id)->forceDelete();
                    }
                }
            }
        }*/
        /*******************************
            Delete Duplicate Flights End
         *******************************/

        $airlines = Flight::select('airline_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();
        });

        if ($airlines->isEmpty()) {
            return; // Early return if no airlines
        }

        $records = [];
        foreach ($airlines as $airlineId) {
            $row = 0;

            // Get all flights for this airline once
            $flights = Flight::select(
                'id',
                'airline_id',
                'master_id',
                'flight_day',
                'flight_datetime',
                'flight_info',
                'scheduled_departure_time',
                'scheduled_arrival_time',
                'departure_airport_id',
                'arrival_airport_id',
                'aircraft_id',
                'aircraft_type_id',
                'created_at'
            )
                ->with('flightNumber')
                ->where('airline_id', $airlineId)
                ->where('status', '<>', 'Removed')
                ->whereBetween('flight_datetime', [$startDate, $endDate])
                ->where(function ($query) use ($h_airports) {
                    $query->whereIn('departure_airport_id', $h_airports)
                        ->orWhereIn('arrival_airport_id', $h_airports)
                        ->orWhere("status", "Diverted");
                })
                ->orderBy('scheduled_departure_time', 'ASC')
                ->orderBy('flight_info', 'ASC')
                ->get();

            if ($flights->isEmpty()) {
                continue; // Skip if no flights for this airline
            }

            foreach ($flights as $i => $flight) {
                if (array_key_exists($flight->id, $records)) {
                    continue;
                }

                ++$row;
                $col = 1;
                $flight->row = $row;
                $flight->col = $col;
                $flight->paired_id = null;
                $p = $flight;
                $records[$flight->id] = $flight;

                for ($j = $i + 1; $j < count($flights); $j++) {
                    $nextFlight = $flights[$j];

                    if (array_key_exists($nextFlight->id, $records)) {
                        continue;
                    }


                    // CASE 1: Day pairing lock (Highest Priority)
                    $pairing_date = Carbon::parse($p->scheduled_departure_time)->format('Y-m-d');
                    $fdp = \App\Models\Admin\FlightDayPairing::where('flight_id', $p->id)
                        ->whereDate('pairing_date', $pairing_date)
                        ->orderBy('id', 'DESC')
                        ->first();

                    if (!empty($fdp)) {
                        $pairing_flight = Flight::select(
                            'id',
                            'airline_id',
                            'master_id',
                            'flight_day',
                            'flight_datetime',
                            'flight_info',
                            'scheduled_departure_time',
                            'scheduled_arrival_time',
                            'departure_airport_id',
                            'arrival_airport_id',
                            'aircraft_id',
                            'aircraft_type_id',
                            'created_at'
                        )->find($fdp->pairing_flight_id);

                        if ($pairing_flight) {
                            $pairing_flight->row = $row;
                            ++$col;
                            $pairing_flight->col = $col;
                            $pairing_flight->paired_id = ($fdp->type == "Pair") ? $p->id : null;
                            $records[$pairing_flight->id] = $pairing_flight;
                            $p = $pairing_flight;
                            continue; // Move to next iteration after day pairing
                        }
                    }


                    // Time validation for all other cases
                    if ($nextFlight->scheduled_departure_time <= $p->scheduled_arrival_time) {
                        // CASE 2 REVISE: Aircraft registration lock (Priority when both have aircraft)
                        if (
                            ($nextFlight->aircraft_id > 0)
                            && ($p->aircraft_id > 0)
                            && ($nextFlight->aircraft_id == $p->aircraft_id)
                        ) {

                            // echo 'CAST2-2 '.'ID: '.$p->id.' = '.$p->flight_info.'==='.$p->flight_datetime.'== ID'.$nextFlight->id.'='.$p->flight_datetime.'=='.$nextFlight->flight_info.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                            // $pairCount++; // Increment pair counter
                        }
                        continue;
                    }

                    $paired = false; // Track if pairing happened

                    // CASE 2: Aircraft registration lock (Priority when both have aircraft)
                    if (
                        ($nextFlight->aircraft_id > 0)
                        && ($p->aircraft_id > 0)
                        && ($nextFlight->aircraft_id == $p->aircraft_id)
                    ) {

                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST2 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // CASE 3: Flight Number pairing (Fallback for aircraft flights OR primary for non-aircraft)
                    if (
                        !$paired
                        && !empty($p->flightNumber)
                        && !empty($nextFlight->flightNumber)
                        && ($p->flightNumber->id == $nextFlight->flightNumber->paired_id
                            || $p->flightNumber->paired_id == $nextFlight->flightNumber->id)
                    ) {

                        // Check minimum turnaround time
                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST3 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // CASE 4: Sequential airport connection (Final fallback)
                    if (
                        !$paired
                        && ($nextFlight->departure_airport_id == $p->arrival_airport_id)
                        && ($nextFlight->arrival_airport_id == $p->departure_airport_id)
                        && in_array($p->arrival_airport_id, $h_airports)
                        && in_array($nextFlight->departure_airport_id, $h_airports)
                    ) {

                        $timeDiff = Carbon::parse($p->scheduled_arrival_time)
                            ->diffInHours(Carbon::parse($nextFlight->scheduled_departure_time), false);

                        if ($timeDiff < 12) {
                            // echo 'CAST4 '.'ID: '.$p->id.' = '.$p->flight_info.'=='.$p->flight_datetime.' == ID: '.$nextFlight->id.'='.$nextFlight->flight_info.'=='.$nextFlight->flight_datetime.'=='.$timeDiff.'<br>';

                            $records[$nextFlight->id] = $nextFlight;
                            $records[$nextFlight->id]->paired_id = $p->id;
                            $nextFlight->row = $row;
                            ++$col;
                            $nextFlight->col = $col;
                            $p = $nextFlight;
                            $paired = true;
                        }
                    }

                    // Continue to next flight if pairing happened
                    if ($paired) {
                        continue;
                    }
                }
            }
        }

        // Database operations with better error handling
        if (empty($records)) {
            return; // No records to process
        }

        DB::beginTransaction();
        try {
            // Get existing flights in one query
            $flightIds = array_keys($records);
            $existingFlights = FlightSequences::whereIn('flight_id', $flightIds)
                ->pluck('flight_id')
                ->toArray();

            $updateData = [];
            $insertData = [];

            foreach ($records as $flight) {
                $flight_date = Carbon::parse($flight->scheduled_departure_time)->format('Y-m-d');

                $flightData = [
                    'flight_id' => $flight->id,
                    'paired_id' => $flight->paired_id ?? null,
                    'airline_id' => $flight->airline_id,
                    'flight_date' => $flight_date,
                    'flight_day' => $flight->flight_day,
                    'flight_info' => $flight->flight_info,
                    'scheduled_departure_time' => $flight->scheduled_departure_time,
                    'scheduled_arrival_time' => $flight->scheduled_arrival_time,
                    'arrival_airport_id' => $flight->arrival_airport_id,
                    'departure_airport_id' => $flight->departure_airport_id,
                    'aircraft_type_id' => $flight->aircraft_type_id,
                    'aircraft_id' => $flight->aircraft_id,
                    'row' => $flight->row,
                    'column' => $flight->col,
                    'updated_at' => now(),
                ];

                if (in_array($flight->id, $existingFlights)) {
                    $updateData[] = $flightData;
                } else {
                    $flightData['created_at'] = now();
                    $insertData[] = $flightData;
                }
            }

            // Bulk operations
            if (!empty($insertData)) {
                FlightSequences::insert($insertData);
            }

            if (!empty($updateData)) {
                foreach ($updateData as $item) {
                    FlightSequences::where('flight_id', $item['flight_id'])->update(
                        collect($item)->except('flight_id')->toArray()
                    );
                }
            }

            spacesNew($startDate, $endDate);

            /*DB::statement("
                DELETE FROM flight_sequences
                WHERE id NOT IN (
                    SELECT MAX(id)
                    FROM (
                        SELECT id
                        FROM flight_sequences
                        WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                    ) AS fs
                    GROUP BY flight_id
                )
                AND flight_id IN (
                    SELECT flight_id
                    FROM (
                        SELECT flight_id
                        FROM flight_sequences
                        WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                        GROUP BY flight_id
                        HAVING COUNT(*) > 1
                    ) AS duplicates
                )
                AND flight_date BETWEEN '$startDate' AND '$endDate'
            ");*/

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Flight Sequence Error: ' . $e->getMessage());
            throw $e;
        }
    }
}

/*if (!function_exists('spacesNew')) {
    function spacesNew($startDate, $endDate)
    {
        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $airlines = FlightSequences::whereBetween('flight_date', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        if ($airlines->isNotEmpty()) {
            $records = [];

            foreach ($airlines as $airlineId) {
                $row = 0;

                foreach ($h_airports as $h_airport) {
                    $flights = FlightSequences::where('airline_id', $airlineId)
                        ->whereBetween('flight_date', [$startDate, $endDate])
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                  ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->get();

                    if (count($flights) > 0) {
                        $processedFlights = []; // Track processed flights to avoid duplicates

                        foreach ($flights as $i => $flight) {
                            // Skip if already processed
                            if (in_array($flight->id, $processedFlights)) {
                                continue;
                            }

                            ++$row;
                            $col = 1;

                            // Create flight pairs array to maintain pairing
                            $currentPair = [];

                            // Process current flight
                            $flight->row = $row;
                            $flight->column = $col;
                            $records[$flight->id] = $flight;
                            $processedFlights[] = $flight->id;
                            $currentPair[] = $flight;

                            // Check if this flight has a pair and process it immediately
                            if ($flight->paired_id == null) {
                                $pairedFlight = $flights->firstWhere('paired_id', $flight->flight_id);
                                if ($pairedFlight && !in_array($pairedFlight->id, $processedFlights)) {
                                    ++$col;
                                    $pairedFlight->row = $row;
                                    $pairedFlight->column = $col;
                                    $records[$pairedFlight->id] = $pairedFlight;
                                    $processedFlights[] = $pairedFlight->id;
                                    $currentPair[] = $pairedFlight;
                                }
                            }

                            // Use the last flight in the pair as reference for timing
                            $lastFlightInPair = end($currentPair);

                            // Look for next flight that can fit after current pair
                            for ($j = $i + 1; $j < count($flights); $j++) {
                                $nextFlight = $flights[$j];

                                // Skip if already processed
                                if (in_array($nextFlight->id, $processedFlights)) {
                                    continue;
                                }

                                // Check if next flight can be scheduled after the last flight in current pair
                                if ($nextFlight->scheduled_departure_time > $lastFlightInPair->scheduled_arrival_time) {

                                    // Create next pair
                                    $nextPair = [];

                                    ++$col;
                                    $nextFlight->row = $row;
                                    $nextFlight->column = $col;
                                    $records[$nextFlight->id] = $nextFlight;
                                    $processedFlights[] = $nextFlight->id;
                                    $nextPair[] = $nextFlight;

                                    // Check if this next flight has a pair
                                    if ($nextFlight->paired_id == null) {
                                        $nextPairedFlight = $flights->firstWhere('paired_id', $nextFlight->flight_id);
                                        if ($nextPairedFlight && !in_array($nextPairedFlight->id, $processedFlights)) {
                                            ++$col;
                                            $nextPairedFlight->row = $row;
                                            $nextPairedFlight->column = $col;
                                            $records[$nextPairedFlight->id] = $nextPairedFlight;
                                            $processedFlights[] = $nextPairedFlight->id;
                                            $nextPair[] = $nextPairedFlight;
                                        }
                                    }

                                    // Update reference to last flight in the new pair
                                    $lastFlightInPair = end($nextPair);

                                    // Only break if we want to limit pairs per row
                                    // Remove this break if you want unlimited pairs per row
                                    // break;
                                }
                            }
                        }
                    }
                }
            }

            // Bulk update all records at once
            if (!empty($records)) {
                $bulkUpdateData = [];
                foreach ($records as $flight) {
                    $bulkUpdateData[] = [
                        'id' => $flight->id,
                        'row' => $flight->row,
                        'column' => $flight->column,
                    ];
                }
                FlightSequences::upsert($bulkUpdateData, ['id'], ['row', 'column']);

                DB::statement("
                    UPDATE flight_sequences AS child
                    JOIN flight_sequences AS parent ON child.paired_id = parent.flight_id
                    SET 
                        child.row = parent.row,
                        child.column = parent.column + 1
                    WHERE 
                        parent.paired_id IS NULL 
                        AND child.paired_id IS NOT NULL
                ");
            }
        }
    }
}*/

/*if (!function_exists('spacesNew')) {
    function spacesNew($startDate, $endDate)
    {
        $h_airports = Airport::where('handling_airport', 1)
            // ->where('id',342)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();

        $airlines = FlightSequences::select('airline_id')
            ->whereBetween('flight_date', [$startDate, $endDate])
            // ->where('airline_id',49)
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        if (isset($airlines) && count($airlines) > 0) {
            $records = [];
            foreach ($airlines as $airlineId) {
                foreach ($h_airports as $h_airport) {
                    $flights = FlightSequences::where('airline_id', $airlineId)
                        ->whereBetween('flight_date', [$startDate, $endDate])
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderByRaw('CAST(SUBSTRING(flight_info, 3) AS UNSIGNED)')
                        ->orderBy('row')
                        ->orderBy('column')
                        ->get();

                    $row = 1; // Initialize the row number.
                    $col = 1; // Initialize the column number.
                    foreach ($flights as $i => $flight) {
                        if (isset($records[$flight->id])) {
                            continue; // Skip if the flight is already processed.
                        }

                        // Check if the flight fits in the current row.
                        $canFitInCurrentRow = true;
                        foreach ($records as $existingFlight) {
                            if ($existingFlight->row == $row && (
                                $flight->scheduled_departure_time <= $existingFlight->scheduled_arrival_time ||
                                $flight->aircraft_id != $existingFlight->aircraft_id
                            )) {
                                $canFitInCurrentRow = false;
                                break;
                            }
                        }

                        if (!$canFitInCurrentRow) {
                            ++$row; // Move to the next row if it can't fit.
                            $col = 1; // Reset the column for the new row.
                        }

                        $flight->row = $row;
                        $flight->column = $col++;
                        $records[$flight->id] = $flight;

                        // Handle pairing logic.
                        $p = $flight;
                        for ($j = $i + 1; $j < count($flights); $j++) {
                            // $filteredRecord = $flights->firstWhere('paired_id', $p->flight_id);
                            // if (!empty($filteredRecord) && !isset($records[$filteredRecord->id])) {
                            //     $filteredRecord->row = $row;
                            //     $filteredRecord->column = $col++;
                            //     $records[$filteredRecord->id] = $filteredRecord;
                            //     $p = $filteredRecord;
                            // }
                            // else {
                                $nextFlight = $flights[$j];
                                if (isset($records[$nextFlight->id])) {
                                    continue;
                                }

                                if (
                                    $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $nextFlight->aircraft_id > 0
                                    && $p->aircraft_id > 0
                                    && ($nextFlight->aircraft_id == $p->aircraft_id ||
                                     $nextFlight->departure_airport_id == $p->arrival_airport_id)
                                ) {
                                    $nextFlight->row = $row;
                                    $nextFlight->column = $col++;
                                    $records[$nextFlight->id] = $nextFlight;
                                    $p = $nextFlight;

                                    // Check for a paired flight and adjust.
                                    $filteredRecord = $flights->firstWhere('paired_id', $nextFlight->flight_id);
                                    if (!empty($filteredRecord) && !isset($records[$filteredRecord->id])) {
                                        $filteredRecord->row = $row;
                                        $filteredRecord->column = $col++;
                                        $records[$filteredRecord->id] = $filteredRecord;
                                        $p = $filteredRecord;
                                    }
                                } elseif (
                                    $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $nextFlight->aircraft_id == 0
                                    && $p->aircraft_id == 0
                                    && $nextFlight->departure_airport_id == $p->arrival_airport_id
                                ) {
                                    $nextFlight->row = $row;
                                    $nextFlight->column = $col++;
                                    $records[$nextFlight->id] = $nextFlight;
                                    $p = $nextFlight;

                                    // Check for a paired flight and adjust.
                                    $filteredRecord = $flights->firstWhere('paired_id', $nextFlight->flight_id);
                                    if (!empty($filteredRecord) && !isset($records[$filteredRecord->id])) {
                                        $filteredRecord->row = $row;
                                        $filteredRecord->column = $col++;
                                        $records[$filteredRecord->id] = $filteredRecord;
                                        $p = $filteredRecord;
                                    }
                                }
                            // }

                        }
                    }
                }
            }

            // Update the database with the new row and column data.
            foreach ($records as $key => $flight) {
                FlightSequences::where('id', $flight->id)->update([
                    'row' => $flight->row,
                    'column' => $flight->column
                ]);
                echo $flight->flight_date . '.....' . $flight->flight_info . '.....' . $flight->row . '.....' . $flight->column;
                echo "<br>";
            }
        }
    }
}*/

/*if (!function_exists('futureFlightSequenceByFlightNumber')) {
    function futureFlightSequenceByFlightNumber()
    {
        // dd($last_date_flight);
        set_time_limit(500);
        $last_date_flight = Flight::select("flight_datetime")->orderBy('flight_datetime', 'DESC')->first();
        // \App\Models\Admin\SequenceFlag::where('id', 1)->update(['sequence_flag' => 0]);
        $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
        $endDate = Carbon::parse($last_date_flight->flight_datetime)->format('Y-m-d');
        // $endDate = Carbon::now()->addDays(2 + 30)->format('Y-m-d');



        $airlines = Flight::select('airline_id')
            ->whereBetween('flight_datetime', [$startDate, $endDate])
            ->whereNotNull('airline_id')
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Airport::where('handling_airport', 1)
            ->orderBy('iata_code', 'ASC')
            ->pluck('id')
            ->toArray();
        if ($airlines->isNotEmpty()) {

            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;
                foreach ($h_airports as $key => $h_airport) {

                    $flights = Flight::select(
                        'id',
                        'airline_id',
                        'master_id',
                        'flight_day',
                        'flight_datetime',
                        'flight_info',
                        'scheduled_departure_time',
                        'scheduled_arrival_time',
                        'departure_airport_id',
                        'arrival_airport_id',
                        'aircraft_id',
                        'aircraft_type_id',
                        'created_at'
                    )
                        ->with('flightNumber')
                        ->where('airline_id', $airlineId)
                        // ->where('status', 'Active')
                        ->where('status', '<>', 'Removed')
                        ->whereBetween('flight_datetime', [$startDate, $endDate])

                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderByRaw('CAST(SUBSTRING(flight_info, 3) AS UNSIGNED)')
                        ->get();

                    $p = [];
                    if (isset($flights) && count($flights) > 0) {

                        foreach ($flights as $i => $flight) {
                            if (array_key_exists($flight->id, $records)) {
                                continue;
                            }

                            ++$row;
                            $col = 1;
                            $flight->row = $row;
                            $flight->col = $col;
                            $flight->paired_id = null;
                            $p = $flight;
                            $records[$flight->id] = $flight;

                            for ($j = $i + 1; $j < count($flights); $j++) {
                                $nextFlight = $flights[$j];

                                if (array_key_exists($nextFlight->id, $records)) {
                                    continue;
                                }
                                if (
                                    ($nextFlight->scheduled_departure_time > $p->scheduled_arrival_time)
                                    && ($nextFlight->aircraft_id > 0)
                                    && ($p->aircraft_id > 0)
                                    && ($nextFlight->aircraft_id == $p->aircraft_id)
                                    && !array_key_exists($nextFlight->id, $records)
                                ) {
                                    $records[$nextFlight->id] = $nextFlight;
                                    $records[$nextFlight->id]->paired_id = $p->id;

                                    $nextFlight->row = $row;
                                    ++$col;
                                    $nextFlight->col = $col;

                                    $p = $nextFlight;
                                } else if (
                                    ($nextFlight->scheduled_departure_time > $p->scheduled_arrival_time)
                                    && (($nextFlight->aircraft_id > 0 && $p->aircraft_id == 0) || ($p->aircraft_id > 0 && $nextFlight->aircraft_id == 0))
                                    && !array_key_exists($nextFlight->id, $records)
                                ) {
                                    if (!empty($p->flightNumber) && $p->flightNumber->paired_id == null) {
                                        $fn = FlightNumber::select('id', 'flight_info')->where('paired_id', $p->master_id)->first();
                                        if (!empty($fn)) {
                                            $pairedFlight = $flights
                                                ->filter(function ($flight) use ($fn, $p) {
                                                    return $flight->master_id === $fn->id
                                                        && $flight->scheduled_departure_time > $p->scheduled_arrival_time;
                                                })
                                                ->first();
                                            if (!empty($pairedFlight) && !array_key_exists($nextFlight->id, $records)) {
                                                $records[$pairedFlight->id] = $pairedFlight;
                                                $records[$pairedFlight->id]->paired_id = $p->id;

                                                $pairedFlight->row = $row;
                                                ++$col;
                                                $pairedFlight->col = $col;

                                                $p = $pairedFlight;
                                            } else if (
                                                $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                                $nextFlight->departure_airport_id == $p->arrival_airport_id
                                                && $nextFlight->arrival_airport_id == $p->departure_airport_id
                                                && !array_key_exists($nextFlight->id, $records)
                                            ) {

                                                $records[$nextFlight->id] = $nextFlight;
                                                if (
                                                    ($p->arrival_airport_id == $nextFlight->departure_airport_id)
                                                    && (in_array($p->arrival_airport_id, $h_airports) && in_array($nextFlight->departure_airport_id, $h_airports))
                                                ) {
                                                    $records[$nextFlight->id]->paired_id = $p->id;
                                                } else {
                                                    $records[$nextFlight->id]->paired_id = null;
                                                }
                                                $nextFlight->row = $row;
                                                ++$col;
                                                $nextFlight->col = $col;
                                                $p = $nextFlight;
                                                // break;
                                            }
                                        }
                                    } else if (
                                        $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                        $nextFlight->departure_airport_id == $p->arrival_airport_id
                                        && $nextFlight->arrival_airport_id == $p->departure_airport_id
                                        && !array_key_exists($nextFlight->id, $records)
                                    ) {
                                        $records[$nextFlight->id] = $nextFlight;
                                        if (
                                            ($p->arrival_airport_id == $nextFlight->departure_airport_id)
                                            && (in_array($p->arrival_airport_id, $h_airports) && in_array($nextFlight->departure_airport_id, $h_airports))
                                        ) {
                                            $records[$nextFlight->id]->paired_id = $p->id;
                                        } else {
                                            $records[$nextFlight->id]->paired_id = null;
                                        }
                                        $nextFlight->row = $row;
                                        ++$col;
                                        $nextFlight->col = $col;
                                        $p = $nextFlight;
                                    }
                                } else if (
                                    ($nextFlight->scheduled_departure_time > $p->scheduled_arrival_time)
                                    && $nextFlight->aircraft_id == 0
                                    && $p->aircraft_id == 0
                                    && !array_key_exists($nextFlight->id, $records)
                                ) {
                                    if (!empty($p->flightNumber) && $p->flightNumber->paired_id == null) {
                                        $fn = FlightNumber::select('id', 'flight_info')->where('paired_id', $p->master_id)->first();

                                        if (!empty($fn)) {
                                            $pairedFlight = $flights
                                                ->filter(function ($flight) use ($fn, $p) {
                                                    return $flight->master_id === $fn->id
                                                        && $flight->scheduled_departure_time > $p->scheduled_arrival_time;
                                                })
                                                ->first();
                                            if (!empty($pairedFlight) && !array_key_exists($nextFlight->id, $records)) {
                                                $records[$pairedFlight->id] = $pairedFlight;
                                                $records[$pairedFlight->id]->paired_id = $p->id;

                                                $pairedFlight->row = $row;
                                                ++$col;
                                                $pairedFlight->col = $col;
                                                $p = $pairedFlight;
                                            } else if (
                                                $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                                $nextFlight->departure_airport_id == $p->arrival_airport_id
                                                && $nextFlight->arrival_airport_id == $p->departure_airport_id
                                                && !array_key_exists($nextFlight->id, $records)
                                            ) {

                                                $records[$nextFlight->id] = $nextFlight;
                                                if (
                                                    ($p->arrival_airport_id == $nextFlight->departure_airport_id)
                                                    && (in_array($p->arrival_airport_id, $h_airports) && in_array($nextFlight->departure_airport_id, $h_airports))
                                                ) {
                                                    $records[$nextFlight->id]->paired_id = $p->id;
                                                } else {
                                                    $records[$nextFlight->id]->paired_id = null;
                                                }
                                                $nextFlight->row = $row;
                                                ++$col;
                                                $nextFlight->col = $col;
                                                $p = $nextFlight;
                                                // break;
                                            }
                                        }
                                    } else if (
                                        $nextFlight->scheduled_departure_time > $p->scheduled_arrival_time &&
                                        $nextFlight->departure_airport_id == $p->arrival_airport_id
                                        && $nextFlight->arrival_airport_id == $p->departure_airport_id
                                        && !array_key_exists($nextFlight->id, $records)
                                    ) {
                                        $records[$nextFlight->id] = $nextFlight;
                                        if (
                                            ($p->arrival_airport_id == $nextFlight->departure_airport_id)
                                            && (in_array($p->arrival_airport_id, $h_airports) && in_array($nextFlight->departure_airport_id, $h_airports))
                                        ) {
                                            $records[$nextFlight->id]->paired_id = $p->id;
                                        } else {
                                            $records[$nextFlight->id]->paired_id = null;
                                        }
                                        $nextFlight->row = $row;
                                        ++$col;
                                        $nextFlight->col = $col;
                                        $p = $nextFlight;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            //Insert Or Update in Flight Sequence Begin
            DB::beginTransaction();
            try {
                $updateData = [];
                $insertData = [];
                $existingFlights = FlightSequences::whereIn('flight_id', array_map(function ($flight) {
                    return trim($flight['id']);
                }, $records))->pluck('flight_id')->toArray();

                foreach ($records as $flight) {
                    $flight_date = Carbon::parse($flight['scheduled_departure_time'])->format('Y-m-d');
                    $flightData = [
                        'flight_id' => trim($flight['id']),
                        'paired_id' => $flight['paired_id'] ?? null,
                        'airline_id' => $flight['airline_id'],
                        'flight_date' => $flight_date,
                        'flight_day' => $flight['flight_day'],
                        'flight_info' => $flight['flight_info'],
                        'scheduled_departure_time' => $flight['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                        'arrival_airport_id' => $flight['arrival_airport_id'],
                        'departure_airport_id' => $flight['departure_airport_id'],
                        'aircraft_type_id' => $flight['aircraft_type_id'],
                        'aircraft_id' => $flight['aircraft_id'],
                        'row' => $flight['row'],
                        'column' => $flight['col'],
                        'updated_at' => now(),
                    ];

                    if (in_array(trim($flight['id']), $existingFlights)) {
                        // Records to update
                        $updateData[] = $flightData;
                    } else {
                        // Records to insert
                        $flightData['created_at'] = now();
                        $insertData[] = $flightData;
                    }
                }

                // Perform bulk insert for new records
                if (!empty($insertData)) {
                    FlightSequences::insert($insertData);
                }

                // Perform bulk updates for existing records
                foreach ($updateData as $item) {
                    $flightId = $item['flight_id'];
                    unset($item['flight_id']); // Remove primary key from update data
                    FlightSequences::where('flight_id', $flightId)->update($item);
                }

                spacesNew($startDate, $endDate);

                DB::statement("
                        DELETE FROM flight_sequences
                        WHERE id NOT IN (
                            SELECT MAX(id)
                            FROM (
                                SELECT id
                                FROM flight_sequences
                                WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                            ) AS fs
                            GROUP BY flight_id
                        )
                        AND flight_id IN (
                            SELECT flight_id
                            FROM (
                                SELECT flight_id
                                FROM flight_sequences
                                WHERE flight_date BETWEEN '$startDate' AND '$endDate'
                                GROUP BY flight_id
                                HAVING COUNT(*) > 1
                            ) AS duplicates
                        )
                        AND flight_date BETWEEN '$startDate' AND '$endDate'
                    ");

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
            //Insert Or Update in Flight Sequence Begin
        }
    }
}*/

if (!function_exists('flightSuquenceByAircraftNew2')) {
    function flightSuquenceByAircraftNew2($startDate, $endDate)
    {

        $airlines = FlightSequences::select('airline_id')
            // ->whereDate('flight_date', '=', $date)
            ->whereBetween('flight_date', [$startDate, $endDate])
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        if (isset($airlines) && count($airlines) > 0) {
            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;
                foreach ($h_airports as $key => $h_airport) {
                    $flights = FlightSequences::where('airline_id', $airlineId)
                        // ->whereDate('flight_date', '=', $date)
                        ->whereBetween('flight_date', [$startDate, $endDate])
                        ->where(function ($query) use ($h_airport) {
                            $query->where('departure_airport_id', $h_airport)
                                ->orWhere('arrival_airport_id', $h_airport);
                        })
                        ->orderBy('scheduled_departure_time', 'ASC')
                        ->orderBy('flight_info', 'ASC')
                        ->orderBy('row', 'ASC')
                        ->orderBy('column', 'ASC')
                        ->get();
                    $n = count($flights);
                    if (isset($flights) && $n > 0) {
                        $p = [];
                        foreach ($flights as $i => $flight) {
                            if (array_key_exists($flight->id, $records)) {
                                continue;
                            }

                            ++$row;
                            $col = 1;

                            $flight->row = $row;
                            $flight->col = $col;
                            $p = $flight;
                            $records[$flight->id] = $flight;

                            for ($j = $i + 1; $j < $n; $j++) {
                                $p_aircraft_id = $p->aircraft_id ?? '';
                                $n_aircraft_id = $flights[$j]->aircraft_id ?? '';

                                $p_aircraft_type_id = $p->aircraft_type_id ?? '';
                                $n_aircraft_type_id = $flights[$j]->aircraft_type_id ?? '';
                                if (
                                    !empty($p_aircraft_type_id) &&
                                    !empty($n_aircraft_type_id) &&
                                    $p_aircraft_type_id === $n_aircraft_type_id &&
                                    $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $p->arrival_airport_id === $flights[$j]->departure_airport_id &&
                                    $p->departure_airport_id === $flights[$j]->arrival_airport_id &&
                                    !array_key_exists($flights[$j]->id, $records)
                                ) { //For Aircraft Type
                                    $records[$flights[$j]->id] = $flights[$j];

                                    $flights[$j]->row = $row;
                                    ++$col;
                                    $flights[$j]->col = $col;

                                    if (
                                        ($p->arrival_airport_id === $flights[$j]->departure_airport_id)
                                        && (in_array($flights[$j]->departure_airport_id, $h_airports))
                                    ) {
                                        $records[$flights[$i]->id]->paired_id = null;
                                        $flights[$j]->paired_id = $p->flight_id;
                                    }


                                    // echo "Pairing By Aircraft Type : ".$p->flight_info.'=='.$flights[$j]->flight_info;

                                    $p = $flights[$j];
                                } elseif (
                                    !empty($p_aircraft_id) &&
                                    !empty($n_aircraft_id) &&
                                    $p_aircraft_id === $n_aircraft_id &&
                                    $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time &&
                                    $p->arrival_airport_id === $flights[$j]->departure_airport_id &&
                                    $p->departure_airport_id === $flights[$j]->arrival_airport_id &&
                                    !array_key_exists($flights[$j]->id, $records)
                                ) { //For Aircraft Registration
                                    $records[$flights[$j]->id] = $flights[$j];

                                    $flights[$j]->row = $row;
                                    ++$col;
                                    $flights[$j]->col = $col;

                                    if (
                                        ($p->arrival_airport_id === $flights[$j]->departure_airport_id)
                                        && (in_array($flights[$j]->departure_airport_id, $h_airports))
                                    ) {
                                        $records[$flights[$i]->id]->paired_id = null;
                                        $flights[$j]->paired_id = $p->flight_id;
                                    }


                                    // echo "Pairing By Aircraft Reg : ".$p->flight_info.'=='.$flights[$j]->flight_info;

                                    $p = $flights[$j];
                                }
                            }
                        }
                    }
                }
            }
            if (count($records) > 0) {
                foreach ($records as $flight) {
                    $existFs = FlightSequences::where('id', $flight['id'])->first();
                    if (!empty($existFs)) {
                        // echo $flight->airline_id.'==='.$flight->flight_info."===".$flight->row."===".$flight->col;
                        //         echo "<br>";

                        $existFs->update([
                            // 'scheduled_departure_time'      =>  $flight['scheduled_departure_time'],
                            'row' => $flight['row'],
                            'column' => $flight['col'],
                            'paired_id' => $flight['paired_id'] ? $flight['paired_id'] : null,
                        ]);
                    }
                }
            }
            // spaces($startDate,$endDate);
        }
    }
}


if (!function_exists('_format_date')) {
    function _format_date($date, $format)
    {
        if ($date && $format) {
            return Carbon::parse($date)->format($format);
        }
    }
}

if (!function_exists('__get_flight_number')) {
    function __get_flight_number(Flight $flight)
    {
        $id = 0;

        $flight_number = FlightNumber::where('flight_info', $flight->flight_info)
            ->where('airline_id', $flight->airline_id)
            ->first();

        if ($flight_number) {
            $id = $flight_number->id;

            $flight_number->update([
                'airline_id' => $flight->airline_id,
                'flight_sector_id' => 0,
                'departure_airport_id' => $flight->departure_airport_id,
                'arrival_airport_id' => $flight->arrival_airport_id,
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
        } else {

            $id = FlightNumber::insertGetId([
                'flight_info' => $flight->flight_info,
                'airline_id' => $flight->airline_id,
                'flight_sector_id' => 0,
                'departure_airport_id' => $flight->departure_airport_id,
                'arrival_airport_id' => $flight->arrival_airport_id,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
        }

        return $id;
    }
}

if (!function_exists('getSectorFlightData')) {
    function getSectorFlightData($date, $flight)
    {
        $client = new Client();
        $userAgent = request()->header('User-Agent');
        $headers = ['headers' => ['User-Agent' => $userAgent]];

        $client_response = $client->get("https://www.flightradar24.com/data/flights/$flight", $headers);

        $htmlContent = $client_response->getBody()->getContents();
        $crawler = new Crawler($htmlContent);
        $table = $crawler->filter('#tbl-datatable');
        $data = [];
        if ($table->count() > 0) {
            $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                if ($tr->filter('td')->count() > 0) {
                    $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                        return trim($td->text());
                    });
                    if ($rowData[2] != "" && $rowData[2] != " " && $rowData[2] != null && $rowData[2] != "\u{A0}") {
                        $data[] = [
                            'date' => $rowData[2] ?? '-',
                            'from' => $rowData[3] ?? '-',
                            'to' => $rowData[4] ?? '-',
                            'aircraft' => $rowData[5] ?? '-',
                            'aircraft_reg' => $rowData[5] ?? '-',
                            'std' => $rowData[7] ?? '-',
                            'abn' => $rowData[8] ?? '-',
                            'sta' => $rowData[9] ?? '-',
                            'tdn' => $rowData[11] ?? '-',
                        ];
                    }
                }
            });
        }
        $data = collect($data);

        $pattern = '/\((.*?)\)/';
        $data = $data->map(function ($item) use ($pattern) {
            $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
            preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
            preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
            $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
            preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

            //$item['tdn'] = preg_replace('/\s*Landed\s*/i', '', $item['tdn']);
            $new_tdn = "";
            if (stripos($item['tdn'], 'Estimated departure') !== false) {
                $new_tdn = '';
            } else if (stripos($item['tdn'], 'Estimated') !== false) {
                $new_tdn = '';
            } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                $new_tdn = '';
            } else {
                $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
            }
            $item['tdn'] = $new_tdn;

            return $item;
        });

        $filteredData = $data->where('date', $date)->all();
        return $filteredData;
    }
}

if (!function_exists('adjustEndDate')) {
    function adjustEndDate($startDateTime, $endDateTime): Carbon
    {
        $startDateTime = Carbon::parse($startDateTime);
        $endDateTime = Carbon::parse($endDateTime);
        if ($endDateTime->greaterThan($startDateTime)) {
            $endDateTime->addDay();
        }
        return $endDateTime;
    }
}

if (!function_exists('__changeToUTCTimezone')) {
    function __changeToUTCTimezone($provided_timezone, $datetime): string
    {
        $provided_timezone = new DateTimeZone($provided_timezone);
        $datetime = Carbon::parse($datetime, $provided_timezone);
        $datetime->setTimezone('UTC');
        return $datetime->toDateTimeString();
    }
}

if (!function_exists('formatMinutes')) {
    function formatMinutes($minutes)
    {
        if ($minutes < 60) {
            return $minutes . 'm';
        } else {
            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;
            if ($remainingMinutes === 0) {
                return $hours . 'h';
            } else {
                return $hours . 'h ' . $remainingMinutes . 'm';
            }
        }
    }
}

if (!function_exists("airlineHandlingAirport")) {
    function airlineHandlingAirport($airline_id, $departure_airport_id, $arrival_airport_id): bool
    {
        $airportIds = Airline::where('id', $airline_id)
            ->with(['airlineHandlingAirports:id,airport_id,airline_id']) // Only select necessary columns
            ->first()
            ?->airlineHandlingAirports
            ->pluck('airport_id')
            ->toArray();

        if (empty($airportIds)) {
            return false;
        }

        return in_array($departure_airport_id, $airportIds) || in_array($arrival_airport_id, $airportIds);
    }
}

if (!function_exists('insertCRFFlight')) {
    function insertCRFFlight($flight_identifier, $message, $raw_msg)
    {
        $h_airports = Cache::remember('h_airports', 3600, function () {
            return Airport::where('handling_airport', 1)->pluck('id')->toArray();
        });

        $is_single = false;
        $my_date = Carbon::now()->format('d');
        $flight_identifier = explode('/', $flight_identifier);
        if (isset($flight_identifier[0]) and !empty($flight_identifier[0])) {
            $flight = $flight_identifier[0];
        }
        if (isset($flight_identifier[1]) and !empty($flight_identifier[1]) and is_numeric($flight_identifier[1])) {
            $flight = $flight_identifier[0];
            $my_date = $flight_identifier[1];
            $is_single = true;
        }
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $dateParameter = Carbon::create($currentYear, $currentMonth, $my_date)->format('Y-m-d');
        try {
            $client = new Client(['verify' => false]);
            $userAgents = [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
            ];
            $randomUserAgent = $userAgents[array_rand($userAgents)];
            $headers = ['headers' => ['User-Agent' => $randomUserAgent]];
            $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
            $htmlContent = $client_response->getBody()->getContents();
            $crawler = new Crawler($htmlContent);

            $flight_id_hex = '';
            $dataFlightNode = $crawler->filter('[data-flight]');
            if ($dataFlightNode->count() > 0) {
                $flight_id_hex = $dataFlightNode->attr('data-flight');
            }

            $table = $crawler->filter('#tbl-datatable');
            $data = [];
            if ($table->count() > 0) {
                $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                    if ($tr->filter('td')->count() > 0) {
                        $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                            return trim($td->text());
                        });
                        if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                            $data[] = [
                                'date' => $rowData[2] ?? '-',
                                'from' => $rowData[3] ?? '-',
                                'to' => $rowData[4] ?? '-',
                                'aircraft' => $rowData[5] ?? '', //aircraft_type
                                'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                            ];
                        }
                    }
                });
            } else {
                //For easyjet
                if (str_starts_with($flight, 'EC')) {
                    $client = new Client(['verify' => false]);
                    $flight = 'U2' . substr($flight, 2); // Remove 'EC' and prepend 'U2'
                    $client_response = $client->get("https://www.flightradar24.com/data/flights/" . $flight, $headers);
                    $htmlContent = $client_response->getBody()->getContents();
                    $crawler = new Crawler($htmlContent);

                    $dataFlightNode = $crawler->filter('[data-flight]');
                    if ($dataFlightNode->count() > 0) {
                        $flight_id_hex = $dataFlightNode->attr('data-flight');
                    }

                    $table = $crawler->filter('#tbl-datatable');
                    if ($table->count() > 0) {
                        $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                            if ($tr->filter('td')->count() > 0) {
                                $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                                    return trim($td->text());
                                });
                                if ($rowData[2] !== "" && $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                                    $data[] = [
                                        'date' => $rowData[2] ?? '-',
                                        'from' => $rowData[3] ?? '-',
                                        'to' => $rowData[4] ?? '-',
                                        'aircraft' => $rowData[5] ?? '', //aircraft_type
                                        'aircraft_reg' => $rowData[5] ?? '', //aircraft
                                        'std' => str_replace('â€”', '', ($rowData[7] ?? null)),
                                        'abn' => str_replace('â€”', '', ($rowData[8] ?? null)), // atd
                                        'sta' => str_replace('â€”', '', ($rowData[9] ?? null)),
                                        'tdn' => str_replace('â€”', '', ($rowData[11] ?? null)), // ata
                                    ];
                                }
                            }
                        });
                    }
                }
                //For easyjet
            }

            $dateParameterEnd = Carbon::parse($dateParameter)->addDays(6)->format('Y-m-d');

            if ($is_single) {
                $data = collect($data)->filter(function ($value, $key) use ($dateParameter) {
                    $valueDate = Carbon::parse($value['date'])->format('Y-m-d');
                    return $valueDate === $dateParameter;
                });
            } else {
                $data = collect($data)->filter(function ($value, $key) use ($dateParameter, $dateParameterEnd) {
                    $valueDate = Carbon::parse($value['date'])->format('Y-m-d');
                    return $valueDate >= $dateParameter && $valueDate <= $dateParameterEnd;
                });
            }
            if ($data->isNotEmpty()) {
                $pattern = '/\((.*?)\)/';
                $data = $data->map(function ($item) use ($pattern) {
                    $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];

                    if ($item['aircraft_reg'] == $item['aircraft']) {
                        $item['aircraft_reg'] = "";
                    }
                    $new_etd = "";
                    $new_tdn = "";
                    $new_eta = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_etd = preg_replace('/\s*(Estimated departure)\s*/i', '', $item['tdn']);
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                        $new_eta = preg_replace('/\s*(Estimated)\s*/i', '', $item['tdn']);
                    } else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Unknown') !== false) {
                        $new_tdn = '';
                    } else if (stripos($item['tdn'], 'Canceled') !== false) {
                        $new_tdn = 'cancelled';
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    $item['etd'] = $new_etd;
                    $item['eta'] = $new_eta;
                    return $item;
                });
                $sequencesToInsert  =   [];
                if ($data) {
                    // $data = collect($data);

                    // $data = $data->reverse()->values();
                    foreach ($data as $k => $datum) {
                        $update_data = [];
                        $departure_airport_id = 0;
                        $arrival_airport_id = 0;
                        $da_timezone = "";
                        $aa_timezone = "";
                        $my_date = Carbon::parse($datum['date'])->format('d');

                        $departure_airport = Airport::where('iata_code', $datum['from'])
                            ->orWhere('icao_code', $datum['from'])
                            ->first();
                        if (!empty($departure_airport)) {
                            $departure_airport_id = $departure_airport->id;
                            $da_timezone = $departure_airport->timezone;
                        }

                        $arrival_airport = Airport::where('iata_code', $datum['to'])
                            ->orWhere('icao_code', $datum['to'])
                            ->first();
                        if (!empty($arrival_airport)) {
                            $arrival_airport_id = $arrival_airport->id;
                            $aa_timezone = $arrival_airport->timezone;
                        }

                        $flight_date = Carbon::parse($datum['date'])->format('Y-m-d');
                        if (!empty($flight_id_hex) && (str_starts_with($flight, 'U2') || str_starts_with($flight, 'EC'))) {
                            $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
                            $response = Http::get($flightRadarUrl);
                            if ($response->successful()) {
                                $response_object = $response->object();
                                $new_callsign = $response_object->identification->callsign ?? "";
                                if ($new_callsign) {
                                    if (str_starts_with($new_callsign, 'EJU')) {
                                        $flight = 'EC' . substr($flight, 2);
                                    } elseif (str_starts_with($new_callsign, 'EZY')) {
                                        $flight = 'U2' . substr($flight, 2);
                                    }
                                }
                            }
                        }

                        // $std = $flight_date . ' ' . $datum['std'];
                        // $sta = $flight_date . ' ' . $datum['sta'];

                        $stdParse = Carbon::parse($flight_date . ' ' . $datum['std']);
                        $staParse = Carbon::parse($flight_date . ' ' . $datum['sta']);

                        // Agar STA < STD hai to ek din add karo
                        if ($staParse->lessThan($stdParse)) {
                            $staParse->addDay();
                        }

                        $std = $stdParse->format('Y-m-d H:i:s');
                        $sta = $staParse->format('Y-m-d H:i:s');

                        $flight_datetime = $stdParse->format('Y-m-d');
                        $iata = substr($flight, 0, 2) ?? null;
                        $icao = substr($flight, 0, 3) ?? null;
                        $flight_info = strtoupper(substr($flight, 0, 2)) . ' ' . substr($flight, 2);
                        $airline = Airline::where('iata', $iata)->orWhere('icao', $icao)->first();
                        $airline_id = $airline->id ?? 0;
                        if ($airline_id < 1) {
                            \Log::info("Airline not available " . $flight_info);
                            continue;
                            // return false;
                        }

                        $flight_identifier = preg_replace('/\s+/', '', $flight_info).'/'.intval($my_date);
                        $is_exist = Flight::where('flight_identifier', $flight_identifier)
                            ->whereDate('scheduled_departure_time',Carbon::parse($flight_datetime)->toDateString())
                            // ->where(function ($query) use ($departure_airport_id) {
                            //     if ($departure_airport_id) {
                            //         $query->where('departure_airport_id', $departure_airport_id)
                            //             ->orWhere('departure_airport_id', 0)
                            //             ->orWhereNull('departure_airport_id');
                            //     }
                            // })
                            // ->where(function ($query) use ($arrival_airport_id) {
                            //     if ($arrival_airport_id) {
                            //         $query->where('arrival_airport_id', $arrival_airport_id)
                            //             ->orWhere('arrival_airport_id', 0)
                            //             ->orWhereNull('arrival_airport_id');
                            //     }
                            // })
                            ->where(function ($q) use ($departure_airport_id) {
                                $q->whereIn('departure_airport_id', [$departure_airport_id, 0])
                                  ->orWhereNull('departure_airport_id');
                            })
                            ->where(function ($q) use ($arrival_airport_id) {
                                $q->whereIn('arrival_airport_id', [$arrival_airport_id, 0])
                                  ->orWhereNull('arrival_airport_id');
                            })
                            ->first();

                        if (empty($is_exist)) {
                            $isValid = airlineHandlingAirport($airline_id, $departure_airport_id, $arrival_airport_id);
                            if (!$isValid) {
                                \Log::info("Not handling flight: " . $flight_info . ' ' . $datum['from'] . ' -> ' . $datum['to']);
                                continue;
                            }

                            $update_data = [
                                'std' => $std ?? null,
                                'sta' => $sta ?? null,
                                'flight_datetime' => $flight_datetime,
                                'flight_info' => $flight_info,
                                'airline_id' => $airline_id,
                                'flight_day' => intval($my_date),
                                'flight_identifier' => $flight_identifier,
                                'departure_airport_id' => $departure_airport_id ?? 0,
                                'arrival_airport_id' => $arrival_airport_id ?? 0,
                                'creation_source' => 'CRF',
                            ];

                            // if($message->source == "scrapper"){
                            //     $update_data['is_processed']    =   1;
                            // }

                            if (!empty($datum['aircraft_reg'])) {
                                $aircraft = registerAircraft(str_replace('-', '', $datum['aircraft_reg']), $airline_id);
                                if ($aircraft && !empty($aircraft->id)) {
                                    $update_data['aircraft_id'] = $aircraft->id;
                                }
                            }

                            if (!empty($datum['aircraft'])) {
                                $aircraft_type = AircraftType::where('airline_id', $airline_id)
                                    ->where(function ($q) use ($datum) {
                                        $q->where('icao', $datum['aircraft'])
                                            ->orWhere('iata_name', $datum['aircraft']);
                                    })
                                    ->first();
                                if ($aircraft_type) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;
                                } else {
                                    $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($datum) {
                                        $q->where('icao', $datum['aircraft'])
                                            ->orWhere('iata', $datum['aircraft']);
                                    })->first();
                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'name' => $mat->name,
                                            'icao' => $mat->icao,
                                            'iata_name' => $mat->iata,
                                            'creation_source' => 'insertCRFFlight',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data['aircraft_type_id'] = $aircraft_type->id;
                                        }
                                    } else {
                                        $icao = null;
                                        $iata = null;
                                        if (strlen($datum['aircraft']) == 3) {
                                            $iata = $datum['aircraft'];
                                        } else {
                                            $icao = $datum['aircraft'];
                                        }
                                        $mat = \App\Models\Admin\MasterAircraftType::create([
                                            'icao' => $icao,
                                            'iata' => $iata,
                                        ]);

                                        if (!empty($mat)) {
                                            $aircraft_type = AircraftType::create([
                                                'airline_id' => $airline_id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'icao' => $mat->icao,
                                                'iata' => $mat->iata,
                                                'creation_source' => 'insertCRFFlight',
                                            ]);
                                            if (!empty($aircraft_type)) {
                                                $update_data['aircraft_type_id'] = $aircraft_type->id;
                                            }
                                        }
                                    }
                                }
                                /* $aircraft_type = AircraftType::where('airline_id', $airline_id)
                                    ->where(function ($q) use ($datum) {
                                        $q->where('icao', $datum['aircraft'])
                                            ->orWhere('iata_name', $datum['aircraft']);
                                    })
                                    ->first();
                                if ($aircraft_type) {
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;
                                } else {
                                    $aircraft_type = AircraftType::create([
                                        'airline_id' => $airline_id,
                                        'icao' => $datum['aircraft'],
                                    ]);
                                    $update_data['aircraft_type_id'] = $aircraft_type->id;
                                }*/
                            }

                            if (!empty($flight_id_hex)) {
                                $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
                                $response = Http::get($flightRadarUrl);
                                if ($response->successful()) {
                                    $response_object = $response->object();
                                    $new_callsign = $response_object->identification->callsign ?? "";
                                    $new_gate1 = $response_object->airport->origin->info->gate ?? "";
                                    $new_gate2 = $response_object->airport->destination->info->gate ?? "";
                                    $new_hex = $response_object->aircraft->hex ?? "";

                                    if ($new_callsign) {
                                        $update_data['call_sign'] = $new_callsign;
                                        if ($airline_id == 98 || $airline_id == 99) {
                                            if (str_starts_with($new_callsign, 'EJU')) {
                                                $update_data['flight_info'] = 'EC' . substr($update_data['flight_info'], 2);
                                            } elseif (str_starts_with($new_callsign, 'EZY')) {
                                                $update_data['flight_info'] = 'U2' . substr($update_data['flight_info'], 2);
                                            }
                                        }
                                    }
                                    if ($new_gate1) {
                                        $update_data['gate'] = $new_gate1;
                                    }
                                    if ($new_gate2) {
                                        $update_data['gate_dep'] = $new_gate2;
                                    }
                                    if ($new_hex) {
                                        $update_data['hex'] = $new_hex;

                                        if (!empty($aircraft)) {
                                            // $aircraft->update(['hex_code' => $new_hex]);
                                        }
                                    }
                                }
                            }
                            
                            $flight_new = Flight::create($update_data);
                            $master_id = __get_flight_number($flight_new);
                            $flight_new->master_id = $master_id;
                            $flight_new->save();

                            $h_airport = in_array($flight_new->departure_airport_id, $h_airports)
                                ? $flight_new->departure_airport_id
                                : (in_array($flight_new->arrival_airport_id, $h_airports) ? $flight_new->arrival_airport_id : 0);

                            $flightSequence = FlightSequences::where('airline_id', $flight_new->airline_id)
                                ->where('scheduled_arrival_time', '<', $flight_new->scheduled_departure_time)
                                ->where(function ($q) use ($h_airport) {
                                    $q->where('departure_airport_id', $h_airport)
                                      ->orWhere('arrival_airport_id', $h_airport);
                                })
                                ->orderByDesc('scheduled_arrival_time')
                                ->first();

                            $sequencesToInsert[] = [
                                'flight_id'                => $flight_new->id,
                                'airline_id'               => $flight_new->airline_id,
                                'flight_date'              => $flight_new->flight_datetime,
                                'flight_day'               => $flight_new->flight_day,
                                'flight_info'              => $flight_new->flight_info,
                                'scheduled_departure_time' => $flight_new->scheduled_departure_time,
                                'scheduled_arrival_time'   => $flight_new->scheduled_arrival_time,
                                'arrival_airport_id'       => $flight_new->arrival_airport_id,
                                'departure_airport_id'     => $flight_new->departure_airport_id,
                                'aircraft_type_id'         => $flight_new->aircraft_type_id,
                                'aircraft_id'              => $flight_new->aircraft_id,
                                'row'                      => isset($flightSequence) ?($flightSequence->row + 1): 0,
                                'column'                   => isset($flightSequence) ? ($flightSequence->column + 1) : 0,
                                'created_at'               => now(),
                                'updated_at'               => now(),
                            ];

                            $currentTime = Carbon::now()->toDateTimeString();
                            $FlightDataApiResponse[] = [
                                'flight_id' => $flight_new->id,
                                'flight_info' => $flight_new->flight_info,
                                'api_response' => json_encode($update_data),
                                'call_function' => 'insertCRFFlight',
                                'type' => 'CSRF',
                                'created_at' => $currentTime,
                                'updated_at' => $currentTime,
                            ];

                            \App\Models\Admin\FlightDataApiResponse::insert($FlightDataApiResponse);

                            $attribute_message = [
                                'flight_id' => $flight_new->id,
                                'message_type' => $message->message_type ?? '',
                                'message_id' => $message->id,
                                'message' => $raw_msg,
                                'is_arrival' => 0,
                                'subject' => $message->subject ?? '',
                                'source' => $message->source ?? '',
                                'received_datetime' => $message->received_datetime,
                                'created_at' => Carbon::now()->toDateTimeString(),
                                'updated_at' => Carbon::now()->toDateTimeString()
                            ];

                            Messages::updateOrCreate(
                                ['message' => $message->message, 'received_datetime' => $message->received_datetime],
                                $attribute_message
                            );
                            updateImapStatus($message->id);
                        } else {
                            //Update begin
                            /*$std = $datum['std'];
                            $abn = $datum['abn'];
                            $sta = $datum['sta'];
                            $tdn = $datum['tdn'];
                            $update_data1['airline_id'] = $airline_id;
                            if (!empty($tdn) && $tdn === "cancelled") {
                                $update_data1['status'] = 'Cancelled';
                                $update_data1['cancellation_reason'] = 'By Crawler';

                                $history_data['cancellation_reason'] = 'By Crawler';
                                $history_data['old_status'] = $is_exist->status;
                                $history_data['old_cancellation_reason'] = $is_exist->cancellation_reason;
                            } else {
                                $update_data1['status'] = 'Active';
                                $history_data['status'] = $is_exist->status;
                            }

                            if (!empty($std) && $is_exist->$std !== $std) {
                                $update_data1['std'] = $flight_date . " " . $std;

                                $history_data['std'] = $flight_date . " " . $std;
                                $history_data['old_std'] = $is_exist->std;
                            }

                            if (!empty($abn) && $abn != "—") {
                                $abn = $flight_date . " " . $abn;
                                $update_data1['abn'] = $abn;
                                $update_data1['scheduled_departure_time'] = $abn;

                                $history_data['abn'] = $abn;
                                $history_data['old_abn'] = $is_exist->abn;
                                $history_data['scheduled_departure_time'] = $abn;
                                $history_data['old_scheduled_departure_time'] = $is_exist->scheduled_departure_time;
                            }

                            if (!empty($sta) && $sta != "—") {
                                $update_data1['sta'] = $flight_date . " " . $sta;

                                $history_data['sta'] = $flight_date . " " . $sta;
                                $history_data['old_sta'] = $is_exist->sta;
                            }

                            if (!empty($tdn) && $tdn != "—" && ($is_exist->tdn === "" || $is_exist->tdn === null)) {
                                $tdn = $flight_date . " " . $tdn;
                                $update_data1['tdn'] = $tdn;
                                $update_data1['scheduled_arrival_time'] = $tdn;

                                $history_data['tdn'] = $tdn;
                                $history_data['old_tdn'] = $is_exist->tdn;
                                $history_data['scheduled_arrival_time'] = $tdn;
                                $history_data['old_scheduled_arrival_time'] = $is_exist->scheduled_arrival_time;
                            }

                            if (!empty($datum['aircraft_reg'])) {
                                $aircraft = registerAircraft(str_replace('-', '', $datum['aircraft_reg']), $airline_id);
                                if ($aircraft && !empty($aircraft->id)) {
                                    $update_data1['aircraft_id'] = $aircraft->id;

                                    $history_data['aircraft_id'] = $aircraft->id;
                                    $history_data['old_aircraft_id'] = $is_exist->aircraft_id;
                                }
                            }

                            if (!empty($datum['aircraft'])) {
                                $aircraft_type = AircraftType::where('airline_id', $airline_id)
                                    ->where(function ($q) use ($datum) {
                                        $q->where('icao', $datum['aircraft'])
                                            ->orWhere('iata_name', $datum['aircraft']);
                                    })
                                    ->first();
                                if ($aircraft_type) {
                                    $update_data1['aircraft_type_id'] = $aircraft_type->id;
                                } else {
                                    $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($datum) {
                                        $q->where('icao', $datum['aircraft'])
                                            ->orWhere('iata', $datum['aircraft']);
                                    })->first();
                                    if (!empty($mat)) {
                                        $aircraft_type = AircraftType::create([
                                            'airline_id' => $airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'name' => $mat->name,
                                            'icao' => $mat->icao,
                                            'iata_name' => $mat->iata,
                                            'creation_source' => 'insertCRFFlight',
                                        ]);
                                        if (!empty($aircraft_type)) {
                                            $update_data1['aircraft_type_id'] = $aircraft_type->id;
                                        }
                                    } else {
                                        $icao = null;
                                        $iata = null;
                                        if (strlen($datum['aircraft']) == 3) {
                                            $iata = $datum['aircraft'];
                                        } else {
                                            $icao = $datum['aircraft'];
                                        }
                                        $mat = \App\Models\Admin\MasterAircraftType::create([
                                            'icao' => $icao,
                                            'iata' => $iata,
                                        ]);

                                        if (!empty($mat)) {
                                            $aircraft_type = AircraftType::create([
                                                'airline_id' => $airline_id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'icao' => $mat->icao,
                                                'iata' => $mat->iata,
                                                'creation_source' => 'insertCRFFlight',
                                            ]);
                                            if (!empty($aircraft_type)) {
                                                $update_data1['aircraft_type_id'] = $aircraft_type->id;
                                            }
                                        }
                                    }
                                }
                            }

                            if (!empty($flight_id_hex)) {
                                $flightRadarUrl = 'https://data-live.flightradar24.com/clickhandler/?version=1.5&flight=' . $flight_id_hex;
                                $response = Http::get($flightRadarUrl);
                                if ($response->successful()) {
                                    $response_object = $response->object();
                                    $new_callsign = $response_object->identification->callsign ?? "";
                                    $new_gate1 = $response_object->airport->origin->info->gate ?? "";
                                    $new_gate2 = $response_object->airport->destination->info->gate ?? "";
                                    $new_hex = $response_object->aircraft->hex ?? "";

                                    if ($new_callsign) {
                                        $update_data1['call_sign'] = $new_callsign;
                                        $history_data['call_sign'] = $new_callsign;
                                        $history_data['old_call_sign'] = $is_exist->call_sign;


                                        if ($airline_id == 98 || $airline_id == 99) {
                                            if (str_starts_with($new_callsign, 'EJU')) {
                                                $update_data1['flight_info'] = 'EC' . substr($flight_info, 2);
                                            } elseif (str_starts_with($new_callsign, 'EZY')) {
                                                $update_data1['flight_info'] = 'U2' . substr($flight_info, 2);
                                            }
                                        }
                                    }
                                    if ($new_gate1) {
                                        $update_data1['gate'] = $new_gate1;
                                        $history_data['gate'] = $new_gate1;
                                        $history_data['old_gate'] = $is_exist->gate;
                                    }
                                    if ($new_gate2) {
                                        $update_data1['gate_dep'] = $new_gate2;
                                        $history_data['gate_dep'] = $new_gate2;
                                        $history_data['old_gate_dep'] = $is_exist->gate_dep;
                                    }
                                    if ($new_hex) {
                                        $update_data1['hex'] = $new_hex;
                                        $history_data['hex'] = $new_hex;
                                        $history_data['old_hex'] = $is_exist->hex;
                                    }
                                }
                            }

                            $is_exist->update($update_data1);

                            $update_flight = Flight::where('id', $is_exist->id)->first();
                            $master_id = __get_flight_number($update_flight);
                            if ($master_id) {
                                $update_flight->master_id = $master_id;
                                $update_flight->save();
                                $update_data1['master_id'] = $master_id;
                            }

                            \App\Models\Admin\FlightDataApiResponse::create([
                                'flight_id' => $is_exist->id,
                                'flight_info' => $is_exist->flight_info,
                                'api_response' => json_encode($update_data1),
                                'call_function' => 'insertCRFFlight',
                                'type' => 'RF',
                            ]);

                            if ($history_data) {
                                $history_data['flight_id'] = $is_exist->id;
                                $history_data['created_at'] = now();
                                $history_data['updated_at'] = now();
                                $history_data['function_name'] = "insertCRFFlight";
                                CrawlerHistory::create($history_data);
                            }*/
                            //Update end

                            /*if ($airline_id > 0) {
                               
                                $duplicates = Flight::where('flight_info', $flight_info)
                                    // ->where('flight_day', intval($my_date))
                                    ->whereDate('flight_datetime', Carbon::parse($flight_date)->toDateString())
                                    ->where('airline_id', '<>', $airline_id)
                                    ->where('flight_identifier', $flight_identifier)
                                    ->where(function ($query) use ($departure_airport_id) {
                                        if ($departure_airport_id) {
                                            $query->where('departure_airport_id', $departure_airport_id)
                                                ->orWhere('departure_airport_id', 0)
                                                ->orWhereNull('departure_airport_id');
                                        }
                                    })
                                    ->where(function ($query) use ($arrival_airport_id) {
                                        if ($arrival_airport_id) {
                                            $query->where('arrival_airport_id', $arrival_airport_id)
                                                ->orWhere('arrival_airport_id', 0)
                                                ->orWhereNull('arrival_airport_id');
                                        }
                                    })
                                    ->get();
                                if (count($duplicates) > 0) {
                                    foreach ($duplicates as $key => $duplicate) {
                                        \App\Models\Admin\CrawlerHistory::where('flight_id', $duplicate->id)->delete();
                                        \App\Models\Admin\FlightDataApiResponse::where('flight_id', $duplicate->id)->delete();
                                        \App\Models\Admin\FlightSequences::where('flight_id', $duplicate->id)->delete();
                                        $messages = \App\Models\Admin\Messages::where('flight_id', $duplicate->id)->get();
                                        if (isset($messages) && count($messages) > 0) {
                                            foreach ($messages as $key => $message) {
                                                \App\Models\Admin\IMAPMsgs::where('id', $message->message_id)->delete();
                                                $message->delete();
                                            }
                                        }
                                        $duplicate->forceDelete();
                                    }
                                }
                            }*/
                            // \Log::info($flight_info . ' ' . $flight_date . ' csrf flight already exist');
                        }
                    }

                    if (!empty($sequencesToInsert)) {
                        FlightSequences::insert($sequencesToInsert);
                    }

                    // $startDate = Carbon::now()->format('Y-m-d');
                    // $endDate = Carbon::now()->addDays(8)->format('Y-m-d');
                    // dispatch(new \App\Jobs\UpdateFutureFlightJob($startDate, $endDate))->onQueue('update-future-flights');
                }
            }
        } catch (Exception $e) {
            Log::error('Error occurred in insertCRFFlight: ' . $e->getMessage() . " Line: " . $e->getLine());
        }
    }
}

if (!function_exists('checkDayValidity')) {
    function checkDayValidity($day)
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $firstDayOfMonth = Carbon::create($currentYear, $currentMonth, 1);
        $lastDayOfMonth = $firstDayOfMonth->endOfMonth()->day;
        if ($day >= 1 && $day <= $lastDayOfMonth) {
            return Carbon::create($currentYear, $currentMonth, $day);
        }
        $previousMonth = $currentMonth - 1;
        return Carbon::create($currentYear, $previousMonth, $day);
    }
}

if (!function_exists('updateDateTimeWithTimezone')) {
    /**
     * Update a DateTime object with a specified timezone.
     *
     * @param mixed $dateTime The original DateTime object or a date-time string.
     * @param string|CarbonTimeZone $timezone The timezone to set.
     * @return Carbon The updated DateTime object.
     * @throws Exception If the date-time string or timezone is invalid.
     */
    function updateDateTimeWithTimezone($dateTime, $timezone)
    {
        if (!$dateTime instanceof Carbon) {
            $dateTime = Carbon::parse($dateTime);
        }
        if (!$timezone instanceof CarbonTimeZone) {
            $timezone = new CarbonTimeZone($timezone);
        }
        $dateTime->setTimezone($timezone);
        return $dateTime;
    }
}

// if (!function_exists('calculateTotalTimeSpent')) {
//     function calculateTotalTimeSpent(array $services)
//     {
//         dd('sa');
//         usort($services, function ($a, $b) {
//             return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
//         });

//         $totalTimeSpent = [];
//         $lastEndTime = Carbon::createFromTimestamp(0);

//         foreach ($services as $index => $service) {
//             $start = $service['start_datetime'];
//             $end = $service['end_datetime'];

//             if ($lastEndTime !== null && $start->lt($lastEndTime)) {
//                 $start = $lastEndTime;
//             }

//             if ($start->lt($end)) {
//                 $totalTimeSpent[$index] = $start->diffInMinutes($end);
//             } else {
//                 $totalTimeSpent[$index] = 0;
//             }

//             $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
//         }

//         return $totalTimeSpent;
//     }
// }


if (!function_exists('scrappedfetchFlights')) {
    function scrappedfetchFlights($departure, $arrival, $airline, $from_date, $to_date)
    {
        set_time_limit(0);
        $from_date = Carbon::createFromFormat('m/d/Y', $from_date);
        $to_date = Carbon::createFromFormat('m/d/Y', $to_date);
        $period = CarbonPeriod::create($from_date, $to_date);
        $client = new Client();
        $flights = [];
        $promises = [];
        foreach ($period as $date) {
            $date_param = $date->format('m/d/Y');
            // Prepare POST data
            $postData = [
                "departure" => $departure,
                "arrival" => $arrival,
                "date" => $date_param,
                "sortby" => "departure",
                "airline" => $airline,
                "time" => "ANY",
                "stops" => "more",
                "via" => "",
                "specific_date" => "Y",
                "codeshare" => "N",
                "interline" => "N",
                "source_type" => "Desktop",
                "source_url" => "https://www.passrider.com:443/reservations/advanced-search/",
            ];
            // Send asynchronous request
            $promises[$date_param] = $client->postAsync(
                "https://www.passrider.com/wp-content/plugins/passrider-flight-schedule/results.php",
                [
                    'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
                    'form_params' => $postData,
                ]
            );
        }

        // Wait for all promises to complete
        $responses = Promise\Utils::settle($promises)->wait();

        // Process responses
        foreach ($responses as $date_param => $response) {
            if ($response['state'] === 'fulfilled') {
                $htmlContent = $response['value']->getBody()->getContents();
                $crawler = new Crawler($htmlContent);

                // Extract flight data
                $newFlights = $crawler->filter('#pfs-flight-results tr')->each(function ($node) use ($date_param) {
                    $columns = $node->filter('td');
                    if ($columns->count() < 5) {
                        return null;
                    }

                    // Extract airline and flight info
                    $airline = trim($columns->eq(4)->text());
                    $parts = explode("/", $airline);
                    $flight_info = $parts[0] ?? "";
                    if (!empty($flight_info)) {
                        $flight_info = preg_replace('/^(.{2})/', '$1 ', $flight_info);
                    }
                    $aircraft_type = $parts[1] ?? "";

                    // Extract departure details
                    $departure = trim($columns->eq(0)->text());
                    $departureParts = explode(' ', $departure);
                    $departure_airport = $departureParts[0] ?? "";
                    $departure_time = $departureParts[1] ?? "";

                    // Extract arrival details
                    $arrival = trim($columns->eq(1)->text());
                    $arrivalParts = explode(' ', $arrival);
                    $arrival_airport = $arrivalParts[0] ?? "";
                    $arrival_time = $arrivalParts[1] ?? "";

                    return [
                        'date' => $date_param,
                        'departure_airport' => trim($departure_airport),
                        'departure_time' => trim($departure_time),
                        'arrival_airport' => trim($arrival_airport),
                        'arrival_time' => trim($arrival_time),
                        'duration' => trim($columns->eq(2)->text()),
                        'flight_info' => trim($flight_info),
                        'aircraft_type' => trim($aircraft_type),
                    ];
                });

                // Filter out null values and merge flights
                $newFlights = array_filter($newFlights);
                $flights = array_merge($flights, $newFlights);
            } else {
                // Log errors for failed requests
                echo "Error fetching data for date: $date_param - " . $response['reason']->getMessage() . "\n";
            }
        }

        return $flights;
    }
}



// get FrankFort Airport Data

if (!function_exists('getFrankfortAirportData')) {
    function getFrankfortAirportData($date_param, $flight_number, $flighttype)
    {
        set_time_limit(0);
        $client = new Client();
        // Define user agents
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
        ];
        // Select a random user agent
        $headers = ['User-Agent' => $userAgents[array_rand($userAgents)], 'Accept' => 'text/html'];
        // Construct the URL
        $baseUrl = "https://www.frankfurt-airport.com/en/_jcr_content.flights.json/";
        $endpoint = ($flighttype === 'departures') ? "search?" : "filter?";
        $url = $baseUrl . $endpoint . http_build_query([
            'q' => $flight_number,
            'lang' => 'en-GB',
            'flighttype' => $flighttype,
            'time' => $date_param
        ]);
        try {
            $response = $client->get($url, ['headers' => $headers]);
            $data = json_decode((string) $response->getBody(), true);
        } catch (Exception $e) {
            return ['error' => 'Request failed: ' . $e->getMessage()];
        }
        // Extract relevant flight data
        $flightData = ($flighttype === 'departures') ? $data['departures']['data'][0] ?? null : $data['airlines']['data'][0] ?? null;
        if (!$flightData) {
            return ['error' => 'Invalid data format or no data available'];
        }
        return [
            "terminal" => $flightData['terminal'] ?? $flightData['t'] ?? '',
            "gate" => $flightData['gate'] ?? '',
            "type" => ucfirst($flighttype)
        ];
    }
}
if (!function_exists('getHamburgAirportData')) {

    function getHamburgAirportData($date_param, $flight_number)
    {
        $flightnumber = preg_replace('/(\w{2})(\d{3})/', '$1  $2', $flight_number);
        set_time_limit(0);

        $responseData = Http::get('https://www.hamburg-airport.de/service/flightdata/departures');

        if ($responseData->failed()) {
            return response()->json(['error' => 'API request failed'], 500);
        }

        $flights = $responseData->json();

        // Filter flights that match the given date and flight number


        $filteredFlights = collect($flights)->filter(function ($flight) use ($date_param, $flightnumber) {
            $plannedDate = \Carbon\Carbon::parse($flight['plannedDepartureTime'])->format('Y-m-d');
            return $plannedDate === $date_param && trim($flight['flightnumber']) === trim($flightnumber);
        })->map(function ($flight) {
            return [
                'terminal' => $flight['departureTerminal'],
                'gate' => $flight['gate'],
                'type' => 'departures'
            ];
        })->values();

        return response()->json($filteredFlights);
    }
}

if (!function_exists('getDuesseldorfAirportData')) {

    function getDuesseldorfAirportData($date_param, $flight_number, $flighttype)
    {
        if ($flighttype === 'arrival') {
            $flighttype = true;
            $url = 'https://www.dus.com/en/flights/arrivals';
        } else {
            $flighttype = false;
            $url = 'https://www.dus.com/en/flights/departures';
        }

        // Ensure flight number has correct format (e.g., "EI 693" instead of "EI693")
        $flightnumber = preg_replace('/(\w{2})(\d{3})/', '$1 $2', $flight_number);

        // https://www.dus.com/api/sitecore/flightapi/SearchFlightsWithOutParams?lang=en&arrival=true&offset=0&codeshare=true&count=20&flightStartTime=2025-03-25T22:00:00%2B05:00&flightEndTime=2026-03-25T22:00:00%2B05:00&flightNumber=EI+698&showDetails=false
        // Send API request
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-requested-with' => 'XMLHttpRequest',
            'Accept' => 'application/json, text/plain, */*',
            'Referer' => $url,
            'Origin' => 'https://cmk.dus.com',
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36',
            'DNT' => '1',
        ])->post('https://www.dus.com/api/sitecore/flightapi/SearchFlightsWithOutParams', [
                    'lang' => 'en',
                    'arrival' => $flighttype,
                    'offset' => 0,
                    'codeshare' => true,
                    'count' => 20,
                    'flightStartTime' => $date_param,
                    'flightEndTime' => (new DateTime($date_param))->modify('+1 year')->format('Y-m-d'),
                    'flightNumber' => $flightnumber,
                    'showDetails' => false,
                ]);

        // Decode response
        $data = $response->json();

        // Check if flight data exists
        if (isset($data['data']['flights'][0]) && $data['data']['flights'][0]['flightDate'] == $date_param) {
            $gate = $data['data']['flights'][0]['gate'];
            $belt = $data['data']['flights'][0]['belt'];


            if ($flighttype) {
                return [
                    'terminal' => 1,
                    'gate' => is_array($belt) ? implode(', ', $belt) : $belt,
                    'type' => $flighttype ? 'arrivals' : 'departures'
                ];
            } else {
                return [
                    'terminal' => 1,
                    'gate' => is_array($gate) ? implode(', ', $gate) : $gate,
                    'type' => $flighttype ? 'arrivals' : 'departures'
                ];
            }



            // If multiple gates, join them into a string

        }

        return [
            'terminal' => '',
            'gate' => '',
            'type' => $flighttype ? 'arrivals' : 'departures'
        ];
    }
}



if (!function_exists('getStuttgartAirportData')) {
    function getStuttgartAirportData($date, $flightNumber, $flightType)
    {

        // Determine the correct API endpoint based on flight type
        $url = ($flightType === 'arrival')
            ? "https://www.stuttgart-airport.com/umbraco/api/ArrivalFlights/GetAll"
            : "https://www.stuttgart-airport.com/umbraco/api/DepartureFlights/GetAll";

        try {
            $client = new Client();
            $response = $client->get($url, [
                'query' => [
                    'culture' => 'en',
                    'limit' => 0,
                    'currentonly' => 'false'
                ]
            ]);
            // dd($response);
            $flights = json_decode($response->getBody()->getContents(), true);

            // Loop through the flights to find a match
            foreach ($flights as $flight) {
                // dd( trim($flight['airlineCode']) . trim($flight['flightNumber']) );
                $planDate = \DateTime::createFromFormat('l, j. F Y', $flight['planDate']);
                $flight['planDate'] = $planDate->format('Y-m-d');

                if (
                    isset($flight['planDate'], $flight['flightNumber'], $flight['airlineCode']) &&
                    trim($flight['planDate']) == $date &&
                    trim($flight['airlineCode']) . trim($flight['flightNumber']) == $flightNumber
                ) {
                    return [
                        'terminal' => $flight['terminal'] ?? '',
                        'gate' => $flight['gate'] ?? '', // Gate is not in response, set as empty
                        'type' => ($flightType === 'arrival') ? 'arrivals' : 'departures'
                    ];
                }
            }

            // If no matching flight is found
            return [
                'terminal' => '',
                'gate' => '',
                'type' => ($flightType === 'arrival') ? 'arrivals' : 'departures'
            ];
        } catch (RequestException $e) {
            return [
                'error' => 'Failed to fetch flight data',
                'message' => $e->getMessage()
            ];
        }
    }
}


// User Activities Store Function Here

function SaveUserVisitActivity(array $params)
{

    $defaults = [
        'moduleId' => null,
        'action' => null,
        'ipAddress' => null,
        'path' => null,
    ];


    $mergedParams = array_merge($defaults, $params);
    $user = \Auth::user();
    $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
    if (!$isSystemAdmin) {
        UserVisitActivity::create([
            'module_id' => $mergedParams['moduleId'],
            'user_id' => auth()->user()->id,
            'action' => $mergedParams['action'],
            'date' => now(),
            'path' => $mergedParams['path'],
            'ip_address' => $mergedParams['ipAddress'],
        ]);
    }
}

function SaveUserActivity(array $params)
{

    $defaults = [
        'moduleId' => null,
        'action' => null,
        'createdValue' => null,
        'updatedValue' => null,
        'name' => null,
        'staffId' => null,
        'airlineId' => null,
    ];


    $mergedParams = array_merge($defaults, $params);
    $user = \Auth::user();
    $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();

     if (!$isSystemAdmin) { 
        UserActivity::create([
            'module_id' => $mergedParams['moduleId'],
            'user_id' => auth()->user()->id,
            'action' => $mergedParams['action'],
            'created_value' => $mergedParams['createdValue'] ? json_encode($mergedParams['createdValue']) : null,
            'updated_value' => $mergedParams['updatedValue'] ? json_encode($mergedParams['updatedValue']) : null,
            'time' => now(),
            'name' => $mergedParams['name'],
            'staff_id' => $mergedParams['staffId'],
            'airline_id' => $mergedParams['airlineId'],
        ]);
     } 
}



//For Auto scheduler begin
if (!function_exists('getAirlineId')) {
    function getAirlineId($airlineCode)
    {
        $airline_id = 0;
        $airline = Airline::select('id')->where('iata', $airlineCode)->orWhere('icao', $airlineCode)->first();
        if (!empty($airline)) {
            $airline_id = $airline->id;
        } else {
            $airline_iata = null;
            $airline_icao = null;
            if (strlen($airlineCode) == 2) {
                $airline_iata = $airlineCode;
            } else {
                $airline_icao = $airlineCode;
            }
            $airline_id = Airline::create([
                'iata' => $airline_iata,
                'icao' => $airline_icao,
            ])->id ?? 0;
        }

        return $airline_id;
    }
}

if (!function_exists('getAirportDetail')) {
    function getAirportDetail($airportCode)
    {

        $airport = Airport::where('iata_code', $airportCode)->orWhere('icao_code', $airportCode)->first();
        if (empty($airport)) {
            $lastAirport = Airport::select('openflight_id')->orderBy('id', 'DESC')->first();

            $iata_code = null;
            $icao_code = null;
            if (strlen($airportCode) == 3) {
                $iata_code = $airportCode;
            } else {
                $icao_code = $airportCode;
            }
            $airport = Airport::create([
                'openflight_id' => !empty($lastAirport) ? ($lastAirport->openflight_id + 1) : 0,
                'iata_code' => $iata_code,
                'icao_code' => $icao_code,
            ]);
        }

        return $airport;
    }
}

if (!function_exists('getAircraftTypeId')) {
    function getAircraftTypeId($atCode, $airlineId, $source = null)
    {
        $aircraft_type_id = null;
        $aircraft_type = AircraftType::where('airline_id', $airlineId)
            ->where(function ($query) use ($atCode) {
                $query->where('icao', $atCode)
                    ->orWhere('iata_name', $atCode);
            })
            ->first();

        if (!empty($aircraft_type)) {
            $aircraft_type_id = $aircraft_type->id;
        } else {
            $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($atCode) {
                $q->where('icao', $atCode)
                    ->orWhere('iata', $atCode);
            })->first();
            if (!empty($mat)) {
                $aircraft_type = AircraftType::create([
                    'airline_id' => $airlineId,
                    'aircraft_type_master_id' => $mat->id,
                    'name' => $mat->name,
                    'icao' => $mat->icao,
                    'iata_name' => $mat->iata,
                    'creation_source' => $source,
                ]);
                if (!empty($aircraft_type)) {
                    $aircraft_type_id = $aircraft_type->id;
                }
            } else {
                $icao = null;
                $iata = null;
                if (strlen($atCode) == 3) {
                    $iata = $atCode;
                } else {
                    $icao = $atCode;
                }
                $mat = \App\Models\Admin\MasterAircraftType::create([
                    'icao' => $icao,
                    'iata' => $iata,
                ]);

                if (!empty($mat)) {
                    $aircraft_type = AircraftType::create([
                        'airline_id' => $airlineId,
                        'aircraft_type_master_id' => $mat->id,
                        'icao' => $mat->icao,
                        'iata' => $mat->iata,
                        'creation_source' => $source,
                    ]);
                    if (!empty($aircraft_type)) {
                        $aircraft_type_id = $aircraft_type->id;
                    }
                }
            }
        }

        return $aircraft_type_id;
    }
}

if (!function_exists('getFlightNumber')) {
    function getFlightNumber($flight_info, $airlineId, $departureAirport, $arrivalAirport)
    {
        $master_id = null;

        $flight_number = FlightNumber::where([
            'flight_info' => $flight_info,
            'airline_id' => $airlineId,
            'departure_airport_id' => $departureAirport,
            'arrival_airport_id' => $arrivalAirport,
        ])->first();

        if (!empty($flight_number)) {
            $master_id = $flight_number->id;
        } else {
            $flight_number = FlightNumber::create([
                'flight_info' => $flight_info,
                'airline_id' => $airlineId,
                'departure_airport_id' => $departureAirport,
                'arrival_airport_id' => $arrivalAirport,
            ]);
            if (empty($flight_number)) {
                $master_id = $flight_number->id;
            }
        }

        return $master_id;
    }
}
//For Auto scheduler end

if (!function_exists('syncAircraft')) {
    function syncAircraft()
    {
        $ac = Aircraft::whereNotNull('iata_code')->where('is_update', 0)->first();
        if (!empty($ac)) {
            if (!empty($ac->iata_code)) {
                $response = Http::withHeaders([
                    'x-rapidapi-host' => 'flightradar24-com.p.rapidapi.com',
                    'x-rapidapi-key' => '550a1cda1fmsh2b9e04f44b24353p104a7cjsn52fc97fc0488',
                ])->get('https://flightradar24-com.p.rapidapi.com/v2/flights/search', [
                            'query' => $ac->iata_code,
                        ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['results'][0]['detail'])) {
                        $aircraftData = "";
                        if (count($data['results']) == 2) {
                            $aircraftData = ($data['results'][1]['detail']) ?? null;
                        } else {
                            $aircraftData = ($data['results'][0]['detail']) ?? null;
                        }
                        if ($aircraftData) {
                            $hex_code = $aircraftData['hex'] ?? null;
                            $ac_type = $aircraftData['equip'] ?? null;
                            if (!empty($ac_type)) {
                                $aricraft_type = AircraftType::where("icao", $ac_type)->first();
                                if (!empty($aricraft_type)) {
                                    $r = $ac->update([
                                        'aircraft_type_id' => $aricraft_type->id,
                                        // 'hex_code' => $hex_code
                                    ]);
                                    if ($r) {
                                        $ac->update(['is_update' => 1]);
                                    } else {
                                        $ac->update(['is_update' => 7]);
                                    }
                                } else {
                                    $mat = \App\Models\Admin\MasterAircraftType::where(function ($q) use ($ac_type) {
                                        $q->where('icao', $ac_type)
                                            ->orWhere('iata', $ac_type);
                                    })->first();
                                    if (!empty($mat)) {
                                        $aricraft_type = AircraftType::create([
                                            'airline_id' => $ac->airline_id,
                                            'aircraft_type_master_id' => $mat->id,
                                            'name' => $mat->name,
                                            'icao' => $mat->icao,
                                            'iata_name' => $mat->iata,
                                        ]);
                                        if (!empty($aricraft_type)) {
                                            $r = $ac->update([
                                                'aircraft_type_id' => $aricraft_type->id,
                                                // 'hex_code' => $hex_code
                                            ]);
                                            if ($r) {
                                                $ac->update(['is_update' => 1]);
                                            } else {
                                                $ac->update(['is_update' => 7]);
                                            }
                                        } else {
                                            $ac->update(['is_update' => 9]);
                                        }
                                    } else {
                                        $icao = null;
                                        $iata = null;
                                        if (strlen($ac_type) == 3) {
                                            $iata = $ac_type;
                                        } else {
                                            $icao = $ac_type;
                                        }
                                        $mat = \App\Models\Admin\MasterAircraftType::create([
                                            'icao' => $icao,
                                            'iata' => $iata,
                                        ]);

                                        if (!empty($mat)) {
                                            $aricraft_type = AircraftType::create([
                                                'airline_id' => $ac->airline_id,
                                                'aircraft_type_master_id' => $mat->id,
                                                'icao' => $mat->icao,
                                                'iata' => $mat->iata,
                                            ]);
                                            if (!empty($aricraft_type)) {
                                                $r = $ac->update([
                                                    'aircraft_type_id' => $aricraft_type->id,
                                                    // 'hex_code' => $hex_code
                                                ]);
                                                if ($r) {
                                                    $ac->update(['is_update' => 1]);
                                                } else {
                                                    $ac->update(['is_update' => 7]);
                                                }
                                            } else {
                                                $ac->update(['is_update' => 11]);
                                            }
                                        } else {
                                            $ac->update(['is_update' => 10]);
                                        }
                                    }
                                }
                            } else {
                                $ac->update(['is_update' => 5]);
                            }
                        } else {
                            $ac->update(['is_update' => 4]);
                        }
                    } else {
                        $ac->update(['is_update' => 3]);
                    }
                } else {
                    $ac->update(['is_update' => 2]);
                }
            } else {
                $ac->update(['is_update' => 8]);
            }
        }
    }
}

if (!function_exists('getCompartmentColor')){

    function getCompartmentColor($compartment) {
        switch ($compartment) {
            case 'X': return 'blue';
            case 'BY0': case 'BY2': case 'BY8': return 'green';
            case 'BT0': case 'BT1': case 'BT3': case 'BT8': case 'BTe': return 'purple';
            case 'BS': case 'BOM': return 'gray';
            default: return 'border'; // fallback
        }
    }
}

if (!function_exists('mapCompartmentCode')) {
    /**
     * Map compartment codes to human-readable descriptions
     * 
     * @param string|null $compartmentCode
     * @return string
     */
    function mapCompartmentCode($compartmentCode)
    {
        if (empty($compartmentCode) || $compartmentCode === '-') {
            return '-';
        }

        // Handle complex codes with multiple parts (e.g., "BT/218/BU1", "BC/313/BSO")
        $parts = explode('/', $compartmentCode);
        $mainCode = $parts[0];
        
        // Extract base code and number for numbered codes (e.g., BY2 -> BY, BS2 -> BS)
        $baseCode = preg_replace('/\d+$/', '', $mainCode);
        
        // Primary code mappings
        $primaryMappings = [
            'C' => 'Cargo',
            'B' => 'Baggage',
            'M' => 'Mail',
            'X' => 'Empty',
            'S' => 'Stores/Catering',
            'U' => 'Unaccompanied Baggage',
            'D' => 'Deadload',
            'E' => 'Excess Baggage',
            'L' => 'Live Animals',
            'R' => 'Dangerous Goods',
            'H' => 'Human Remains',
            'V' => 'Valuable Cargo',
            'F' => 'Freight',
        ];

        // Sub-code mappings for baggage types
        $subCodeMappings = [
            'BC' => 'Cabin Baggage',
            'BS' => 'Standard Baggage',
            'BT' => 'Transfer Baggage',
            'BTe' => 'Transfer Baggage (Excess)',
            'BU' => 'Unaccompanied Baggage',
            'BY' => 'Beyond Baggage',
            'BX' => 'Excess Baggage',
            'BB' => 'Bulk Baggage',
            'BOM' => 'Baggage on Manifest',
            'BYO' => 'Beyond Baggage (Outbound)',
            'BSO' => 'Standard Baggage (Outbound)',
            'BTO' => 'Transfer Baggage (Outbound)',
            'BTeO' => 'Transfer Baggage (Outbound) (Excess)',
            'BM2' => 'Bulk Mail',
        ];

        // Cargo sub-codes
        $cargoSubCodes = [
            'CC' => 'Consolidated Cargo',
            'CP' => 'Priority Cargo',
            'CV' => 'Valuable Cargo',
            'CR' => 'Radioactive Cargo',
            'CM' => 'Mail in Cargo',
            'CB' => 'Bulk Cargo',
        ];

        // Mail sub-codes
        $mailSubCodes = [
            'MP' => 'Priority Mail',
            'MR' => 'Registered Mail',
            'MS' => 'Standard Mail',
            'MX' => 'Express Mail',
        ];

        // Check for exact matches first
        if (isset($primaryMappings[$mainCode])) {
            return $primaryMappings[$mainCode];
        }

        // Check sub-codes
        if (isset($subCodeMappings[$mainCode])) {
            return $subCodeMappings[$mainCode];
        }

        if (isset($cargoSubCodes[$mainCode])) {
            return $cargoSubCodes[$mainCode];
        }

        if (isset($mailSubCodes[$mainCode])) {
            return $mailSubCodes[$mainCode];
        }

        // Check base codes for numbered variants (BY0, BY1, BY2, etc.)
        if (isset($subCodeMappings[$baseCode])) {
            $number = str_replace($baseCode, '', $mainCode);
            return $subCodeMappings[$baseCode] . ($number !== '' ? " (Group $number)" : '');
        }

        if (isset($primaryMappings[$baseCode])) {
            $number = str_replace($baseCode, '', $mainCode);
            return $primaryMappings[$baseCode] . ($number !== '' ? " (Group $number)" : '');
        }

        // Handle special patterns
        if (preg_match('/^VR\d+$/', $mainCode)) {
            return 'Version/Revision';
        }

        if ($mainCode === 'SI') {
            return 'Supplementary Info';
        }

        // Handle codes with special suffixes like .HUM, .VR
        if (strpos($mainCode, '.') !== false) {
            $codeParts = explode('.', $mainCode);
            $baseCodePart = $codeParts[0];
            $suffix = $codeParts[1] ?? '';
            
            $baseMeaning = mapCompartmentCode($baseCodePart);
            
            $suffixMappings = [
                'HUM' => 'Human Remains',
                'VR' => 'Version/Revision',
                'PEP' => 'Priority/Express',
            ];
            
            $suffixMeaning = $suffixMappings[$suffix] ?? $suffix;
            
            return $baseMeaning !== $baseCodePart ? "$baseMeaning ($suffixMeaning)" : "$mainCode";
        }

        // For complex codes with multiple parts, try to decode the first meaningful part
        if (count($parts) > 1) {
            $firstPartMeaning = mapCompartmentCode($parts[0]);
            if ($firstPartMeaning !== $parts[0]) {
                return $firstPartMeaning . ' (Complex)';
            }
        }

        // Return original code if no mapping found
        return $compartmentCode;
    }
}

