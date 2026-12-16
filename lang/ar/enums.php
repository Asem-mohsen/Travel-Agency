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
    'BudgetRange' => ['under_50000' => 'أقل من 50,000 ج.م', '50000_125000' => '50,000 – 125,000 ج.م', '125000_250000' => '125,000 – 250,000 ج.م', 'over_250000' => 'أكثر من 250,000 ج.م'],
    'Accommodation' => ['standard' => 'عادي', 'comfort' => 'مريح', 'luxury' => 'فاخر', 'nile_cruise' => 'رحلة نيلية'],
    'InclusionType' => ['included' => 'يشمل', 'excluded' => 'لا يشمل'],
    'BookingSource' => ['website' => 'الموقع', 'admin' => 'الإدارة', 'whatsapp' => 'واتساب'],
    'ReviewSource' => ['website' => 'الموقع', 'manual' => 'أضافه فريق العمل'],
];
