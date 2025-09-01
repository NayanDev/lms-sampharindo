<?php

namespace App\Imports;

use App\Models\Event;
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

class EventImport implements  ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use Importable; //SkipsFailures;

    public function __construct($attrs = [])
    {
        // $this->insert_or_update = $attrs['insert_or_update'];
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $code = $row['code'];
$name = $row['name'];
$description = $row['description'];
$image = $row['image'];
$participant = $row['participant'];
$startAt = $row['start_at'];
$endAt = $row['end_at'];
$department = $row['department'];
$topic = $row['topic'];
$timer = $row['timer'];
$createdBy = $row['created_by'];
$updatedBy = $row['updated_by'];

            $inserted = null;
            if ( isset($code) ) {
                $inserted = Event::updateOrCreate(
                    [
                        'code' => $code,
],
                    [
                        'code' => $code,
'name' => $name,
'description' => $description,
'image' => $image,
'participant' => $participant,
'start_at' => $startAt,
'end_at' => $endAt,
'department' => $department,
'topic' => $topic,
'timer' => $timer,
'created_by' => $createdBy,
'updated_by' => $updatedBy,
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
