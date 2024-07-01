<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTimeRange implements ValidationRule
{
    protected $day;
    protected $times;

    public function __construct($day, $times)
    {
        $this->day = $day;
        $this->times = $times;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $timeRanges = $this->times;

        foreach ($timeRanges as $timeIndex => $time) {
            $from = $time['from'];
        	$to = $time['to'];
            // if (empty($time['from']) || empty($time['to'])) {
            //     // $fail("The time ranges for {$this->day} must have both from and to times.");
            //     return;
            // }

            // Check if either 'from' or 'to' is null while the other has a value
            if ((is_null($from) && !is_null($to)) || (!is_null($from) && is_null($to))) {
                $fail("Either both from and to times must have values or both should be null for {$this->day}.");
                return;
            }

            if (!is_null($from) && !is_null($to)) {
                if (strtotime($from) >= strtotime($to)) {
                    $fail("The from time must be before the to time for {$this->day}.");
                    return;
                }
        
                // Check for overlapping time ranges
                foreach ($timeRanges as $otherIndex => $otherTime) {
                    if ($timeIndex !== $otherIndex && !is_null($otherTime['from']) && !is_null($otherTime['to'])) {
                        if (strtotime($from) < strtotime($otherTime['to']) &&
                            strtotime($to) > strtotime($otherTime['from'])) {
                            $fail("The time ranges for {$this->day} are overlapping.");
                            return;
                        }
                    }
                }
            }
        }
    }
}