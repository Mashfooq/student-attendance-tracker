@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Attendance Report - {{ $student->name }}</h1>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Student Information</h5>
                <p><strong>Name:</strong> {{ $student->name }}</p>
                <p><strong>Roll Number:</strong> {{ $student->roll_number }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Attendance Summary</h5>
                @php
                    $totalDays = $attendances->count();
                    $presentDays = $attendances->where('status', 'present')->count();
                    $absentDays = $attendances->where('status', 'absent')->count();
                    $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
                @endphp
                <p><strong>Total Days:</strong> {{ $totalDays }}</p>
                <p><strong>Present:</strong> {{ $presentDays }}</p>
                <p><strong>Absent:</strong> {{ $absentDays }}</p>
                <p><strong>Attendance Rate:</strong> {{ $attendancePercentage }}%</p>
            </div>
        </div>
    </div>
</div>

@if($attendances->count() > 0)
    <div class="card">
        <div class="card-header">
            <h5>Attendance History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Day</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->date->format('F j, Y') }}</td>
                                <td>
                                    @if($attendance->status === 'present')
                                        <span class="badge bg-success">Present</span>
                                    @else
                                        <span class="badge bg-danger">Absent</span>
                                    @endif
                                </td>
                                <td>{{ $attendance->date->format('l') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info">
        No attendance records found for this student.
    </div>
@endif
@endsection
