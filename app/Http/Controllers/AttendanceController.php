<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display today's attendance
     */
    public function today(): View
    {
        $students = Student::all();
        $today = Carbon::today();
        $attendances = Attendance::where('date', $today)->get()->keyBy('student_id');
        
        return view('attendance.today', compact('students', 'attendances', 'today'));
    }

    /**
     * Store today's attendance
     */
    public function storeToday(Request $request): RedirectResponse
    {
        $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent'
        ]);

        $today = Carbon::today();

        foreach ($request->attendance as $studentId => $status) {
            // Check if attendance already exists for this student on this date
            $existingAttendance = Attendance::where('student_id', $studentId)
                ->where('date', $today)
                ->first();

            if ($existingAttendance) {
                // Update existing attendance
                $existingAttendance->update(['status' => $status]);
            } else {
                // Create new attendance
                Attendance::create([
                    'student_id' => $studentId,
                    'date' => $today,
                    'status' => $status
                ]);
            }
        }

        return redirect()->route('attendance.today')
            ->with('success', 'Attendance marked successfully for today.');
    }

    /**
     * Display attendance report for a specific student
     */
    public function show(string $studentId): View
    {
        $student = Student::findOrFail($studentId);
        $attendances = $student->attendances()->orderBy('date', 'desc')->get();
        
        return view('attendance.show', compact('student', 'attendances'));
    }
}
