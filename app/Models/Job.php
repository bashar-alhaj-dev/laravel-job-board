<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    public static function getJob(){
        return[
            ['title'=> 'Sofware Engineer', 'salary'=> '$1000'],
            ['title'=> 'Graphic Designer', 'salary'=> '$2000']

        ];
    }
}
