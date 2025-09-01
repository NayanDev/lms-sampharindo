<?php

namespace App\Imports;

use App\Models\Question;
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

class QuestionImport implements  ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use Importable; //SkipsFailures;

    public function __construct($attrs = [])
    {
        // $this->insert_or_update = $attrs['insert_or_update'];
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $content = $row['content'];
$type = $row['type'];
$aspect = $row['aspect'];
$department = $row['department'];
$eventId = $row['event_id'];

            $inserted = null;
            if ( isset($code) ) {
                $inserted = Question::updateOrCreate(
                    [
                        'code' => $code,
],
                    [
                        'content' => $content,
'type' => $type,
'aspect' => $aspect,
'department' => $department,
'event_id' => $eventId,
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
