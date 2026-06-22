<?php

namespace App\Models;


class Job 
{
    public static function all(){
        return [
            ['title'=>'Softwer Engineer', 'salary'=>'$1000'],
            ['title'=>'Artificial Inteligence', 'salary'=>'$5000']
            
        ];
    }
}
