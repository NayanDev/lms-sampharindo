<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    private $title;
    private $generalUri;

    public function __construct()
    {
        $this->title = 'Presence';
        $this->generalUri = 'presence';
    }


    public function index()
    {
        $data['title'] = $this->title;

        return view('backend.idev.presence', $data);
    }


    public function apiPresence()
    {
        $eventId = request('event_id');
        $mode = request('mode');
        $ordering = '';

        if ($mode == 'Check In') {
            $ordering = 'check_in_at';
        }
        if ($mode == 'Check Out') {
            $ordering = 'check_out_at';
        }

        $participants = Participant::where('event_id', $eventId)
                        ->orderBy($ordering, 'desc')
                        ->select('id', 'name', $ordering.' AS waktu')
                        ->get();

        return $participants;
    }


    public function submitPresence(Request $request)
    {
        $mode = $request->mode;
        $eventId = $request->event_id;
        $code = $request->code;
        
        DB::beginTransaction();
        try {
            $participant = Participant::where('event_id', $eventId)
                        ->where('code', $code)
                        ->first();

            if($participant){
                if ($mode == 'Check In' && !$participant->check_in_at) {
                    $participant->check_in_at = now();
                }
                if ($mode == 'Check Out' && !$participant->check_out_at) {
                    $participant->check_out_at = now();
                }

                $participant->save();
                
                DB::commit();

                return response()->json([
                    'status' => true,
                    'alert' => 'success',
                    'message' => 'Anda telah melakukan '.$mode,
                    'data' => $participant
                ], 200);
            }else{
                return response()->json([
                    'status' => false,
                    'alert' => 'danger',
                    'message' => 'Anda tidak terdaftar pada event ini!',
                ], 200);
            }
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}