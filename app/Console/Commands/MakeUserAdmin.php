<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MakeUserAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-admin {email? : User email address}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make a user admin or list all users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if (!$email) {
            // Show all users
            $this->info('Current Users:');
            $users = \App\Models\User::all();
            
            if ($users->isEmpty()) {
                $this->warn('No users found.');
                return;
            }
            
            $this->table(
                ['ID', 'Name', 'Email', 'Admin Status'], 
                $users->map(function($user) {
                    return [
                        $user->user_id,
                        $user->name,
                        $user->email,
                        $user->is_admin ? 'Yes' : 'No'
                    ];
                })
            );
            
            $email = $this->ask('Enter email address to make admin');
        }
        
        $user = \App\Models\User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }
        
        if ($user->is_admin) {
            $this->info("User '{$user->name}' is already an admin.");
            return;
        }
        
        $user->update(['is_admin' => true]);
        $this->success("User '{$user->name}' ({$email}) has been made an admin!");
    }
}
