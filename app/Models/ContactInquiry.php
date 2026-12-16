<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use App\Models\Concerns\HasSalesWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactInquiry extends Model
{
    use HasFactory, HasSalesWorkflow, SoftDeletes;

    public const TOPICS = ['trip', 'activity', 'custom', 'group', 'other'];

    protected $fillable = ['reference', 'name', 'email', 'phone', 'topic', 'message', 'status', 'assigned_to', 'locale', 'ip_address'];

    protected function casts(): array
    {
        return ['status' => InquiryStatus::class];
    }
}
