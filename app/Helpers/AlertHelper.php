<?php

namespace App\Helpers;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class AlertHelper
{
    public static function show(string $title, string $text, string $type = 'success', int $timer = 2000)
    {
        $colorMap = [
            'success' => '#28a745',
            'error' => '#dc3545',
            'warning' => '#ffc107',
            'info' => '#17a2b8',
            'question' => '#6c757d',
        ];

        $iconColor = $colorMap[$type] ?? '#28a745';

        LivewireAlert::title($title)
            ->text($text)
            ->{$type}()
            ->position('top-end')
            ->toast()
            ->timer($timer)
            ->withOptions([
                'width' => '400px',
                'padding' => '10px',
                'background' => '#ffffff',
                'color' => $iconColor,
                'customClass' => [
                    'popup' => 'animate__animated animate__fadeInRight',
                    'title' => 'text-sm font-semibold',
                    'content' => 'text-xs',
                ],
                'showConfirmButton' => false,
                'timerProgressBar' => true,
                'didOpen' => "(toast) => {
                    const progressBar = toast.querySelector('.swal2-timer-progress-bar');
                    if (progressBar) {
                        progressBar.style.backgroundColor = '{$iconColor}';
                    }
                }",
            ])
            ->show();
    }

    public static function success(string $title, string $text, int $timer = 2000)
    {
        self::show($title, $text, 'success', $timer);
    }

    public static function error(string $title, string $text, int $timer = 2000)
    {
        self::show($title, $text, 'error', $timer);
    }

    public static function warning(string $title, string $text, int $timer = 2000)
    {
        self::show($title, $text, 'warning', $timer);
    }

    public static function info(string $title, string $text, int $timer = 2000)
    {
        self::show($title, $text, 'info', $timer);
    }

    public static function question(string $title, string $text, int $timer = 2000)
    {
        self::show($title, $text, 'question', $timer);
    }
}
