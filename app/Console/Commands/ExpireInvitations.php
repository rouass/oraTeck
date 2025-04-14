<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserInvitation;
use Carbon\Carbon;

class ExpireInvitations extends Command
{
    protected $signature = 'invitations:expire';
    protected $description = 'Mark expired invitations as expired';

    public function handle()
    {
        $now = Carbon::now()->timestamp;
        
        $count = UserInvitation::where('status', config('constants.invitation_status.pending'))
            ->where('expires_at', '<', $now)
            ->update(['status' => config('constants.invitation_status.expired')]);
        
        $this->info("Expired {$count} invitations.");
        
        return Command::SUCCESS;
    }
}