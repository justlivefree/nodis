<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateContentCommand extends Command
{
    protected $signature = 'app:update-content {--instagram_user_pk=}';
    protected $description = 'Update all contents';

    public function handle()
    {

    }
}
