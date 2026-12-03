<?php

namespace App\Models;

use App\Support\EnquiryNotifier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $company
 * @property string $email
 * @property string|null $phone
 * @property string|null $country
 * @property string|null $product
 * @property string $message
 * @property bool $is_read
 * @property string|null $ip
 */
class Enquiry extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'company', 'email', 'phone', 'country', 'product', 'message', 'is_read', 'ip'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    /**
     * Send the enquiry notifications (thank-you email to the visitor, email and WhatsApp
     * alerts to the admin). They go out just after the visitor sees "Thank you", so the
     * form never feels slow, and a failed email or WhatsApp never loses the enquiry.
     */
    public function notifyAdmin(): void
    {
        $enquiry = $this;

        dispatch(fn () => EnquiryNotifier::send($enquiry))->afterResponse();
    }
}
