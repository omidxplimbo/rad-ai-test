<?php

namespace App\Console\Commands\deprecated;

use Core\Packages\otp\Otp;
use Core\Packages\sub_business\PivotBusinesses;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CopyClientSecretOTP extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clientSecretOtp:copy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy client secret from sub business into signature table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            DB::beginTransaction();
            $getOtp = Otp::pluck('client_id')->toArray();
            if (!empty($getOtp)) {
                $getSubBusinessClientSecret = PivotBusinesses::whereIn('client_id', $getOtp)->get(['client_id', 'client_secret']);
                foreach ($getSubBusinessClientSecret as $value) {
                    Otp::where('client_id', $value->client_id)->update(['client_secret' => $value->client_secret]);
                }
                DB::commit();
                $this->info('Successful Copy');
            } else {
                $this->info('Nothing to change');
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            $this->error('Unsuccessful Copy');
        }
    }
}
