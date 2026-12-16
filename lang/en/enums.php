<?php

return [
    'BookingStatus' => ['new' => 'New', 'contacted' => 'Contacted', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'completed' => 'Completed'],
    'TripRequestStatus' => ['new' => 'New', 'contacted' => 'Contacted', 'proposal_sent' => 'Proposal sent', 'won' => 'Won', 'lost' => 'Lost'],
    'InquiryStatus' => ['new' => 'New', 'in_progress' => 'In progress', 'replied' => 'Replied', 'closed' => 'Closed'],
    'ReviewStatus' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'],
    'PublishStatus' => ['draft' => 'Draft', 'published' => 'Published'],
    'CategoryType' => ['trip' => 'Trip', 'activity' => 'Activity'],
    'BookingMode' => ['on_request' => 'On request', 'fixed_dates' => 'Fixed dates', 'closed' => 'Closed'],
    'DepartureStatus' => ['open' => 'Open', 'few_left' => 'Few left', 'full' => 'Full', 'cancelled' => 'Cancelled'],
    'PriceBasis' => ['per_person' => 'per person', 'per_group' => 'per group'],
    'BudgetRange' => ['under_1000' => 'Under $1,000', '1000_2500' => '$1,000 – $2,500', '2500_5000' => '$2,500 – $5,000', 'over_5000' => 'Over $5,000'],
    'Accommodation' => ['standard' => 'Standard', 'comfort' => 'Comfort', 'luxury' => 'Luxury', 'nile_cruise' => 'Nile cruise'],
    'InclusionType' => ['included' => 'Included', 'excluded' => 'Not included'],
    'BookingSource' => ['website' => 'Website', 'admin' => 'Admin', 'whatsapp' => 'WhatsApp'],
    'ReviewSource' => ['website' => 'Website', 'manual' => 'Added by staff'],
];
