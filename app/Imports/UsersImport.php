<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
public function model(array $row)
{
    if (empty($row['first_name'])) return null;

    return new User([
        "first_name"    => $row['first_name'],
        "last_name"     => $row['last_name'] ?? null,
        "uid"           => Str::slug($row['first_name'].'-'.$row['last_name']),
        "email"         => $row['email'],
        "mobile_number" => $row['mobile_number'] ?? null,
        "role_id"       => 2,
        "status"        => 1,
        "password"      => Hash::make('password'),
    ]);

        // Delete Any Existing Role
        DB::table('model_has_roles')->where('model_id',$user->id)->delete();

        // Assign Role To User
        $user->assignRole($user->role_id);

        return $user;
    }
}
