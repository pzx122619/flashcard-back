<?php

namespace Tests;

use Illuminate\Support\Facades\DB;

trait CleanMongoDB
{
    protected function cleanMongoCollections(): void
    {
        $database = DB::connection('mongodb')->getDatabase();

        foreach ($database->listCollections() as $collection) {
            $database->dropCollection($collection->getName());
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanMongoCollections();
    }
}
