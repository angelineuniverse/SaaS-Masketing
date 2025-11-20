<?php

namespace Modules\Master\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Master\Models\TCompanyTabs;

class SendConfirmationEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        protected TCompanyTabs $tcompany_tabs
    ) {}

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->view('master::mail');
    }
}
