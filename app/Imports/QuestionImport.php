<?php

namespace App\Imports;

use App\Models\Question;
// use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
// use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;


// class QuestionImport implements ToCollection, WithHeadingRow, SkipsOnFailure, WithValidation
class QuestionImport implements ToCollection, WithHeadingRow
{
    // use Importable, SkipsFailures;
    use Importable;

    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection(Collection $rows)
    {
        $subject_code = $this->request->subject_code;
        $chapter_code = $this->request->chapter_code;

        foreach ($rows as $row) {
            try {
                Question::create([
                    'question' => $row['question'],
                    'option1' => $row['option1'],
                    'option2' => $row['option2'],
                    'option3' => $row['option3'],
                    'option4' => $row['option4'],
                    'solution' => '',
                    'answer' => $row['answer'],
                    'subject_code' => $subject_code,
                    'chapter_code' => $chapter_code,
                    'user_id' => Auth::user()->id,
                ]);
            } catch (\Exception $e) {
                // Log or handle errors here; you can also skip the invalid row
                // \Log::error('Error importing row: ', $row);
                return null; // Returning null skips this row
            }
        }

    }

    // public function rules(): array
    // {
    //     return [
    //         'question' => 'required|string',
    //         //'option1'  => 'required|string',
    //     ];
    // }

    // /**
    //  * Handle errors/failures during the import
    //  *
    //  * @param \Maatwebsite\Excel\Validators\Failure[] $failures
    //  */
    // public function onFailure(Failure ...$failures)
    // {
    //     // You can log failures or return specific error messages
    //     foreach ($failures as $failure) {
    //         \Log::error('Import failure', [
    //             'row' => $failure->row(),
    //             'errors' => $failure->errors(),
    //         ]);
    //     }
    // }
}
