@extends('admin.master')

@section('view_doctors')
    <div class="container mt-8">
        <h2 class="text-center mb-4">Doctors List</h2>

        <div class="d-flex justify-content-center">
            <div class="table-responsive" style="max-width: 1000px;">
                <table class="table table-striped table-bordered table-hover align-middle text-center shadow-sm">
                    <thead class="table-black">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Speciality</th>
                            <th scope="col">Room No</th>
                            <th scope="col">Image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctors as $doctor)
                            <tr>
                                <td class="fw-bold">{{ $doctor->doctors_name }}</td>
                                <td>{{ $doctor->doctors_phone }}</td>
                                <td>{{ $doctor->speciality }}</td>
                                <td>{{ $doctor->room_number }}</td>
                                <td>
                                    @if ($doctor->doctors_image)
                                        <img src="{{ asset('project_img/' . $doctor->doctors_image) }}"
                                            alt="{{ $doctor->doctors_name }}" class="img-thumbnail rounded"
                                            style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-danger btn-sm" href="{{ route('delete_doctor', $doctor->id) }}"
                                        onclick="return confirm('Are you sure you want to delete this doctor? This action cannot be undone.')">
                                        Delete
                                    </a><br><br>
                                    <a class="btn btn-primary btn-sm" href="{{ route('update_doctor', $doctor->id) }}">
                                        Update
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
