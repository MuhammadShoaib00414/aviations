<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class ACDMMessageParser
{
    private $message;
    public function __construct($message)
    {
        $this->message = $message;
    }
    public function parse()
    {
        $lines = explode("\n", $this->message);
        $data = ['message_type' => '', 'callsign' => ''];
        foreach ($lines as $line) {
            $line = trim($line);

            if (preg_match('/^-ARCID (\w+)$/', $line, $matches)) {
                $data['message_type'] = 'ACDM';
                $data['callsign'] = $matches[1];
            }
        }
        return $data;
    }
}
