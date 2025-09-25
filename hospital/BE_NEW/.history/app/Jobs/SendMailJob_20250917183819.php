<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendMailJob implements ShouldQueue
{
    use Queueable;
    
    public $email;
    public $tieu_de;
    public $data;
    public $view;

    public function __construct()
    {
        $this->email    = $email;
        $this->tieu_de  = $tieu_de;
        $this->data     = $data;
        $this->view     = $view;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
    }
}
