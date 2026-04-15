<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\withHeadings;
use Maatwebsite\Excel\Concerns\withMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class UsersExport implements FromCollection, withHeadings, withMapping, WithEvents
{
    private $rowCount = 0;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::all();
    }

    public function headings(): array{
        return [
            'No',
            'Name',
            'Email',
            'Role',
            'Password Status'
        ];
    }

    public function map($user): array{

        $isDefault = Hash::check(substr($user->email, 0, 4), $user->password);
    
        $password_status = $isDefault ? 'Default Password' : 'Changed Password';
        
        $this->rowCount++;
        
        return [
            $this->rowCount,
            $user->name,
            $user->email,
            $user->role,
            $password_status
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->setCellValue('A1', 'User List');
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
            },
        ];
    }
}
