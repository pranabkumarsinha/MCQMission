<?php

namespace App\Exports;

use App\Models\Output;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class OutputExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $test_id = $this->request->test_id;

        $outputs = Output::where('test_id', '=', $test_id)
            ->get();
        $data = [];

        foreach ($outputs as $output) {
            $data[] = [
                $output->test_name,
                $output->roll_no,
                $output->name,
                $output->mobile,
                \App\Http\Controllers\ParameterController::subject_name($output->subject_code),
                $output->qno,
                $output->correct,
                $output->incorrect,
                $output->marks,
                $output->created_at,
            ];
        }
        return collect($data);
        //return Output::all();
    }

    /*
    public function map($row): array{
        $fields = [
            $row->test_name,
            $row->roll_no,
            $row->name,
            $row->mobile,
            \App\Http\Controllers\ParameterController::subject_name($row->subject_code),
            $row->qno,
            $row->correct,
            $row->incorrect,
            $row->marks,
            $row->created_at,
        ];
        return $fields;
    }
    */

    public function headings(): array
    {
        return [
            'Test Name',
            'Roll No',
            'Student Name',
            'Mobile',
            'Subject Name',
            'No. of Questions',
            'Correct',
            'Incorrect',
            'Marks',
            'Created at',
        ];
    }
}
