<?php

// app/Listeners/LogUserLogin.php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class LogUserLogin
{
    public function handle(Login $event)
    {
       
    }
}
