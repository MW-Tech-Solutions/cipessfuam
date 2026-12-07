@extends('layouts.portal')

@section('title', 'Official Course Registration Form')
@section('page_title', 'Official Course Registration Form')
@section('page_subtitle', 'Printable semester / module course registration record')

@section('content')
<div class="d-flex justify-content-end mb-3 no-print gap-2">
    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <button type="button" onclick="window.print()" class="btn btn-ipess btn-sm"><i class="bi bi-printer me-1"></i>Print Course Form</button>
</div>

<div class="ipess-card print-sheet p-4 p-md-5 mx-auto" style="max-width: 860px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom border-2 border-success">
        <x-logo-ipess height="48" />
        <x-logo-jostum height="42" />
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-forest text-uppercase mb-1">Official Course Registration Form</h5>
        <div class="small text-muted">Academic Session: {{ $enrollment->academic_session }}</div>
    </div>

    <div class="row g-2 small mb-4 p-3 bg-light rounded border">
        <div class="col-md-6"><strong>Student / Trainee Name:</strong> {{ $enrollment->user->name }}</div>
        <div class="col-md-6"><strong>Matric / Trainee ID:</strong> {{ $enrollment->matric_or_trainee_id }}</div>
        <div class="col-md-6"><strong>Track:</strong> {{ $enrollment->academicTrack->track_code }} — {{ $enrollment->academicTrack->title }}</div>
        <div class="col-md-6"><strong>Unit:</strong> {{ $enrollment->unit->name }}</div>
    </div>

    <table class="table table-bordered small align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Course Code</th>
                <th>Course Title</th>
                <th>Semester / Module</th>
                <th>Credit Units</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollment->courseRegistrations as $idx => $reg)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="fw-semibold">{{ $reg->course->course_code }}</td>
                    <td>{{ $reg->course->course_title }}</td>
                    <td>{{ $reg->course->semester }}</td>
                    <td>{{ $reg->course->credit_units }}</td>
                    <td class="text-uppercase">{{ $reg->status }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="table-light fw-bold">
                <td colspan="4" class="text-end">Total Credit Units Registered:</td>
                <td colspan="2">{{ $enrollment->courseRegistrations->sum(fn($r) => $r->course->credit_units) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-5 pt-4 small">
        <div class="col-6">
            <div class="border-top pt-2">Student Signature &amp; Date</div>
        </div>
        <div class="col-6">
            <div class="border-top pt-2">Unit Coordinator Approval &amp; Stamp</div>
        </div>
    </div>
</div>
@endsection
