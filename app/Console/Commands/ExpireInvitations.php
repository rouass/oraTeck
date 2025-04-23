<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserInvitation;
use Carbon\Carbon;

class ExpireInvitations extends Command
{
    protected $signature = 'invitations:expire';

    public function handle()
    {
        $now = Carbon::now()->timestamp;
        
        $count = UserInvitation::where('status', config('constants.invitation_status.pending'))
            ->where('expires_at', '<', $now)
            ->update(['status' => config('constants.invitation_status.expired')]);
        
        return Command::SUCCESS;
    }
}
