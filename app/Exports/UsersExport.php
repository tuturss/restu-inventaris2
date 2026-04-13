<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, withHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::all()->map( function($u, $index) {
            $defaultPwd = substr($u->email,0,4) . ($index + 1);

            if(Hash::check($defaultPwd, $u->password)) {
                $passwordToShow = $defaultPwd;
            } else {
                $passwordToShow = 'This Account Has Been Updated';
            }

            return [
                'name' => $u->name,
                'email' => $u->email,
                'password' => $passwordToShow,
             ];
        });
    }

    public function headings(): array
    {
        return [
            'name', 'email', 'password'
        ];
    }
}
