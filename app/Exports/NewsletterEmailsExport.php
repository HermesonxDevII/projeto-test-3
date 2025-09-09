<?php

namespace App\Exports;

use App\Models\NewsletterEmail;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMapping;

class NewsletterEmailsExport implements FromCollection, WithHeadings, WithColumnFormatting, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return NewsletterEmail::select('created_at','email')->get();
    }

    public function headings(): array
    {
        return [
            'Data',
            'E-mail',
        ];
    }
    
    public function map($newsletter): array
    {
        return [
            Date::dateTimeToExcel($newsletter->created_at),
            $newsletter->email,
        ];
    }
    
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
