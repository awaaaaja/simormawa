<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('demo:reset')]
#[Description('Reset data demo SIM ORMAWA untuk kebutuhan demo lokal.')]
class ResetDemoData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('Reset database demo dan seed ulang data SIM ORMAWA.');

        $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
        if (File::exists(public_path('storage'))) {
            $this->info('Storage link already exists.');
        } else {
            $this->call('storage:link');
        }
        $this->call('optimize:clear');

        $this->info('Demo data siap digunakan di http://127.0.0.1:8000');

        return self::SUCCESS;
    }
}
