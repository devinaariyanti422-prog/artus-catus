<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//model faq utk ngelola data faq & berinteraksi dgn table faqs
class Faq extends Model
{
    //utk nentuin kolom yg boleh diisi pake mass assignment
    protected $fillable = [
        'question',
        'answer',
    ];
}
