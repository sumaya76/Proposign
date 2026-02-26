<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class TrafficLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'ip', 'url', 'method', 'user_agent', 'location',
    ];

    protected $appends = ['user_info', 'geo_location'];

    public function getUserInfoAttribute()
    {
        return $this->user_id
            ? User::where('id', $this->user_id)->orWhere('email', $this->user_id)->first()
            : null;
    }

    public function getGeoLocationAttribute()
    {
        // $ip = in_array($this->ip, ['127.0.0.1', '::1']) ? '103.79.216.127' : $this->ip;
        // try {
        //     $response = Http::get("http://ip-api.com/json/{$ip}");
        //     if ($response->json()['status'] == 'success') {
        //         $loc = $response->json();
        //         if (isset($loc['city']) && isset($loc['country'])) {
        //             return "{$loc['city']}, {$loc['regionName']}, {$loc['country']}";
        //         }
        //     } else {
        //         return 'Failed to fetch IP address';
        //     }
        // } catch (\Throwable $e) {
            return 'Failed to fetch IP address';
        // }
    }
}
