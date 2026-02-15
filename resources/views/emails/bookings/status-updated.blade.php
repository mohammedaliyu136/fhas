<!DOCTYPE html>
<html>
<head>
    <title>Booking Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #721d2e;">Booking Status Update</h2>
        
        <p>Dear {{ $booking->user->name }},</p>
        
        <p>The status of your booking (#{{ $booking->id }}) has been updated to <strong>{{ ucfirst($booking->status) }}</strong>.</p>
        
        <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Facility/Equipment:</strong> 
                @foreach($booking->items as $item)
                    {{ $item->bookingable->name }}
                    @if(!$loop->last), @endif
                @endforeach
            </p>
            <p><strong>Date:</strong> {{ $booking->start_time->format('M d, Y') }}</p>
        </div>

        <p>
            <a href="{{ route('dashboard') }}" style="display: inline-block; padding: 10px 20px; background-color: #721d2e; color: #fff; text-decoration: none; border-radius: 5px;">View Dashboard</a>
        </p>

        <p>Best regards,<br>The Food Advisory Team</p>
    </div>
</body>
</html>
