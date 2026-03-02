<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Tests\Support\Services\SwaggerService;

class SaveDocumentationCommand extends Command
{
    protected $signature = 'swagger:save-documentation';
    protected $description = 'Save swagger collected documentation';

    public function handle(): int
    {
        app(SwaggerService::class)->saveData();

        return 0;
    }
}
