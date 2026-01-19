<?php

namespace App\Http\Controllers;

use App\Models\EventAttendee;

class PrintLabelController extends Controller
{
    public function attendeeLabel(int $id)
    {
        $attendee = EventAttendee::findOrFail($id);

        return view('print.attendee_label', compact('attendee'));
    }
}
