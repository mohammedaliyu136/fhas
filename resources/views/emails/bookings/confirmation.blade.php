<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #721d2e;">Booking Confirmation</h2>
        
        <p>Dear {{ $booking->user->name }},</p>
        
        <p>Your booking has been received and is currently <strong>{{ ucfirst($booking->status) }}</strong>.</p>
        
        <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Booking Reference:</strong> #{{ $booking->id }}</p>
            <p><strong>Facility/Equipment:</strong> 
                @foreach($booking->items as $item)
                    {{ $item->bookingable->name }}
                    @if(!$loop->last), @endif
                @endforeach
            </p>
            <p><strong>Date:</strong> {{ $booking->start_time->format('M d, Y') }}</p>
            <p><strong>Time:</strong> {{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</p>
            <p><strong>Total Amount:</strong> ₦{{ number_format($booking->total_amount, 2) }}</p>
        </div>

        <p>You can view your booking details on your dashboard.</p>
        
        <p>
            <a href="{{ route('dashboard') }}" style="display: inline-block; padding: 10px 20px; background-color: #721d2e; color: #fff; text-decoration: none; border-radius: 5px;">View Dashboard</a>
        </p>

        <p>Best regards,<br>The Food Advisory Team</p>
    </div>
</body>
</html>
