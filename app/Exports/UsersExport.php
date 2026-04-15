<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\withHeadings;
use Maatwebsite\Excel\Concerns\withMapping;

class UsersExport implements FromCollection, withHeadings, withMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::all();
    }

    public function headings(): array{
        return [
            'Name',
            'Email',
            'Role',
            'Password Status'
        ];
    }

    public function map($user): array{

        $isDefault = Hash::check(substr($user->email, 0, 4), $user->password);
    
        $password_status = $isDefault ? 'Default Password' : 'Changed Password';
        return [
            $user->name,
            $user->email,
            $user->role,
            $password_status
        ];
    }
}
