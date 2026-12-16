<?php

return [
    'BookingStatus' => ['new' => 'جديد', 'contacted' => 'تم التواصل', 'pending' => 'قيد الانتظار', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغى', 'completed' => 'مكتمل'],
    'TripRequestStatus' => ['new' => 'جديد', 'contacted' => 'تم التواصل', 'proposal_sent' => 'أُرسل العرض', 'won' => 'تم الحجز', 'lost' => 'لم يتم'],
    'InquiryStatus' => ['new' => 'جديد', 'in_progress' => 'قيد المتابعة', 'replied' => 'تم الرد', 'closed' => 'مغلق'],
    'ReviewStatus' => ['pending' => 'بانتظار المراجعة', 'approved' => 'مقبول', 'rejected' => 'مرفوض'],
    'PublishStatus' => ['draft' => 'مسودة', 'published' => 'منشور'],
    'CategoryType' => ['trip' => 'رحلة', 'activity' => 'نشاط'],
    'BookingMode' => ['on_request' => 'حسب الطلب', 'fixed_dates' => 'مواعيد محددة', 'closed' => 'مغلق'],
    'DepartureStatus' => ['open' => 'متاح', 'few_left' => 'أماكن قليلة', 'full' => 'مكتمل', 'cancelled' => 'ملغى'],
    'PriceBasis' => ['per_person' => 'للشخص', 'per_group' => 'للمجموعة'],
    'BudgetRange' => ['under_1000' => 'أقل من 1,000$', '1000_2500' => '1,000$ – 2,500$', '2500_5000' => '2,500$ – 5,000$', 'over_5000' => 'أكثر من 5,000$'],
    'Accommodation' => ['standard' => 'عادي', 'comfort' => 'مريح', 'luxury' => 'فاخر', 'nile_cruise' => 'رحلة نيلية'],
    'InclusionType' => ['included' => 'يشمل', 'excluded' => 'لا يشمل'],
    'BookingSource' => ['website' => 'الموقع', 'admin' => 'الإدارة', 'whatsapp' => 'واتساب'],
    'ReviewSource' => ['website' => 'الموقع', 'manual' => 'أضافه فريق العمل'],
];
