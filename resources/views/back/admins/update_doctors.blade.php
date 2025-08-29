@extends('admin.master')

@section('view_doctors')
    <div>
        @if (session('doctor_updatemessage'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('doctor_updatemessage') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    <form action="{{ route('post_update_doctor', $doctor->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card shadow-sm rounded-4">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h4 class="card-title mb-1 text-center">Edit Doctor's Information</h4>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center pt-4">

                        <!-- Doctor Name -->
                        <div class="form-group mb-3">
                            <input type="text" name="doctors_name" class="form-control rounded-pill" placeholder="Name"
                                value="{{ old('doctors_name', $doctor->doctors_name) }}" required>
                        </div>

                        <!-- Doctor Phone -->
                        <div class="form-group mb-3">
                            <input type="text" name="doctors_phone" class="form-control rounded-pill" placeholder="Phone"
                                value="{{ old('doctors_phone', $doctor->doctors_phone) }}">
                        </div>

                        <!-- Speciality -->
                        <div class="form-group mb-3">
                            <input type="text" name="speciality" class="form-control rounded-pill"
                                placeholder="Speciality" value="{{ old('speciality', $doctor->speciality) }}" required>
                        </div>

                        <!-- Room Number -->
                        <div class="form-group mb-3">
                            <input type="text" name="room_number" class="form-control rounded-pill"
                                placeholder="Room Number" value="{{ old('room_number', $doctor->room_number) }}">
                        </div>

                        <!-- Doctor Image -->
                        <div class="form-group mb-3">
                            <label for="doctors_image"
                                class="form-label btn btn-outline-primary rounded-pill w-100 text-center">
                                Upload Image
                            </label>
                            <input type="file" name="doctors_image" id="doctors_image" class="form-control d-none">

                            @if ($doctor->doctors_image)
                                <div class="mt-3 text-center">
                                    <img src="{{ asset('project_img/' . $doctor->doctors_image) }}"
                                        alt="{{ $doctor->doctors_name }}" class="img-thumbnail rounded"
                                        style="width: 120px; height: 120px; object-fit: cover;">
                                    <p class="mt-2 text-muted">Current Image</p>
                                </div>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mt-4 text-center">
                            <button type="submit" class="btn btn-success rounded-pill px-5">
                                Update Doctor
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
