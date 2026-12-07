<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Assignment; // تأكد من استخدام موديل Assignment

class AssignmentsNotification extends Component
{
    public $assignments; // قائمة التكاليف
    public $count = 0;   // لعد التنبيهات

    public function mount()
    {
        try {
            // 💡 التعديل: جلب آخر 5 تكاليف موجودة بشكل عام (لضمان تجاوز مشكلة (0) والـ status/due_date)
            // إذا كنت تريد فلترة محددة لاحقاً، يمكننا إعادتها بعد التأكد من عمل القائمة.
            $this->assignments = Assignment::latest()
                ->limit(5)
                ->get();
                
            $this->count = $this->assignments->count();
            
        } catch (\Exception $e) {
            // في حالة وجود خطأ في قاعدة البيانات
            $this->assignments = collect();
            $this->count = 0;
            // يمكنك طباعة رسالة الخطأ هنا للتصحيح: dd($e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.assignments-notification');
    }
}