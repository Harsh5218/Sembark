<?php
namespace App\Repositories;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEmail;
class BaseRepository
{
    public $serviceName;

    /**Send mail */
    public function sendMail($data , $template, $subject)
    {
        Mail::to('harshbhardwaj643@gmail.com')->send(new SendEmail($data, $template, $subject));
        return true;
    }
}
