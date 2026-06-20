<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\MedicationReminder;
use App\Notifications\MedicationTimeNotification;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();



Schedule::call(function () {
    // نأخذ الوقت الحالي بصيغة (ساعات:دقائق)
    $now = now()->format('H:i:00');

    // نبحث في جدولك عن أي دواء وقته يطابق الوقت الحالي ويكون نشط
    $reminders = MedicationReminder::where('reminder_time', $now)
        ->where('is_active', 1)
        ->get();

    foreach ($reminders as $reminder) {
        // نصل للمريض المرتبط بهذا التنبيه عبر علاقات قاعدة البيانات الدقيقة التي قمتِ ببنائها
        // السلسلة: Reminder -> History -> Patient -> User
        $user = $reminder->patientHistory?->patient?->user;

        if ($user) {
            $user->notify(new MedicationTimeNotification($reminder));
        }
    }
})->everyMinute();
