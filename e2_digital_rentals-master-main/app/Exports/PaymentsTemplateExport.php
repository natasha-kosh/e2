<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsTemplateExport implements WithHeadings
{
    public function headings(): array
    {
        return [
            'PAYMENT DATE',
            'AMOUNT',
            'PAYMENT METHOD',
            'HOUSE NO',
            'TRANSACTION REFERENCE',
            'NOTES',
        ];
    }
}
