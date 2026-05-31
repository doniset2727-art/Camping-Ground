<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWaBroadcastJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $phoneNumbers; // Bisa string tunggal atau array
    public $message;
    public $delaySeconds;

    /**
     * Create a new job instance.
     */
    public function __construct($phoneNumbers, $message, $delaySeconds = 1)
    {
        $this->phoneNumbers = $phoneNumbers;
        $this->message = $message;
        $this->delaySeconds = $delaySeconds;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Konversi array nomor telepon menjadi string dipisahkan koma untuk Fonnte
        $target = is_array($this->phoneNumbers) ? implode(',', $this->phoneNumbers) : $this->phoneNumbers;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => $this->message,
                'delay' => $this->delaySeconds, // Jeda per pesan
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . env('FONNTE_TOKEN')
            ),
        ));

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            Log::error("Fonnte Broadcast Error: " . $error);
        } else {
            Log::info("Fonnte Broadcast Success: " . $response);
        }
    }
}