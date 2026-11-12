<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

//model testimonial utk ngelola data testimoni & berinteraksi dgn table testimonials
class Testimonial extends Model
{
    //utk nentuin kolom yg boleh diisi pake mass assignment
    protected $fillable = [
        'name',
        'message',
        'rating',
    ];
}
