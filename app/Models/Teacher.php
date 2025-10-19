<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teacher';
    protected $primaryKey = 'Id';
    protected $fillable = ['Name', 'phone','email','gender', 'present_address','permanent_address','position','teaching_years','status','sghs_status','batch','photo'];
}