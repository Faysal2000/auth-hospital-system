<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Branch;
use App\Enums\AdminStatuses;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Services\UploadService;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    const DIRECTORY = 'back.admins';

    function __construct()
    {
        // $this->middleware('check_permission:list_admins')->only(['index', 'getData']);
        // $this->middleware('check_permission:add_admins')->only(['create', 'store']);
        // $this->middleware('check_permission:show_admins')->only(['show']);
        // $this->middleware('check_permission:edit_admins')->only(['edit', 'update']);
        // $this->middleware('check_permission:delete_admins')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = $this->getData($request->all());
        return view(self::DIRECTORY . ".index", \get_defined_vars())->with('directory', self::DIRECTORY);
    }

    /**
     * Get data.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData($data)
    {
        $order = $data['order'] ?? 'created_at';
        $sort = $data['sort'] ?? 'desc';
        $perpage = $data['perpage'] ?? \config('app.paginate');
        $start = $data['start'] ?? null;
        $end = $data['end'] ?? null;
        $word = $data['word'] ?? null;

        $data = Admin::when($word != null, function ($q) use ($word) {
            $q->where('name', 'like', '%' . $word . '%')
                ->orWhere('email', 'like', '%' . $word . '%');
        })
            ->when($start != null, function ($q) use ($start) {
                $q->whereDate('created_at', '>=', $start);
            })
            ->when($end != null, function ($q) use ($end) {
                $q->whereDate('created_at', '<=', $end);
            })
            ->orderby($order, $sort)->paginate($perpage);

        return \get_defined_vars();
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::where('guard_name', 'admin')->get();
        return view(self::DIRECTORY . ".create", get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\StoreAdminRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAdminRequest $request)
    {
        $data = $request->validated();
        $admin = Admin::create($data);
        if (isset($data['role']))
            $admin->assignRole($data['role']);
        return response()->json(['success' => __('messages.sent')]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function show(Admin $admin)
    {
        if (!$admin->super_admin)
            return view(self::DIRECTORY . ".show", \get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function edit(Admin $admin)
    {
        $roles = Role::all();
        if (!$admin->super_admin)
            return view(self::DIRECTORY . ".edit", \get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\UpdateAdminRequest  $request
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $data = $request->validated();
        if ($data['password'] == null)
            unset($data['password']);
        $admin->update($data);
        $admin->syncRoles([$data['role']]);
        return response()->json(['success' => __('messages.updated')]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Admin $admin)
    {
        $admin->syncRoles();
        $admin->delete();
        return response()->json(['success' => __('messages.deleted')]);
    }

















    public function addDoctors()
    {
        return view('back.admins.add_doctors');
    }

    public function postAddDoctors(Request $request)
    {
        // التحقق من القيم (Validation)
        $request->validate([
            'doctors_name' => 'required|string|max:255',
            'doctors_phone' => 'nullable|string|max:20',
            'speciality' => 'required|string|max:255',
            'room_number' => 'nullable|string|max:50',
            'doctors_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $doctor = new Doctor();
        $doctor->doctors_name = $request->doctors_name;
        $doctor->doctors_phone = $request->doctors_phone;
        $doctor->speciality = $request->speciality;
        $doctor->room_number = $request->room_number;

        // رفع الصورة
        if ($request->hasFile('doctors_image')) {
            $image = $request->file('doctors_image');
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('project_img'), $image_name);

            $doctor->doctors_image = $image_name;
        }

        $doctor->save();

        return redirect()->back()->with('doctor_addmessage', 'Doctor Added Successfully');
    }

    public function ViewDoctors()
    {
        $doctors = Doctor::all();
        return view('back.admins.view_doctors', compact('doctors'));

    }

    public function DeleteDoctors($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->back();


    }

    public function UpdateDoctors($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('back.admins.update_doctors', compact('doctor'));

    }

    public function postUpdateDoctor(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->doctors_name = $request->doctors_name;
        $doctor->doctors_phone = $request->doctors_phone;
        $doctor->speciality = $request->speciality;
        $doctor->room_number = $request->room_number;

        // رفع الصورة
        if ($request->hasFile('doctors_image')) {
            $image = $request->file('doctors_image');
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('project_img'), $image_name);

            $doctor->doctors_image = $image_name;
        }

        $doctor->save();

        return redirect()->back()->with('doctor_updatemessage', ' Updated Successfully');

    }



    public function ViewAppointment()
    {
        $appointments = Appointment::all();
        return view('admin.view_appointments', compact('appointments'));
    }



    public function ChangeStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);


        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back();
    }

















}