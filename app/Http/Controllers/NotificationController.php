<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);

        // Tandai sebagai terbaca
        $notification->markAsRead();

        // Redirect ke URL yang disimpan dalam data notifikasi
        return redirect($notification->data['url']);
    }
}