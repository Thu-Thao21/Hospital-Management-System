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
        $th
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
    }
}
