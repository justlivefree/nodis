<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateCreatorCommand extends Command
{
    protected $signature = 'app:update-creator {--instagram_user_pk=}';
    protected $description = 'Update all creators';

    public function handle(string $userId)
    {

    }
}
