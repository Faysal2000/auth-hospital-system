@extends('admin.master')

@section('add_doctors')
    {{-- @if (session('doctor_addmessage'))
        <div class="bg bg-primary">
            {{ session('doctor_addmessage') }}
        </div>
    @endif --}}


    @if (session('doctor_addmessage'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('doctor_addmessage') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif



    <form action="{{ route('post_add_doctor') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="container-fluid vh-100 d-flex align-items-center justify-content-start">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card shadow-sm rounded-4 h-100">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h4 class="card-title mb-1">Add Doctor's Information</h4>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center pt-4">

                        <div class="form-group mb-3">
                            <input type="text" name="doctors_name" class="form-control rounded-pill" placeholder="Name"
                                required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="doctors_phone" class="form-control rounded-pill"
                                placeholder="Phone">
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="speciality" class="form-control rounded-pill"
                                placeholder="Speciality" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="room_number" class="form-control rounded-pill"
                                placeholder="Room Number">
                        </div>

                        <div class="form-group mb-3">
                            <label for="doctors_image"
                                class="form-label btn btn-outline-primary rounded-pill w-100 text-center">
                                Upload Image
                            </label>
                            <input type="file" name="doctors_image" id="doctors_image" class="form-control d-none">
                        </div>

                        <div class="form-group mt-4 text-center">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                Add Doctor
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
