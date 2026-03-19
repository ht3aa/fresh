<?php

namespace Ht3aa\Fresh\Commands;

use Illuminate\Console\Command;

class FreshCommand extends Command
{
    public $signature = 'fresh';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
