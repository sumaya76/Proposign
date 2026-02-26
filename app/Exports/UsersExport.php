<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('id', 'first_name', 'last_name', 'email', 'mobile_number', 'status')->get()->map(function ($user) {
            return [
                'ID' => $user->id,
                'First Name' => $user->first_name,
                'Last Name' => $user->last_name,
                'Email' => $user->email,
                'Mobile Number' => $user->mobile_number,
                'Status' => $user->status,
            ];
        });
    }
}
