<?php

namespace App\Services;

use App\Models\Program;
use App\Models\ScheduleSlot;
use App\Models\SiteSetting;

class WhatsAppService
{
    public function getBusinessNumber(): ?string
    {
        $fromSetting = SiteSetting::getValue('whatsapp_business_number');
        $number = $fromSetting ?: config('services.whatsapp.business_number');

        if (! $number) {
            return null;
        }

        $cleaned = preg_replace('/[^0-9]/', '', $number);

        return $cleaned !== '' ? $cleaned : null;
    }

    public function buildProgramUrl(Program $program, ?string $studentName = null): ?string
    {
        $number = $this->getBusinessNumber();
        if (! $number) {
            return null;
        }

        $namePlaceholder = $studentName ?: '[Nama Calon Murid]';
        $message = "Halo CStation Accounting!\n\n"
            . "Saya tertarik untuk mengikuti program les {$program->title}.\n"
            . "Boleh minta informasi mengenai jadwal yang tersedia, metode pembelajaran, biaya, dan cara pendaftarannya?\n\n"
            . "Nama saya: {$namePlaceholder}";

        return "https://wa.me/{$number}?text=" . rawurlencode($message);
    }

    public function buildScheduleSlotUrl(ScheduleSlot $slot, ?string $studentName = null): ?string
    {
        $number = $this->getBusinessNumber();
        if (! $number) {
            return null;
        }

        $programName = $slot->program?->title ?? 'Program Les CStation';
        $timeRange = substr($slot->start_time, 0, 5) . ' - ' . substr($slot->end_time, 0, 5) . ' WITA';
        $namePlaceholder = $studentName ?: '[Nama Calon Murid]';

        $message = "Halo CStation Accounting!\n\n"
            . "Saya tertarik dengan slot jadwal {$slot->day_of_week} pukul {$timeRange} untuk {$programName}.\n"
            . "Apakah slot tersebut masih tersedia untuk saya daftar?\n\n"
            . "Nama saya: {$namePlaceholder}";

        return "https://wa.me/{$number}?text=" . rawurlencode($message);
    }
}
