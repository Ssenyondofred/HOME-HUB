<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

// ...

class NewAppointmentMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $appointment;
    protected $createdByName;

    /**
     * Create a new message instance.
     *
     * @param  Appointment  $appointment
     * @param  string  $createdByName
     * @return void
     */
    public function __construct(Appointment $appointment, string $createdByName)
    {
        $this->appointment = $appointment;
        $this->createdByName = $createdByName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $expertName = $this->appointment->expert->title->name.'. '.$this->appointment->expert->first_name.' '.$this->appointment->expert->last_name;
        $motherName = $this->appointment->mother->first_name.' '. $this->appointment->mother->last_name;

        return $this->subject('New Appointment Created')
            ->view('emails.new_appointment')
            ->with([
                'appointment' => $this->appointment,
                'expertName' => $expertName,
                'motherName' => $motherName,
                'createdByName' => $this->createdByName,
            ]);
    }
}
