<?php

namespace App\Jobs;

use App\Mail\MasterMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendMailJob implements ShouldQueue
{
    use Queueable;
    
    public $email;
    public $tieu_de;
    public $data;
    public $view;

    public function __construct($email,$tieu_de,$data,$view)
    {
        $this->email    = $email;
        $this->tieu_de  = $tieu_de;
        $this->data     = $data;
        $this->view     = $view;
    }


    public function handle(): void
    {
        Mail::to($this->email)->send(new MasterMail($this->tieu_de, $this->data, $this->view));
        Mai
    }
}
