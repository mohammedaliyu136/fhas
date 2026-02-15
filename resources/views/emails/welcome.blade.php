<!DOCTYPE html>
<html>
<head>
    <title>Welcome to Food Advisory</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #721d2e;">Welcome to Food Advisory, {{ $name }}!</h2>
        
        <p>Thank you for joining our platform. We're excited to have you on board.</p>
        
        @if($role === 'vendor')
            <p>Your vendor account has been created successfully. Once approved, you can start listing your facilities and equipment.</p>
            <p>
                <a href="{{ route('vendor.login') }}" style="display: inline-block; padding: 10px 20px; background-color: #721d2e; color: #fff; text-decoration: none; border-radius: 5px;">Login to Vendor Portal</a>
            </p>
        @else
            <p>You can now browse and book verified commercial kitchens and equipment.</p>
            <p>
                <a href="{{ route('login') }}" style="display: inline-block; padding: 10px 20px; background-color: #721d2e; color: #fff; text-decoration: none; border-radius: 5px;">Login to Your Account</a>
            </p>
        @endif
        
        <p>If you have any questions, feel free to contact our support team.</p>
        
        <p>Best regards,<br>The Food Advisory Team</p>
    </div>
</body>
</html>
