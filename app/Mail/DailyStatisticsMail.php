<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DailyStatisticsMail extends Mailable
{
    public function __construct(public int $views, public int $comments)
    {
    }

    public function build()
    {
        return $this->subject('Статистика сайта за день')->view('mail.statistics');
    }
}
