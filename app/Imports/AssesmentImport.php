<?php

namespace App\Imports;

use App\Models\Assesment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Maatwebsite\Excel\Row;

// HeadingRowFormatter::default('none');

class AssesmentImport implements  ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use Importable; //SkipsFailures;

    public function __construct($attrs = [])
    {
        // $this->insert_or_update = $attrs['insert_or_update'];
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $participantId = $row['participant_id'];
$userId = $row['user_id'];
$answerId = $row['answer_id'];
$questionId = $row['question_id'];
$point = $row['point'];

            $inserted = null;
            if ( isset($id) ) {
                $inserted = Assesment::updateOrCreate(
                    [
                        'id' => $id,
],
                    [
                        'participant_id' => $participantId,
'user_id' => $userId,
'answer_id' => $answerId,
'question_id' => $questionId,
'point' => $point,
]
                );
            }
        }
    }


    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
