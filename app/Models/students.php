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

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class, 'student_id');
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class, 'student_id');
    }

    public function sentChatRequests()
    {
        return $this->hasMany(ChatRequest::class, 'sender_id');
    }

    public function receivedChatRequests()
    {
        return $this->hasMany(ChatRequest::class, 'receiver_id');
    }

    public function isAdmin()
    {
        return $this->br_status == 2;
    }

    public function isBR()
    {
        return $this->br_status == 1;
    }

    public function isModerator()
    {
        return $this->br_status == 3;
    }

    public function isPrivileged()
    {
        return in_array($this->br_status, [1, 2, 3]);
    }

    public function roleName()
    {
        return match ((int) $this->br_status) {
            2 => 'Admin',
            1 => 'BR',
            3 => 'Moderator',
            default => 'Member',
        };
    }

    public function canMessageDirectly($receiver)
    {
        if ($this->isPrivileged()) return true;
        if ($receiver->Batch == $this->Batch) return true;
        return ChatRequest::where(function ($q) use ($receiver) {
            $q->where('sender_id', $this->id)->where('receiver_id', $receiver->id);
        })->orWhere(function ($q) use ($receiver) {
            $q->where('sender_id', $receiver->id)->where('receiver_id', $this->id);
        })->where('status', 'accepted')->exists();
    }
}
