<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class AttendanceExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $attendance_date = $this->request->attendance_date;

        $subject_code = $this->request->subject_code;
        $attendences = Attendance::where('subject_code', '=', $subject_code)
            ->whereDate('attendance_date', '=', date("Y-m-d", strtotime($attendance_date)))
            ->get();
        $output = [];

        foreach ($attendences as $attendence) {
            $output[] = [
                $attendence->name,
                $attendence->roll_no,
                \App\Http\Controllers\ParameterController::subject_name($attendence->subject_code),
                date("d-m-Y", strtotime($attendence->attendance_date)),
                date("h-i-sa", strtotime($attendence->created_at)),
            ];
        }
        return collect($output);
    }

    public function headings(): array
    {
        return [
            'Roll No',
            'Student Name',
            'Subject Name',
            'Attendance Date',
            'Attendance Time',
        ];
    }
}
