@extends('admin.master')

@section('view_appointments')
    <div class="container mt-5">
        <h2 class="text-center mb-4 text-light fw-bold">Appointments List</h2>

        <div class="d-flex justify-content-center">
            <div class="table-responsive shadow-lg rounded-4" style="max-width: 1100px;">
                <table class="table table-dark table-hover align-middle text-center mb-0 rounded-4 overflow-hidden">
                    <thead style="background: linear-gradient(90deg, #2a2d3e, #3b3f58);">
                        <tr>
                            <th class="text-info">Name</th>
                            <th class="text-info">Email</th>
                            <th class="text-info">Phone</th>
                            <th class="text-info">Date</th>
                            <th class="text-info">Speciality</th>
                            <th class="text-info">Description</th>
                            <th class="text-info">Status</th>
                            <th class="text-info">Change Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment)
                            <tr>
                                <td class="fw-bold text-light">{{ $appointment->full_name }}</td>
                                <td class="text-muted">{{ $appointment->email_address }}</td>
                                <td class="text-muted">{{ $appointment->phone_number }}</td>
                                <td class="text-light">
                                    {{ \Carbon\Carbon::parse($appointment->submission_date)->format('d M Y - h:i A') }}
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                        {{ $appointment->speicality }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $appointment->description ?? '—' }}</td>
                                <td>
                                    @if ($appointment->status === 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                    @elseif ($appointment->status === 'accepted')
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Accepted</span>
                                    @elseif ($appointment->status === 'rejected')
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Rejected</span>
                                    @else
                                        <span
                                            class="badge bg-secondary px-3 py-2 rounded-pill">{{ $appointment->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('changestatus', $appointment->id) }}"
                                        class="d-flex align-items-center gap-2">
                                        @csrf
                                        <select name="status"
                                            class="form-select form-select-sm rounded-pill bg-dark text-light border-secondary">
                                            <option disabled selected>Change...</option>
                                            <option value="pending">Pending</option>
                                            <option value="accepted">Accept</option>
                                            <option value="rejected">Reject</option>
                                        </select>
                                        <button type="submit"
                                            class="btn btn-sm btn-info rounded-pill px-3 text-dark fw-bold">
                                            Save
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
