<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class students extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $fillable = ['FullName', 'Batch', 'PhoneNumber','Email','Profession','ProfessionDetails','BloodGroup','DoB','PresentAddress','ParmanentAddress','Product','Size','FilePath','Amount','Notes','AmountExt','status','password','UserId','shift','type','br_status','sl','sms_sent_at'];
    protected $hidden = ['password'];

    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class, 'student_id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'student_id');
    }
}
