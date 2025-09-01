<?php

namespace App\Imports;

use App\Models\Summary_assesment;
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

class Summary_assesmentImport implements  ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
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
$questionId = $row['question_id'];
$totalPoint = $row['total_point'];
$startAt = $row['start_at'];
$endAt = $row['end_at'];

            $inserted = null;
            if ( isset($id) ) {
                $inserted = Summary_assesment::updateOrCreate(
                    [
                        'id' => $id,
],
                    [
                        'participant_id' => $participantId,
'user_id' => $userId,
'question_id' => $questionId,
'total_point' => $totalPoint,
'start_at' => $startAt,
'end_at' => $endAt,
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
