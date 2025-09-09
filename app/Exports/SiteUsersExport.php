<?php

namespace App\Exports;

use App\Models\User;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMapping;

class SiteUsersExport implements FromCollection, WithHeadings, WithColumnFormatting, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('created_at','name','email')
            ->where('role_id', 2)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Data',
            'Nome',
            'E-mail',
        ];
    }

    public function map($siteUser): array
    {
        return [
            Date::dateTimeToExcel($siteUser->created_at),
            $siteUser->name,
            $siteUser->email,
        ];
    }
    
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
