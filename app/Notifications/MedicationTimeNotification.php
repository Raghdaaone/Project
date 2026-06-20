<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MedicationTimeNotification extends Notification
{
    use Queueable;

    protected $reminder;

    // نستقبل بيانات المنبه من جدولك medication_reminders
    public function __construct($reminder)
    {
        $this->reminder = $reminder;
    }

    // نحدد أن الحفظ سيكون في قاعدة البيانات (صندوق الوارد)
    public function via($notifiable)
    {
        return ['database'];
    }

    // تفاصيل الرسالة التي ستظهر للمريض
    public function toArray($notifiable)
    {
        return [
            'title' => 'تنبيه موعد الدواء ⏰',
            // هنا يمكنك تعديل relationship حسب ما هو موجود عندك لجلب اسم الدواء
            'message' => 'عزيزي المريض، حان الآن موعد تناول جرعتك المحددة.', 
            'reminder_time' => $this->reminder->reminder_time,
        ];
    }
}