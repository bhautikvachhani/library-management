<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsers extends Command
{
    protected $signature = 'users:list';
    protected $description = 'List all users with their roles';

    public function handle()
    {
        $users = User::with('role')->get();
        
        $this->info('Users in the database:');
        $this->line('');
        
        foreach ($users as $user) {
            $this->line("Email: {$user->email} | Role: {$user->role->name} | Name: {$user->name}");
        }
        
        return 0;
    }
}