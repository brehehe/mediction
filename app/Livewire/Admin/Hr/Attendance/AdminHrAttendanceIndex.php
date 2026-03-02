<?php

namespace App\Livewire\Admin\Hr\Attendance;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
class AdminHrAttendanceIndex extends Component
{
    public $photo;
    public $latitude;
    public $longitude;
    public $address;

    public function mount()
    {
    }

    public function clockIn()
    {
        $this->validateData();

        $user = auth()->user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {
            $this->js("alert('Anda sudah melakukan clock in hari ini.');");
            return;
        }

        $photoPath = $this->savePhoto();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'clock_in_time' => Carbon::now()->format('H:i:s'),
            'clock_in_location_lat' => $this->latitude,
            'clock_in_location_long' => $this->longitude,
            'clock_in_location_address' => $this->address,
            'clock_in_photo_path' => $photoPath,
            'status' => 'present',
        ]);

        $this->photo = null;
        $this->js("alert('Clock In berhasil!');");
    }

    public function clockOut()
    {
        $this->validateData();

        $user = auth()->user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            $this->js("alert('Anda belum melakukan clock in hari ini.');");
            return;
        }

        if ($attendance->clock_out_time) {
            $this->js("alert('Anda sudah melakukan clock out hari ini.');");
            return;
        }

        $photoPath = $this->savePhoto();

        $attendance->update([
            'clock_out_time' => Carbon::now()->format('H:i:s'),
            'clock_out_location_lat' => $this->latitude,
            'clock_out_location_long' => $this->longitude,
            'clock_out_location_address' => $this->address,
            'clock_out_photo_path' => $photoPath,
        ]);

        $this->photo = null;
        $this->js("alert('Clock Out berhasil!');");
    }

    private function validateData()
    {
        $this->validate([
            'photo' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);
    }

    private function savePhoto()
    {
        if (!$this->photo) return null;

        $imageParts = explode(";base64,", $this->photo);
        if (count($imageParts) < 2) return null;

        $imageTypeAux = explode("image/", $imageParts[0]);
        $imageType = count($imageTypeAux) > 1 ? $imageTypeAux[1] : 'png';
        $imageBase64 = base64_decode($imageParts[1]);

        $fileName = 'attendance/' . uniqid() . '.' . $imageType;
        Storage::disk('public')->put($fileName, $imageBase64);

        return $fileName;
    }

    public function render()
    {
        $user = auth()->user();
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();

        $history = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return view('livewire.admin.hr.attendance.admin-hr-attendance-index', [
            'todayAttendance' => $todayAttendance,
            'history' => $history,
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
