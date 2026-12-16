<?php

namespace App\Console\Commands;

use Artisan;
use Illuminate\Console\Command;

class installRealvale extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install_realvale';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Instalando Realvale...';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->call('key:generate');
        $this->call('migrate');
        $this->call('passport:install');
        $this->call('db:seed', [
            '--class'   => 'InstallRealvaleDatabaseSeeder'
        ]);
    }
}
