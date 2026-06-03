<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class PintTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pint:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Pint to format the codebase';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Running Laravel Pint in test mode...');

        $executable = PHP_OS_FAMILY === 'Windows'
            ? base_path('vendor\\bin\\pint.bat')
            : base_path('vendor/bin/pint');

        $process = Process::fromShellCommandline("\"{$executable}\" --test");

        $process->run(function ($type, $buffer) {
            echo $buffer;
        });

        if ($process->isSuccessful()) {
            $this->info('Pint test passed!');

            return Command::SUCCESS;
        }

        $this->error('Pint test failed. Please fix the formatting.');

        return Command::FAILURE;
    }
}
