<?php

namespace App\Imports;

use App\Models\Participant;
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

class ParticipantImport implements  ToCollection, WithHeadingRow, WithBatchInserts, WithChunkReading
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
$eventId = $row['event_id'];
$userId = $row['user_id'];
$name = $row['name'];
$department = $row['department'];
$checkInAt = $row['check_in_at'];
$checkOutAt = $row['check_out_at'];

            $inserted = null;
            if ( isset($code) ) {
                $inserted = Participant::updateOrCreate(
                    [
                        'code' => $code,
],
                    [
                        'code' => $code,
'event_id' => $eventId,
'user_id' => $userId,
'name' => $name,
'department' => $department,
'check_in_at' => $checkInAt,
'check_out_at' => $checkOutAt,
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
