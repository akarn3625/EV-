<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnershipRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'role',
        'organization',
        'email',
        'phone',
        'links',
        'objective',
        'collaboration_type',
        'event_program',
        'other_collaboration',
        'proposal_file',
        'agreement'
    ];
}