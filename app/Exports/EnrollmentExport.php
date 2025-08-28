<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use App\Models\Enrollment\Enrollment;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;


class EnrollmentExport implements FromView, WithEvents
{
    use RegistersEventListeners;

    protected $enrollments;

    public function __construct($enrollments)
    {
        $this->enrollments = $enrollments;
    }

    public static function afterSheet(AfterSheet $event)
    {
        $default_font_style = [
            'font' => ['name' => 'Pyidaungsu', 'size' => 13]
        ];

        $active_sheet = $event->sheet->getDelegate();
        $active_sheet->getStyle($active_sheet->calculateWorksheetDimension())->applyFromArray($default_font_style);
        $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(5);
        $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(30);
        $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(30);
        $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(30);
        $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(40);
        $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(30);
        $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(35);
        $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(35);
        $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(40);
    }
    
    public function view(): View
    {
        return view('pages.exports.student-card-export', [
            'enrollments' => $this->enrollments
        ]);
    }
}
