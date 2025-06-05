<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalStockAlert extends Notification
{
    use Queueable;
    
    protected $item;

    /**
     * Create a new notification instance.
     */
    public function __construct($item)
    {
        $this->item = $item;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $sitepath = \App\Models\Setting::orderBy('id', 'desc')->value('sitepath');
        /*return (new MailMessage)
            ->subject('🛑 Critical Stock Alert')
            ->line("Item: {$this->item->item_name}")
            ->line("Stock: {$this->item->item_per_unit} / Alert Level: {$this->item->stock_alert}")
            ->action('View Item', url("/items/{$this->item->id}"))
            ->line('Please check stock and restock if needed.');*/

        return (new MailMessage)
            ->subject('🛑 ' . __('general.Critical_Stock_Alert'))
            ->line(__('general.Item') . ': ' . $this->item->item_name)
            ->line(__('general.Stock') . ': ' . $this->item->item_per_unit . __('general.Alert_Level') . ': ' . $this->item->stock_alert)
            // ->action(__('general.View_Item'), url("/item/{$this->item->id}"))
            ->action(__('general.View_Item'), $sitepath . "/item/{$this->item->id}")
            ->line(__('general.Check_Restore_Stock'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
