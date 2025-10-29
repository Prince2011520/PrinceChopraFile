<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Comment</title>
</head>
<body>
    <body style="font-family: 'Poppins', Arial, sans-serif">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td align="center" style="padding: 20px;">
                    <table class="content" width="600" border="0" cellspacing="0" cellpadding="0" style="border-collapse: collapse; border: 1px solid #cccccc;">
                        <!-- Header -->
                        <tr>
                            <td class="header" style="background-color: #345C72; padding: 40px; text-align: center; color: white; font-size: 24px;">
                            You Got A New Comment! 
                            </td>
                        </tr>
    
                        <!-- Body -->
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                            Hi, {{$authorName}} <br>
                            You got a new comment on your Post by {{$name}},
                            <br><br>
                            {{$name}}: {{ Str::substr($comment, 0 , 10 ) ."..." }}       
                            </td>
                        </tr>
    
                        <!-- Call to action Button -->
                        <tr>
                            <td style="padding: 0px 40px 0px 40px; text-align: center;">
                                <!-- CTA Button -->
                                <table cellspacing="0" cellpadding="0" style="margin: auto;">
                                    <tr>
                                        <td align="center" style="background-color: #209fd1; padding: 10px 20px; border-radius: 5px;">
                                            <a href="{{url('/post')}}/{{$id}}"  style="color: #ffffff; text-decoration: none; font-weight: bold;">See Post</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                                <p>Best Regards</p>
                                <p>Pranshu</p>
                                <p>Blog App</p>
                                If you have any questions or need assistance, our support team is here to help. Feel free to reach out to us at {{Config::get('mail.from.address');}}.                                          
                            </td>
                            
                        </tr>
                        <!-- Footer -->
                        <tr>
                            <td class="footer" style="background-color: #333333; padding: 40px; text-align: center; color: white; font-size: 14px;">
                            Copyright &copy; 2024 | Pranshu Sharma
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</body>
</html>