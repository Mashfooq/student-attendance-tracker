@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Today's Attendance - {{ $today->format('F j, Y') }}</h1>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
</div>

@if($students->count() > 0)
    <div class="card">
        <div class="card-body">
            <form action="{{ route('attendance.store-today') }}" method="POST">
                @csrf
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Roll Number</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->roll_number }}</td>
                                    <td>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="attendance[{{ $student->id }}]" 
                                                   id="present_{{ $student->id }}" 
                                                   value="present"
                                                   {{ isset($attendances[$student->id]) && $attendances[$student->id]->status === 'present' ? 'checked' : '' }}
                                                   required>
                                            <label class="form-check-label" for="present_{{ $student->id }}">
                                                Present
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="attendance[{{ $student->id }}]" 
                                                   id="absent_{{ $student->id }}" 
                                                   value="absent"
                                                   {{ isset($attendances[$student->id]) && $attendances[$student->id]->status === 'absent' ? 'checked' : '' }}
                                                   required>
                                            <label class="form-check-label" for="absent_{{ $student->id }}">
                                                Absent
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Save Attendance</button>
                </div>
            </form>
        </div>
    </div>
@else
    <div class="alert alert-info">
        No students found. <a href="{{ route('students.create') }}">Add students first</a> before marking attendance.
    </div>
@endif
@endsection
