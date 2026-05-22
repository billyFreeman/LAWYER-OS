<?php

namespace App\Repositories;

use App\Models\Court;

class CourtRepository extends BaseRepository
{
    public function __construct(Court $model)
    {
        parent::__construct($model);
    }
}
