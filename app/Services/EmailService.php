<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendComAnexo($to, $subject, $view, $data = [], $file = null)
    {
        Mail::send($view, $data, function ($message) use ($to, $subject, $file) {

            $message->to($to)
                ->subject($subject);

            if ($file) {
                $message->attach($file);
            }

        });
    }
}