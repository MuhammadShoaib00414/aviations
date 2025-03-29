<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ProxyHelper
{
    // Check if IP is using a proxy by querying multiple services
    public static function isUsingProxy($ip)
    {
        // ip-api.com
        $response1 = Http::get("http://ip-api.com/json/{$ip}?fields=proxy");
        $data1 = $response1->json();

        if (isset($data1['proxy']) && $data1['proxy'] == true) {
            return true; // Proxy detected by ip-api
        }

        // ipinfo.io
        $apiKey = 'your_ipinfo_api_key'; // Add your ipinfo API key here
        $response2 = Http::get("https://ipinfo.io/{$ip}/json?token={$apiKey}");
        $data2 = $response2->json();

        if (isset($data2['bogon']) && $data2['bogon'] == true) {
            return true; // Proxy detected by ipinfo.io
        }

        // ProxyCheck.io
        $apiKey2 = 'your_proxycheck_api_key'; // Replace with your ProxyCheck.io API key
        $response3 = Http::get("https://proxycheck.io/v2/{$ip}?key={$apiKey2}&vpn=1&asn=1");
        $data3 = $response3->json();

        if (isset($data3['proxycheck'][$ip]['is_proxy']) && $data3['proxycheck'][$ip]['is_proxy'] == 'yes') {
            return true; // Proxy detected by ProxyCheck.io
        }

        // If no proxy detected, return false
        return false;
    }
}

