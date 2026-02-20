<?php

namespace App\Livewire\Mobile\QueueRegister;

use Livewire\Component;

class QueueRegisterDetail extends Component
{
    public string $doctorName = 'dr. Sugiarto Syamsudin';
    public string $doctorAvatar = '/images/doctor-1.jpg';

    public string $currentQueueNumber = 'DM007';
    public int|string $queueCount = '015';
    public string $checkupDate = '24 / 11 / 2022';
    public string $doctorStatus = 'Sudah Datang';

    public ?string $yourQueueNumber = 'DM016';
    public string $clinicLabel = 'Praktek Dokter Mata';

    public function render()
    {
        return view('livewire.mobile.queue-register.queue-register-detail')->layout('layout.mobile.app-mobile', [
            'activeTab'  => 'queue-register-detail',
            'title'      => 'Queue Register Detail',
            'showHeader' => false,              // login tanpa topbar
            'showBottom' => false,
        ]);
    }

    public function back()
    {
        return redirect()->back();
    }

    public function takeQueue()
    {
        // TODO: panggil service / repository buat generate nomor antrian
        // contoh:
        // $this->yourQueueNumber = $this->queueService->take($this->doctorId, $this->date);

        // sementara demo:
        $this->yourQueueNumber = $this->yourQueueNumber ?? 'DM016';
    }
}
