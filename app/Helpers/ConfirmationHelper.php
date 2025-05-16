<?php

namespace App\Helpers;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class ConfirmationHelper
{
    public static function confirm(
        string $title,
        string $text,
        string $confirmButtonText = 'Ya',
        string $cancelButtonText = 'Tidak',
        string $confirmMethod = 'save',
        string $theme = 'primary'
    ) {
        $colorMap = [
            'primary' => '#4F46E5',
            'success' => '#28a745',
            'danger' => '#EF4444',
            'warning' => '#ffc107',
            'info' => '#17a2b8',
        ];

        $confirmColor = $colorMap[$theme] ?? $colorMap['primary'];

        return LivewireAlert::title($title)
            ->text($text)
            ->withConfirmButton($confirmButtonText, $confirmColor)
            ->withCancelButton($cancelButtonText)
            ->confirmButtonColor($confirmColor)
            ->denyButtonColor($colorMap['danger'])
            ->showLoaderOnConfirm(true)
            ->timerProgressBar(true)
            ->allowOutsideClick(false)
            ->withOptions([
                'icon' => 'question',
                'iconColor' => $confirmColor,
                'showClass' => [
                    'popup' => 'animate__animated animate__fadeInDown animate__faster'
                ],
                'hideClass' => [
                    'popup' => 'animate__animated animate__fadeOutUp animate__faster'
                ],
                'backdrop' => 'rgba(0,0,0,0.7)',
                'customClass' => [
                    'title' => 'text-xl font-bold text-gray-800',
                    'content' => 'text-gray-600 text-base',
                    'confirmButton' => 'rounded-lg px-6 py-2 font-medium',
                    'cancelButton' => 'rounded-lg px-6 py-2 font-medium',
                    'popup' => 'rounded-xl shadow-2xl border-0'
                ],
                'buttonsStyling' => true,
            ])
            ->onConfirm($confirmMethod)
            ->show();
    }

    public static function primary(string $title, string $text, string $confirmMethod = 'save')
    {
        return self::confirm($title, $text, 'Ya, Lanjutkan', 'Batalkan', $confirmMethod, 'primary');
    }

    public static function success(string $title, string $text, string $confirmMethod = 'save')
    {
        return self::confirm($title, $text, 'Ya, Simpan', 'Batalkan', $confirmMethod, 'success');
    }

    public static function danger(string $title, string $text, string $confirmMethod = 'save')
    {
        return self::confirm($title, $text, 'Ya, Hapus', 'Batalkan', $confirmMethod, 'danger');
    }

    public static function warning(string $title, string $text, string $confirmMethod = 'save')
    {
        return self::confirm($title, $text, 'Ya, Lanjutkan', 'Batalkan', $confirmMethod, 'warning');
    }

    public static function info(string $title, string $text, string $confirmMethod = 'save')
    {
        return self::confirm($title, $text, 'Ya, Lanjutkan', 'Batalkan', $confirmMethod, 'info');
    }
}
