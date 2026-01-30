<?php

namespace App\Console\Commands;

use App\Models\BloodInventory;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;

class UpdateExpiredBloodStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-expired-blood-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        BloodInventory::whereDate('expires_at', '<', Carbon::today())
            ->where('status', 'available')
            ->update(['status' => 'expired']);

            $this->info('Expired Blood Status Updated Successfully');
    }
}
